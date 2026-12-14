<?php
    include_once "./php/funcions.php";
    include_once "./php/templates.php";
    require_once "./php/db/config.php";

    $busqueda = htmlspecialchars($_GET['q'] ?? '');

    try {
        $pdo = db();
    } catch (PDOException $e){
        die("Error de conexion - ". $e->getMessage());
    }

    $sql1="
        SELECT *
        FROM Categorias;
    ";
    $sql2="
        SELECT *
        FROM TiposProducto;
    ";
    $estados = ['nuevo' => 'Nuevo', 'como nuevo' => 'Como nuevo', 'buen estado' => 'Buen estado', 'usado' => 'Usado'];
    // Lista blanca: el ORDER BY no admite parámetros, así que nunca se mete lo que llega por GET
    $ordenes = [
        'recientes'   => ['Más recientes',         'p.FechaPublicacion DESC'],
        'precio_asc'  => ['Precio: menor a mayor', 'p.Precio ASC'],
        'precio_desc' => ['Precio: mayor a menor', 'p.Precio DESC'],
    ];

    // Los filtros se leen antes de las consultas que los usan
    $filtroTipo       = $_GET['tipo'] ?? '';
    $filtroCategoria  = $_GET['categoria'] ?? '';
    $filtroPrecioMin  = htmlspecialchars($_GET['precio_min'] ?? '');
    $filtroPrecioMax  = htmlspecialchars($_GET['precio_max'] ?? '');
    $filtroEstados    = (array) ($_GET['estado'] ?? []);
    $filtroMarca      = htmlspecialchars($_GET['marca'] ?? '');
    $filtroTalla      = htmlspecialchars($_GET['talla'] ?? '');
    $filtrosAplicados = isset($_GET['tipo']);
    $soloDisponibles  = !$filtrosAplicados || isset($_GET['solo_disponibles']);

    $stmt = $pdo->query($sql1);
    $categorias = $stmt->fetchAll();

    $stmt = $pdo->query($sql2);
    $tipos = $stmt->fetchAll();

    $filtroOrden = isset($ordenes[$_GET['orden'] ?? '']) ? $_GET['orden'] : 'recientes';

    // Cada filtro relleno añade su condición y su parámetro
    $where  = [];
    $params = [];

    $q = trim($_GET['q'] ?? '');
    if ($q !== '') {
        $where[] = "(p.Nombre LIKE :q1 OR p.Marca LIKE :q2 OR p.Descripcion LIKE :q3)";
        $params += ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%"];
    }
    if (ctype_digit($filtroTipo)) {
        $where[] = "c.IdTipo = :tipo";
        $params['tipo'] = $filtroTipo;
    }
    if (ctype_digit($filtroCategoria)) {
        $where[] = "p.IdCategoria = :cat";
        $params['cat'] = $filtroCategoria;
    }
    if (is_numeric($_GET['precio_min'] ?? '')) {
        $where[] = "p.Precio >= :pmin";
        $params['pmin'] = $_GET['precio_min'];
    }
    if (is_numeric($_GET['precio_max'] ?? '')) {
        $where[] = "p.Precio <= :pmax";
        $params['pmax'] = $_GET['precio_max'];
    }
    // Solo estados válidos; un placeholder por cada uno marcado
    $estadosValidos = array_values(array_intersect($filtroEstados, array_keys($estados)));
    if ($estadosValidos) {
        $marcas = [];
        foreach ($estadosValidos as $i => $estado) {
            $marcas[] = ":estado$i";
            $params["estado$i"] = $estado;
        }
        $where[] = "p.EstadoArticulo IN (" . implode(', ', $marcas) . ")";
    }
    if (trim($_GET['marca'] ?? '') !== '') {
        $where[] = "p.Marca LIKE :marca";
        $params['marca'] = '%' . trim($_GET['marca']) . '%';
    }
    if (trim($_GET['talla'] ?? '') !== '') {
        $where[] = "p.Talla LIKE :talla";
        $params['talla'] = '%' . trim($_GET['talla']) . '%';
    }
    if ($soloDisponibles) {
        $where[] = "p.EstadoAnuncio = 'disponible'";
    }

    $sql3 = "
        SELECT p.*, i.Ruta
        FROM Productos p
        JOIN Categorias c ON c.IdCategoria = p.IdCategoria
        LEFT JOIN ImagenesProducto i ON i.IdProducto = p.IdProducto AND i.Orden = 1
        " . ($where ? "WHERE " . implode(' AND ', $where) : "") . "
        ORDER BY " . $ordenes[$filtroOrden][1] . ";
    ";
    $stmt = $pdo->prepare($sql3);
    $stmt->execute($params);
    $prods = $stmt->fetchAll();

    // disArray($tipos);
    // disArray($categorias);
    // disArray($prods);
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resultados de búsqueda - reSell</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles/colors.css">
        <link rel="stylesheet" href="styles/main.css">
    </head>
    <body>

        <!-- ===== HEADER ===== -->
        <?= displayHeader();?>

        <main class="filtrado">

            <!-- ===== PANEL DE FILTROS ===== -->
            <aside class="filtros">
                <form id="form-filtros" action="./filtrado_productos.php" method="get">
                    <!-- Mantiene la búsqueda del header al aplicar filtros -->
                    <input type="hidden" name="q" value="<?= $busqueda ?>">

                    <div class="filtros__cabecera">
                        <h2>Filtros</h2>
                        <a href="./filtrado_productos.php?q=<?= urlencode($_GET['q'] ?? '') ?>" class="filtros__limpiar">Limpiar</a>
                    </div>

                    <!-- Tipo de producto -->
                    <div class="filtro">
                        <label class="filtro__titulo" for="tipo">Tipo de producto</label>
                        <select id="tipo" name="tipo">
                            <option value="">Todos</option>
                            <?php foreach ($tipos as $nombre): ?>
                                <option value="<?= $nombre["IdTipo"] ?>" <?= (string) $nombre["IdTipo"] === $filtroTipo ? 'selected' : '' ?>><?= $nombre["Nombre"] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Categoría (deshabilitada hasta elegir un tipo; data-tipo indica a qué tipo pertenece) -->
                    <div class="filtro">
                        <label class="filtro__titulo" for="categoria">Categoría</label>
                        <select id="categoria" name="categoria" <?= $filtroTipo === '' ? 'disabled' : '' ?>>
                            <option value="">Todas</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat["IdCategoria"] ?>" data-tipo="<?= $cat["IdTipo"] ?>" <?= (string) $cat["IdCategoria"] === $filtroCategoria ? 'selected' : '' ?>><?= $cat["Nombre"] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Precio -->
                    <div class="filtro">
                        <span class="filtro__titulo">Precio (€)</span>
                        <div class="filtro__rango">
                            <input type="number" name="precio_min" min="0" step="1" placeholder="Mín" aria-label="Precio mínimo" value="<?= $filtroPrecioMin ?>">
                            <span>-</span>
                            <input type="number" name="precio_max" min="0" step="1" placeholder="Máx" aria-label="Precio máximo" value="<?= $filtroPrecioMax ?>">
                        </div>
                    </div>

                    <!-- Estado del artículo -->
                    <fieldset class="filtro">
                        <legend class="filtro__titulo">Estado</legend>
                        <?php foreach ($estados as $valor => $texto): ?>
                            <label class="filtro__opcion">
                                <input type="checkbox" name="estado[]" value="<?= $valor ?>" <?= in_array($valor, $filtroEstados, true) ? 'checked' : '' ?>> <?= $texto ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <!-- Marca -->
                    <div class="filtro">
                        <label class="filtro__titulo" for="marca">Marca</label>
                        <input type="text" id="marca" name="marca" placeholder="Ej: Nike, Sony..." value="<?= $filtroMarca ?>">
                    </div>

                    <!-- Talla -->
                    <div class="filtro">
                        <label class="filtro__titulo" for="talla">Talla</label>
                        <input type="text" id="talla" name="talla" placeholder="Ej: 42, M..." value="<?= $filtroTalla ?>">
                    </div>

                    <!-- Solo disponibles -->
                    <div class="filtro">
                        <label class="filtro__opcion">
                            <input type="checkbox" name="solo_disponibles" value="1" <?= $soloDisponibles ? 'checked' : '' ?>> Solo disponibles
                        </label>
                    </div>

                    <button type="submit" class="btn btn--relleno filtros__aplicar">Aplicar filtros</button>
                </form>
            </aside>

            <!-- ===== RESULTADOS ===== -->
            <section class="resultados">
                <div class="resultados__cabecera">
                    <h1>
                        <?php if ($busqueda !== ''): ?>
                            Resultados para "<span><?= $busqueda ?></span>"
                        <?php else: ?>
                            Todos los productos
                        <?php endif; ?>
                    </h1>

                    <div class="resultados__orden">
                        <span class="resultados__total"><?=count($prods);?> productos</span>
                        <!-- form="..." lo envía con los filtros aunque esté fuera del <form> -->
                        <select id="orden" name="orden" form="form-filtros" aria-label="Ordenar por">
                            <?php foreach ($ordenes as $valor => [$texto]): ?>
                                <option value="<?= $valor ?>" <?= $valor === $filtroOrden ? 'selected' : '' ?>><?= $texto ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Productos de ejemplo: el backend generará estas tarjetas -->
                <div class="productos__grid">

                    <?php 
                    if($prods === []) {
                        ?>
                            <div></div>
                            <div class="resultados__vacio">
                                <p>No hemos encontrado productos con estos filtros.</p>
                                <a href="./filtrado_productos.php" class="btn btn--borde">Ver todos los productos</a>
                            </div>
                        <?php
                    } else {
                        foreach($prods as $prod): ?>
                            <article class="tarjeta">
                                <a href="./detalle_producto.php?id=<?=$prod["IdProducto"]?>" class="tarjeta__enlace">
                                    <div class="tarjeta__imagen">
                                        <img src="<?= htmlspecialchars($prod["Ruta"] ?? '') ?>" alt="">
                                        <?php if ($prod["EstadoAnuncio"] !== "disponible"): ?>
                                            <span class="tarjeta__etiqueta"><?= ucfirst($prod["EstadoAnuncio"]) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="tarjeta__info">
                                        <h3 class="tarjeta__titulo"><?= htmlspecialchars($prod["Nombre"]) ?></h3>
                                        <p class="tarjeta__estado">
                                            <?= ucfirst($prod["EstadoArticulo"]) ?>
                                            <?php if ($prod["Talla"]): ?> · Talla <?= htmlspecialchars($prod["Talla"]) ?><?php endif; ?>
                                        </p>
                                        <p class="tarjeta__precio"><?= number_format($prod["Precio"], 2, ',', '.') ?> €</p>
                                    </div>
                                </a>
                                <!-- Carrito: falta crear php/carrito_add.php -->
                                <form class="tarjeta__carrito" action="./php/carrito_add.php" method="post">
                                    <input type="hidden" name="id" value="<?=$prod["IdProducto"]?>">
                                    <button type="submit" class="btn btn--relleno" <?= $prod["EstadoAnuncio"] !== "disponible" ? "disabled" : "" ?>>
                                        Añadir al carrito
                                    </button>
                                </form>
                            </article>
                        <?php endforeach; 
                    }    
                    ?>

                    <!-- <a href="./detalle_producto.php?id=2" class="tarjeta">
                        <div class="tarjeta__imagen">🎮</div>
                        <div class="tarjeta__info">
                            <h3 class="tarjeta__titulo">Nintendo 64</h3>
                            <p class="tarjeta__estado">Buen estado</p>
                            <p class="tarjeta__precio">80,00 €</p>
                        </div>
                    </a>
                    <a href="./detalle_producto.php?id=3" class="tarjeta">
                        <div class="tarjeta__imagen">
                            👕
                            <span class="tarjeta__etiqueta">Reservado</span>
                        </div>
                        <div class="tarjeta__info">
                            <h3 class="tarjeta__titulo">Camiseta vintage</h3>
                            <p class="tarjeta__estado">Usado · Talla M</p>
                            <p class="tarjeta__precio">12,00 €</p>
                        </div>
                    </a>
                    <a href="./detalle_producto.php?id=4" class="tarjeta">
                        <div class="tarjeta__imagen">👟</div>
                        <div class="tarjeta__info">
                            <h3 class="tarjeta__titulo">Adidas Ultraboost</h3>
                            <p class="tarjeta__estado">Nuevo · Talla 41</p>
                            <p class="tarjeta__precio">90,00 €</p>
                        </div>
                    </a>
                    <a href="./detalle_producto.php?id=5" class="tarjeta">
                        <div class="tarjeta__imagen">🎮</div>
                        <div class="tarjeta__info">
                            <h3 class="tarjeta__titulo">Game Boy Color</h3>
                            <p class="tarjeta__estado">Usado</p>
                            <p class="tarjeta__precio">55,00 €</p>
                        </div>
                    </a>
                    <a href="./detalle_producto.php?id=6" class="tarjeta">
                        <div class="tarjeta__imagen">👕</div>
                        <div class="tarjeta__info">
                            <h3 class="tarjeta__titulo">Camiseta de fútbol</h3>
                            <p class="tarjeta__estado">Como nuevo · Talla L</p>
                            <p class="tarjeta__precio">25,00 €</p>
                        </div>
                    </a> -->
                </div>
            </section>

        </main>

        <!-- ===== FOOTER ===== -->
        <?=displayFooter();?>

        <script src="js/app.js"></script>
    </body>
</html>
