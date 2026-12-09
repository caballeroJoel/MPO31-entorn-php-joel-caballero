<?php
    session_start();

    function displayHeader() {
        if (isset($_SESSION["usuario"])) {
            $nombre = htmlspecialchars($_SESSION["usuario"]["nombre"]);
            // Sin avatar en la BD: círculo con la inicial
            $avatar = empty($_SESSION["usuario"]["avatar"])
                ? "<span class='avatar' aria-hidden='true'>" . htmlspecialchars(mb_strtoupper(mb_substr($_SESSION["usuario"]["nombre"], 0, 1))) . "</span>"
                : "<img class='avatar' src='" . htmlspecialchars($_SESSION["usuario"]["avatar"]) . "' alt=''>";

            $administrador = $_SESSION["usuario"]["rol"] === "admin" ? "<li><a href='./backoffice.php'>Panel de administración</a></li>" : "";

            $usuario = "
                <details class='menu-usuario'>
                    <summary>
                        $avatar
                        <span class='usuario__nombre'>Hola, <strong>$nombre</strong></span>
                    </summary>
                    <ul class='menu-usuario__lista'>
                        <li><a href='./usuario.php'>Mi perfil</a></li>
                        <li><a href='./carrito.php'>Mi carrito</a></li>
                        $administrador
                        <li><a href='./php/logout.php' class='menu-usuario__salir'>Cerrar sesión</a></li>
                    </ul>
                </details>
            ";
        } else {
            $usuario = "
                <a href='./login.php' class='btn btn--borde'>Iniciar sesión</a>
                <a href='./registro.php' class='btn btn--relleno'>Registrarse</a>
            ";
        }

        return "
            <header class='header'>
                <div class='header__contenedor'>
                    <a href='./' class='logo'>re<span>Sell</span></a>

                    <form class='buscador' action='./filtrado_productos.php' method='get' role='search'>
                        <input type='search' name='q' placeholder='Buscar productos...' aria-label='Buscar productos'>
                        <button type='submit'>Buscar</button>
                    </form>

                    <nav class='usuario' aria-label='Cuenta'>$usuario</nav>
                </div>
            </header>
        ";
    }

    function displayFooter() {
        return '
            <footer class="footer">
                <p>&copy; 2026 reSell. Todos los derechos reservados.</p>
            </footer>
        ';
    }