<?php
    include_once "./php/templates.php";

    if (isset($_SESSION["usuario"])) {
        header("Location: ./index.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar sesión - reSell</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles/colors.css">
        <link rel="stylesheet" href="styles/main.css">
    </head>
    <body>
        <?= displayHeader(); ?>

        <main class="auth">
            <section class="auth__caja" aria-labelledby="titulo-login">
                <h1 id="titulo-login">Iniciar sesión</h1>
                <p class="auth__subtitulo">Bienvenido de nuevo a re<span>Sell</span></p>

                <?php if (isset($_GET["registrado"])): ?>
                    <p class="auth__exito" role="status">Cuenta creada. Ya puedes iniciar sesión.</p>
                <?php endif; ?>
                <?php if (isset($_GET["error"])): ?>
                    <p class="auth__error" role="alert">Correo o contraseña incorrectos.</p>
                <?php endif; ?>

                <form class="auth__form" method="post" action="./php/login_logic.php">
                    <div class="campo">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" autocomplete="email" required>
                    </div>

                    <div class="campo">
                        <label for="passwd">Contraseña</label>
                        <input type="password" id="passwd" name="passwd" autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="btn btn--relleno auth__enviar">Entrar</button>
                </form>

                <p class="auth__pie">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
            </section>
        </main>

        <?= displayFooter(); ?>
    </body>
</html>
