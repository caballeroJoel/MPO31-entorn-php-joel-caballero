<?php
    include_once "./php/funcions.php";
    include_once "./php/templates.php";
    require_once "./php/db/config.php";

    // Solo para usuarios con la sesión iniciada
    if (!isset($_SESSION["usuario"])) {
        header("Location: ./login.php");
        exit;
    }

    try {
        $pdo = db();
    } catch (PDOException $e) {
        die("Error de conexion - " . $e->getMessage());
    }

    // El id sale de la sesión: nadie puede pedir los anuncios de otro cambiando la URL
    $idUsuario = $_SESSION["usuario"]["id"];

    // Cuántos anuncios tiene el usuario
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Productos WHERE IdUsuario = :usuario;");
    $stmt->execute(['usuario' => $idUsuario]);
    $total = $stmt->fetchColumn();

    // Sus anuncios, del más reciente al más antiguo
    $stmt = $pdo->prepare("
        SELECT p.*, c.Nombre AS Categoria, i.Ruta
        FROM Productos p
        JOIN Categorias c ON c.IdCategoria = p.IdCategoria
        LEFT JOIN ImagenesProducto i ON i.IdProducto = p.IdProducto AND i.Orden = 1
        WHERE p.IdUsuario = :usuario
        ORDER BY p.FechaPublicacion DESC;
    ");
    $stmt->execute(['usuario' => $idUsuario]);
    $anuncios = $stmt->fetchAll();

    function e($texto) {
        return htmlspecialchars($texto ?? '');
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mis anuncios - reSell</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
        <link rel="stylesheet" href="styles/colors.css">
        <link rel="stylesheet" href="styles/main.css">
    </head>
    <body>
        <?= displayHeader(); ?>

        <main class="productos">
            <div class="resultados__cabecera">
                <h1>Mis anuncios <span>(<?= $total ?>)</span></h1>
                <a href="./new_producto.php" class="btn btn--relleno">Publicar anuncio</a>
            </div>

            <?php if (!$anuncios): ?>
                <div class="resultados__vacio">
                    <p>Todavía no has publicado ningún anuncio.</p>
                </div>
            <?php else: ?>
                <div class="productos__grid">
                    <?php foreach ($anuncios as $anuncio): ?>
                        <article class="tarjeta">
                            <a href="./detalle_producto.php?id=<?= $anuncio['IdProducto'] ?>" class="tarjeta__enlace">
                                <div class="tarjeta__imagen">
                                    <?php if ($anuncio['Ruta']): ?>
                                        <img src="<?= e($anuncio['Ruta']) ?>" alt="">
                                    <?php endif; ?>
                                    <?php if ($anuncio['EstadoAnuncio'] !== 'disponible'): ?>
                                        <span class="tarjeta__etiqueta"><?= ucfirst($anuncio['EstadoAnuncio']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="tarjeta__info">
                                    <h3 class="tarjeta__titulo"><?= e($anuncio['Nombre']) ?></h3>
                                    <p class="tarjeta__estado"><?= e($anuncio['Categoria']) ?> · <?= ucfirst($anuncio['EstadoArticulo']) ?></p>
                                    <p class="tarjeta__precio"><?= number_format($anuncio['Precio'], 2, ',', '.') ?> €</p>
                                </div>
                            </a>

                            <div class="detalle__acciones tarjeta__acciones">
                                <a href="./edit_producto.php?id=<?= $anuncio['IdProducto'] ?>" class="detalle__accion" aria-label="Editar <?= e($anuncio['Nombre']) ?>" title="Editar">&#9998;</a>
                                <form action="./php/delete_prod.php" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar este anuncio?')">
                                    <button type="submit" name="id" value="<?= $anuncio['IdProducto'] ?>" class="detalle__accion detalle__accion--eliminar" aria-label="Eliminar <?= e($anuncio['Nombre']) ?>" title="Eliminar">&#10005;</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

        <?= displayFooter(); ?>
    </body>
</html>
