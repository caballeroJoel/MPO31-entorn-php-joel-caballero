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
        <title>Crear cuenta - reSell</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles/colors.css">
        <link rel="stylesheet" href="styles/main.css">
    </head>
    <body>
        <?= displayHeader(); ?>

        <main class="auth">
            <section class="auth__caja auth__caja--ancha" aria-labelledby="titulo-registro">
                <h1 id="titulo-registro">Crear cuenta</h1>
                <p class="auth__subtitulo">Únete a re<span>Sell</span> y empieza a vender</p>

                <!-- Los name coinciden con las columnas de la tabla Usuarios -->
                <?php
                    $errores = [
                        "campos"    => "Rellena todos los campos obligatorios.",
                        "email"     => "El correo electrónico no es válido.",
                        "passwd"    => "La contraseña debe tener al menos 8 caracteres.",
                        "coinciden" => "Las contraseñas no coinciden.",
                        "fecha"     => "La fecha de nacimiento no es válida.",
                        "existe"    => "Ya existe una cuenta con ese correo."
                    ];
                    $error = $errores[$_GET["error"] ?? ""] ?? null;
                ?>
                <?php if ($error): ?>
                    <p class="auth__error" role="alert"><?= $error ?></p>
                <?php endif; ?>

                <form class="auth__form auth__form--doble" method="post" action="./php/registro_logic.php">
                    <div class="campo">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" maxlength="50" autocomplete="given-name" required>
                    </div>

                    <div class="campo">
                        <label for="apellido">Apellidos</label>
                        <input type="text" id="apellido" name="apellido" maxlength="100" autocomplete="family-name" required>
                    </div>

                    <div class="campo campo--completo">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" maxlength="150" autocomplete="email" required>
                    </div>

                    <div class="campo">
                        <label for="passwd">Contraseña</label>
                        <input type="password" id="passwd" name="passwd" minlength="8" autocomplete="new-password" aria-describedby="ayuda-passwd" required>
                        <small id="ayuda-passwd">Mínimo 8 caracteres.</small>
                    </div>

                    <div class="campo">
                        <label for="passwd2">Repetir contraseña</label>
                        <input type="password" id="passwd2" name="passwd2" minlength="8" autocomplete="new-password" required>
                    </div>

                    <div class="campo">
                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" autocomplete="bday" required>
                    </div>

                    <div class="campo">
                        <label for="telefono">Teléfono <span class="opcional">(opcional)</span></label>
                        <input type="tel" id="telefono" name="telefono" maxlength="20" autocomplete="tel">
                    </div>

                    <div class="campo">
                        <label for="ciudad">Ciudad <span class="opcional">(opcional)</span></label>
                        <input type="text" id="ciudad" name="ciudad" maxlength="100" autocomplete="address-level2">
                    </div>

                    <div class="campo">
                        <label for="codigo_postal">Código postal <span class="opcional">(opcional)</span></label>
                        <input type="text" id="codigo_postal" name="codigo_postal" maxlength="10" inputmode="numeric" autocomplete="postal-code">
                    </div>

                    <button type="submit" class="btn btn--relleno auth__enviar campo--completo">Crear cuenta</button>
                </form>

                <p class="auth__pie">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
            </section>
        </main>

        <?= displayFooter(); ?>
    </body>
</html>
