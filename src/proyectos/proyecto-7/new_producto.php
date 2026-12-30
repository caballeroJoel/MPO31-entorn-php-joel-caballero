<?php
    include_once "./php/funcions.php";
    include_once "./php/templates.php";
    require_once "./php/db/config.php";

    // Solo pueden publicar los usuarios con la sesión iniciada
    if (!isset($_SESSION["usuario"])) {
        header("Location: ./login.php");
        exit;
    }

    try {
        $pdo = db();
    } catch (PDOException $e) {
        die("Error de conexion - " . $e->getMessage());
    }

    $estadosArticulo = ['nuevo' => 'Nuevo', 'como nuevo' => 'Como nuevo', 'buen estado' => 'Buen estado', 'usado' => 'Usado'];

    // Formatos de foto permitidos: tipo real => extensión con la que se guarda
    $tiposFoto = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $maxFoto = 2 * 1024 * 1024;   // 2 MB

    // Tipos (bambas, consola...) y categorías para los dos <select>
    $tipos = $pdo->query("SELECT IdTipo, Nombre FROM TiposProducto ORDER BY Nombre;")->fetchAll();
    $categorias = $pdo->query("
        SELECT c.IdCategoria, c.Nombre, c.IdTipo
        FROM Categorias c
        ORDER BY c.Nombre;
    ")->fetchAll();
    $idsCategoria = array_column($categorias, 'IdCategoria');

    // La primera vez el formulario sale vacío
    $datos = ['nombre' => '', 'descripcion' => '', 'marca' => '', 'talla' => '', 'precio' => '', 'tipo' => '', 'categoria' => '', 'estado' => ''];
    $errores = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // 1. Recoger
        foreach ($datos as $campo => $valor) {
            $datos[$campo] = trim($_POST[$campo] ?? '');
        }

        // 2. Validar
        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
            $errores[] = "El nombre es obligatorio (máximo 100 caracteres).";
        }
        if ($datos['descripcion'] === '') {
            $errores[] = "La descripción es obligatoria.";
        }
        if (mb_strlen($datos['marca']) > 50) {
            $errores[] = "La marca no puede tener más de 50 caracteres.";
        }
        if (mb_strlen($datos['talla']) > 10) {
            $errores[] = "La talla no puede tener más de 10 caracteres.";
        }
        if (!is_numeric($datos['precio']) || $datos['precio'] <= 0) {
            $errores[] = "El precio tiene que ser mayor que 0.";
        }
        if (!in_array($datos['categoria'], $idsCategoria)) {
            $errores[] = "Elige una categoría válida.";
        }
        if (!array_key_exists($datos['estado'], $estadosArticulo)) {
            $errores[] = "Elige un estado válido.";
        }

        // La foto llega en $_FILES, no en $_POST
        $foto = $_FILES['foto'] ?? null;
        $errorFoto = $foto['error'] ?? UPLOAD_ERR_NO_FILE;
        $mime = '';

        if ($errorFoto === UPLOAD_ERR_NO_FILE) {
            $errores[] = "Añade una foto del producto.";
        } elseif ($errorFoto === UPLOAD_ERR_INI_SIZE || $foto['size'] > $maxFoto) {
            $errores[] = "La foto no puede pesar más de 2 MB.";
        } elseif ($errorFoto !== UPLOAD_ERR_OK) {
            $errores[] = "No se ha podido subir la foto. Vuelve a intentarlo.";
        } else {
            // Tipo real: mira el contenido, no la extensión ni lo que dice el navegador
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name']);
            if (!isset($tiposFoto[$mime])) {
                $errores[] = "La foto tiene que ser JPG, PNG o WebP.";
            }
        }

        // 3. Guardar
        if (!$errores) {
            // Nombre aleatorio: no se repite ni usa el nombre original del archivo
            $ruta = 'src/prods/' . bin2hex(random_bytes(16)) . '.' . $tiposFoto[$mime];

            // Transacción: o se guardan el producto y su foto, o no se guarda nada
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO Productos (Nombre, Descripcion, Marca, Talla, Precio, EstadoArticulo, IdUsuario, IdCategoria)
                    VALUES (:nombre, :descripcion, :marca, :talla, :precio, :estado, :usuario, :categoria);
                ");
                $stmt->execute([
                    'nombre'      => $datos['nombre'],
                    'descripcion' => $datos['descripcion'],
                    'marca'       => $datos['marca'] !== '' ? $datos['marca'] : null,   // vacía -> NULL
                    'talla'       => $datos['talla'] !== '' ? $datos['talla'] : null,
                    'precio'      => $datos['precio'],
                    'estado'      => $datos['estado'],
                    'usuario'     => $_SESSION["usuario"]["id"],   // sale de la sesión, nunca del formulario
                    'categoria'   => $datos['categoria'],
                ]);
                $idProducto = $pdo->lastInsertId();

                $stmt = $pdo->prepare("INSERT INTO ImagenesProducto (IdProducto, Ruta, Orden) VALUES (:producto, :ruta, 1);");
                $stmt->execute(['producto' => $idProducto, 'ruta' => $ruta]);

                // Pasa la foto de la carpeta temporal a la definitiva
                if (!move_uploaded_file($foto['tmp_name'], __DIR__ . '/' . $ruta)) {
                    throw new RuntimeException("No se ha podido guardar la foto.");
                }

                $pdo->commit();
                header("Location: ./detalle_producto.php?id=$idProducto");
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $errores[] = "No se ha podido publicar el anuncio. Vuelve a intentarlo.";
            }
        }
    }

    function e($texto) {
        return htmlspecialchars($texto ?? '');
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Publicar anuncio - reSell</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
        <link rel="stylesheet" href="styles/colors.css">
        <link rel="stylesheet" href="styles/main.css">
    </head>
    <body>
        <?= displayHeader(); ?>

        <main class="detalle editar">
            <section class="detalle__info">
                <h1 class="detalle__titulo">Publicar anuncio</h1>

                <?php if ($errores): ?>
                    <ul class="editar__errores" role="alert">
                        <?php foreach ($errores as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form action="./new_producto.php" method="post" enctype="multipart/form-data">
                    <div class="filtro">
                        <label class="filtro__titulo" for="nombre">Nombre *</label>
                        <input type="text" id="nombre" name="nombre" maxlength="100" required value="<?= e($datos['nombre']) ?>">
                    </div>

                    <div class="filtro">
                        <label class="filtro__titulo" for="descripcion">Descripción *</label>
                        <textarea id="descripcion" name="descripcion" required><?= e($datos['descripcion']) ?></textarea>
                    </div>

                    <div class="editar__fila">
                        <div class="filtro">
                            <label class="filtro__titulo" for="marca">Marca</label>
                            <input type="text" id="marca" name="marca" maxlength="50" placeholder="Ej: Nike, Sony..." value="<?= e($datos['marca']) ?>">
                        </div>
                        <div class="filtro">
                            <label class="filtro__titulo" for="talla">Talla</label>
                            <input type="text" id="talla" name="talla" maxlength="10" placeholder="Vacío si no aplica" value="<?= e($datos['talla']) ?>">
                        </div>
                    </div>

                    <div class="filtro">
                        <label class="filtro__titulo" for="precio">Precio (€) *</label>
                        <input type="number" id="precio" name="precio" min="0.01" step="0.01" required value="<?= e($datos['precio']) ?>">
                    </div>

                    <!-- js/app.js rellena la categoría según el tipo: necesita estos id y data-tipo -->
                    <div class="editar__fila">
                        <div class="filtro">
                            <label class="filtro__titulo" for="tipo">Tipo de producto *</label>
                            <select id="tipo" name="tipo" required>
                                <option value="">Elige uno</option>
                                <?php foreach ($tipos as $tipo): ?>
                                    <option value="<?= $tipo['IdTipo'] ?>" <?= (string) $tipo['IdTipo'] === $datos['tipo'] ? 'selected' : '' ?>><?= e($tipo['Nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filtro">
                            <label class="filtro__titulo" for="categoria">Categoría *</label>
                            <select id="categoria" name="categoria" required>
                                <option value="">Elige una</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['IdCategoria'] ?>" data-tipo="<?= $cat['IdTipo'] ?>" <?= (string) $cat['IdCategoria'] === $datos['categoria'] ? 'selected' : '' ?>><?= e($cat['Nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="filtro">
                        <label class="filtro__titulo" for="estado">Estado *</label>
                        <select id="estado" name="estado" required>
                            <option value="">Elige uno</option>
                            <?php foreach ($estadosArticulo as $valor => $texto): ?>
                                <option value="<?= $valor ?>" <?= $valor === $datos['estado'] ? 'selected' : '' ?>><?= $texto ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filtro">
                        <label class="filtro__titulo" for="foto">Foto * (JPG, PNG o WebP, máximo 2 MB)</label>
                        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" required>
                    </div>

                    <div class="editar__botones">
                        <a href="./index.php" class="btn btn--borde">Cancelar</a>
                        <button type="submit" class="btn btn--relleno">Publicar</button>
                    </div>
                </form>
            </section>
        </main>

        <?= displayFooter(); ?>

        <script src="js/app.js"></script>
    </body>
</html>
