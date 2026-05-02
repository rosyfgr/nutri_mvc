<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ubicación y Contacto</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        body {
            background-color: #adc4a2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .contenedor-ubicacion {
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
        }

        .titulo-pagina {
            text-align: center;
            color: #2c3a2c;
            font-size: 36px;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        .subtitulo {
            text-align: center;
            color: #5d7547;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .grid-principal {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .caja-mapa {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
        }
        .caja-mapa iframe {
            width: 100%;
            height: 450px;
            border: 0;
            display: block;
        }
        .caja-mapa-header {
            background: #5d7547;
            color: white;
            padding: 12px 20px;
            font-weight: bold;
            font-size: 16px;
        }

        .caja-info {
            background: #d6f0c2;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }
        .caja-info h3 {
            color: #2c3a2c;
            margin-top: 0;
            border-bottom: 2px solid #5d7547;
            padding-bottom: 10px;
            font-size: 18px;
        }
        .item-info {
            display: flex;
            align-items: flex-start;
            margin: 18px 0;
            font-size: 14px;
            color: #2c3a2c;
        }
        .item-info .icono {
            font-size: 22px;
            margin-right: 12px;
            min-width: 30px;
        }
        .item-info .texto { flex: 1; line-height: 1.4; }
        .item-info strong {
            display: block;
            margin-bottom: 3px;
            color: #1c2e1c;
        }
        .item-info a { color: #2c3a2c; text-decoration: none; }
        .item-info a:hover { text-decoration: underline; }

        .acciones-rapidas {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .btn-accion {
            flex: 1;
            min-width: 100px;
            padding: 10px;
            background: #5d7547;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }
        .btn-accion:hover { background: #46583a; }
        .btn-accion.wapp { background: #25d366; }
        .btn-accion.wapp:hover { background: #1ea854; }
        .btn-accion.tel { background: #fde0b8; color: #2c3a2c; }
        .btn-accion.tel:hover { background: #f5cf95; }

        @media (max-width: 800px) {
            .grid-principal { grid-template-columns: 1fr; }
        }

        .btn-volver-arriba {
            display: inline-block;
            background: #ccc;
            color: #333;
            padding: 10px 25px;
            border-radius: 20px;
            text-decoration: none;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/home_controlador.php"      class="btn-opcion cerrar">Inicio</a>
        <a href="../controlador/altas_controlador.php"     class="btn-opcion">Tu perfil</a>
        <a href="../controlador/alta_cita_controlador.php" class="btn-opcion">Solicita tu cita</a>
        <a href="../controlador/servicios_controlador.php" class="btn-opcion">Servicios</a>
        <a href="../controlador/ubicacion_controlador.php" class="btn-opcion">Ubicación</a>
    </div>
</div>

<div class="contenedor-ubicacion">

    <a href="home_controlador.php" class="btn-volver-arriba">← Volver al inicio</a>

    <h1 class="titulo-pagina">📍 Encuéntranos</h1>
    <p class="subtitulo">Eduardo Román · Nutrición, salud y entrenamiento</p>

    <div class="grid-principal">

        <div class="caja-mapa">
            <div class="caja-mapa-header">🗺️ Nuestra ubicación</div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3776.4234567890123!2d-99.5400!3d18.3450!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTjCsDIwJzQyLjAiTiA5OcKwMzInMjQuMCJX!5e0!3m2!1ses!2smx!4v1700000000000"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div class="caja-info">
            <h3>📌 Información de contacto</h3>

            <div class="item-info">
                <span class="icono">🏠</span>
                <span class="texto">
                    <strong>Dirección</strong>
                    Av. Insurgentes #123, Col. Centro<br>
                    Iguala de la Independencia, Guerrero<br>
                    C.P. 40000
                </span>
            </div>

            <div class="item-info">
                <span class="icono">📞</span>
                <span class="texto">
                    <strong>Teléfono</strong>
                    <a href="tel:7331234567">733 123 4567</a>
                </span>
            </div>

            <div class="item-info">
                <span class="icono">✉️</span>
                <span class="texto">
                    <strong>Correo</strong>
                    <a href="mailto:contacto@eduardoroman.com">contacto@eduardoroman.com</a>
                </span>
            </div>

            <div class="item-info">
                <span class="icono">🚗</span>
                <span class="texto">
                    <strong>Cómo llegar</strong>
                    A 2 cuadras del Zócalo, frente al mercado municipal. Estacionamiento gratuito.
                </span>
            </div>

            <div class="acciones-rapidas">
                <a href="https://wa.me/527331234567" target="_blank" class="btn-accion wapp">💬 WhatsApp</a>
                <a href="tel:7331234567" class="btn-accion tel">📞 Llamar</a>
                <a href="https://maps.google.com/?q=Iguala+de+la+Independencia,+Guerrero" target="_blank" class="btn-accion">🧭 Cómo llegar</a>
            </div>
        </div>

    </div>

</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>

</body>
</html>