<?php
    
    include_once "./php/templates.php";

    if($_SESSION["usuario"]["rol"] !== "admin") {
        header('Location: index.php');
        exit;
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reSell · Administración</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/colors.css">
    <link rel="stylesheet" href="styles/main.css">
</head>
<body class="bo">
    <aside class="bo-sidebar">
        <div class="bo-marca">
            <span class="bo-marca__logo">rS</span>
            <div>
                <strong>reSell</strong>
                <small>Administración</small>
            </div>
        </div>

        <nav class="bo-nav">
            <a href="#" class="bo-nav__link bo-nav__link--activo">Resumen</a>
            <a href="#" class="bo-nav__link">Productos <span class="bo-contador bo-contador--ambar">18</span></a>
            <a href="#" class="bo-nav__link">Usuarios</a>
            <a href="#" class="bo-nav__link">Denuncias <span class="bo-contador bo-contador--rojo">7</span></a>
            <a href="#" class="bo-nav__link">Transacciones</a>
            <a href="#" class="bo-nav__link">Chats y mensajes</a>
            <a href="#" class="bo-nav__link">Categorías</a>
            <a href="#" class="bo-nav__link">Ajustes</a>
        </nav>

        <div class="bo-perfil">
            <span class="bo-perfil__avatar">JC</span>
            <div>
                <strong>Joel C.</strong>
                <small>Superadmin</small>
            </div>
        </div>
    </aside>

    <main class="bo-main">
        <header class="bo-cabecera">
            <div>
                <h1>Resumen</h1>
                <p class="bo-gris">Lo que pasa hoy en el marketplace</p>
            </div>
            <div class="bo-cabecera__acciones">
                <input type="search" class="bo-buscar" placeholder="Buscar productos, usuarios, pedidos" aria-label="Buscar">
                <select class="bo-boton" aria-label="Periodo">
                    <option>Últimos 7 días</option>
                    <option>Últimos 30 días</option>
                </select>
                <button class="bo-boton bo-boton--verde">Exportar informe</button>
            </div>
        </header>

        <section class="bo-kpis">
            <article class="bo-card bo-kpi">
                <p class="bo-gris">Usuarios activos</p>
                <p class="bo-kpi__valor">12.480</p>
                <p class="bo-verde">+4,2 % vs semana pasada</p>
            </article>
            <article class="bo-card bo-kpi">
                <p class="bo-gris">Productos publicados</p>
                <p class="bo-kpi__valor">3.215</p>
                <p class="bo-verde">+312 esta semana</p>
            </article>
            <article class="bo-card bo-kpi">
                <p class="bo-gris">Ventas cerradas</p>
                <p class="bo-kpi__valor">864</p>
                <p class="bo-gris">Volumen: 41.920 €</p>
            </article>
            <article class="bo-card bo-kpi">
                <p class="bo-gris">Denuncias pendientes</p>
                <p class="bo-kpi__valor bo-rojo">7</p>
                <p class="bo-rojo">2 con más de 24 h</p>
            </article>
        </section>

        <div class="bo-grid">
            <section class="bo-card">
                <div class="bo-card__cabecera">
                    <h2>Productos pendientes de revisión</h2>
                    <div class="bo-filtros">
                        <button class="bo-chip bo-chip--activo">Todos</button>
                        <button class="bo-chip">Marcados por IA</button>
                        <button class="bo-chip">Precio sospechoso</button>
                    </div>
                </div>
                <table class="bo-tabla">
                    <thead>
                        <tr><th>Producto</th><th>Vendedor</th><th>Precio</th><th>Estado</th><th class="bo-dcha">Acciones</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><div class="bo-producto"><span class="bo-miniatura"></span><div><strong>iPhone 13 128 GB</strong><small>Móviles · Valencia</small></div></div></td>
                            <td>marta_g</td>
                            <td><strong>120 €</strong></td>
                            <td><span class="bo-tag bo-tag--rojo">Precio sospechoso</span></td>
                            <td class="bo-dcha"><button class="bo-boton bo-boton--verde">Aprobar</button> <button class="bo-boton">Rechazar</button></td>
                        </tr>
                        <tr>
                            <td><div class="bo-producto"><span class="bo-miniatura"></span><div><strong>Bicicleta de montaña Talla M</strong><small>Deporte · Madrid</small></div></div></td>
                            <td>david.r</td>
                            <td><strong>280 €</strong></td>
                            <td><span class="bo-tag bo-tag--ambar">Nuevo vendedor</span></td>
                            <td class="bo-dcha"><button class="bo-boton bo-boton--verde">Aprobar</button> <button class="bo-boton">Rechazar</button></td>
                        </tr>
                        <tr>
                            <td><div class="bo-producto"><span class="bo-miniatura"></span><div><strong>Zapatillas Nike Air 42</strong><small>Moda · Barcelona</small></div></div></td>
                            <td>lucia_vende</td>
                            <td><strong>45 €</strong></td>
                            <td><span class="bo-tag bo-tag--azul">Marcado por IA</span></td>
                            <td class="bo-dcha"><button class="bo-boton bo-boton--verde">Aprobar</button> <button class="bo-boton">Rechazar</button></td>
                        </tr>
                        <tr>
                            <td><div class="bo-producto"><span class="bo-miniatura"></span><div><strong>Sofá 3 plazas gris</strong><small>Hogar · Sevilla</small></div></div></td>
                            <td>pablo_m</td>
                            <td><strong>150 €</strong></td>
                            <td><span class="bo-tag bo-tag--ambar">Fotos de stock</span></td>
                            <td class="bo-dcha"><button class="bo-boton bo-boton--verde">Aprobar</button> <button class="bo-boton">Rechazar</button></td>
                        </tr>
                    </tbody>
                </table>
                <a href="#" class="bo-enlace bo-card__pie">Ver los 18 productos pendientes →</a>
            </section>

            <section class="bo-card bo-denuncias">
                <h2>Denuncias recientes</h2>
                <article class="bo-denuncia">
                    <div class="bo-denuncia__fila"><strong>Posible estafa</strong><span class="bo-rojo">hace 26 h</span></div>
                    <p class="bo-gris">Pide pago fuera de la app · usuario <strong class="bo-negro">vend_2291</strong></p>
                    <a href="#" class="bo-enlace">Revisar chat</a>
                </article>
                <article class="bo-denuncia">
                    <div class="bo-denuncia__fila"><strong>Producto prohibido</strong><span class="bo-gris">hace 3 h</span></div>
                    <p class="bo-gris">Anuncio de medicamentos · <strong class="bo-negro">Salud</strong></p>
                    <a href="#" class="bo-enlace">Ver anuncio</a>
                </article>
                <article class="bo-denuncia">
                    <div class="bo-denuncia__fila"><strong>Lenguaje ofensivo</strong><span class="bo-gris">hace 40 min</span></div>
                    <p class="bo-gris">Mensaje a comprador · usuario <strong class="bo-negro">toni_88</strong></p>
                    <a href="#" class="bo-enlace">Revisar chat</a>
                </article>
            </section>
        </div>

        <section class="bo-card">
            <div class="bo-card__cabecera">
                <h2>Últimos usuarios registrados</h2>
                <a href="#" class="bo-enlace">Gestionar usuarios →</a>
            </div>
            <table class="bo-tabla">
                <thead>
                    <tr><th>Usuario</th><th>Ubicación</th><th>Anuncios</th><th>Valoración</th><th>Verificado</th><th class="bo-dcha">Acción</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Laura Pérez</strong><small>laura.p@correo.com</small></td>
                        <td>Zaragoza</td><td>3</td><td>—</td>
                        <td><span class="bo-tag bo-tag--verde">Sí</span></td>
                        <td class="bo-dcha"><a href="#" class="bo-enlace">Ver perfil</a></td>
                    </tr>
                    <tr>
                        <td><strong>Sergio Ruiz</strong><small>sruiz@correo.com</small></td>
                        <td>Bilbao</td><td>12</td><td>4,8 ★</td>
                        <td><span class="bo-tag bo-tag--verde">Sí</span></td>
                        <td class="bo-dcha"><a href="#" class="bo-enlace">Ver perfil</a></td>
                    </tr>
                    <tr>
                        <td><strong>vend_2291</strong><small>sin email confirmado</small></td>
                        <td>Desconocida</td><td>27</td><td>2,1 ★</td>
                        <td><span class="bo-tag bo-tag--rojo">No</span></td>
                        <td class="bo-dcha"><a href="#" class="bo-enlace bo-rojo">Suspender</a></td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
