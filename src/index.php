<?php

    // Lista cada subcarpeta de $ruta como tarjeta con enlaces a sus .php de primer nivel.
    function listar($ruta) {
        $carpetas = glob("$ruta/*", GLOB_ONLYDIR);
        natsort($carpetas); // prac2 antes que prac10
        foreach ($carpetas as $carpeta) {
            echo '<li class="tarjeta"><h3>' . htmlspecialchars(basename($carpeta)) . '</h3><ul>';
            $archivos = glob("$carpeta/*.php");
            if (in_array("$carpeta/index.php", $archivos)) {
                // index.php primero; array_unique quita el duplicado que queda más abajo
                $archivos = array_unique(array_merge(["$carpeta/index.php"], $archivos));
            }
            foreach ($archivos as $archivo) {
                $nombre = htmlspecialchars(basename($archivo));
                echo "<li><a href=\"" . htmlspecialchars($archivo) . "\">$nombre</a></li>";
            }
            echo '</ul></li>';
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Índice MPO31</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>Índice MPO31</h1>
            <nav aria-label="Secciones">
                <a href="#teoria">Teoría</a>
                <a href="#practicas">Prácticas</a>
                <a href="#proyectos">Proyectos</a>
            </nav>
        </header>
        <main>
            <section id="teoria" aria-labelledby="h-teoria">
                <h2 id="h-teoria">Teoría</h2>
                <ul class="rejilla"><?php listar('./teoria'); ?></ul>
            </section>

            <section id="practicas" aria-labelledby="h-practicas">
                <h2 id="h-practicas">Prácticas</h2>
                <ul class="rejilla"><?php listar('./practicas'); ?></ul>
            </section>

            <section id="proyectos" aria-labelledby="h-proyectos">
                <h2 id="h-proyectos">Proyectos</h2>
                <ul class="rejilla"><?php listar('./proyectos'); ?></ul>
            </section>
        </main>
    </body>
</html>
