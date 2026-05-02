
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Servicios</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        body {
            background-color: #adc4a2;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .contenedor-servicios {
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

        .seccion-servicios {
            margin-bottom: 40px;
        }
        .seccion-titulo {
            color: #2c3a2c;
            font-size: 24px;
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 3px solid #5d7547;
        }

        /* Servicios destacados (cards arriba) */
        .destacados-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .destacado-card {
            background: #fde0b8;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: 0.2s;
        }
        .destacado-card:hover { transform: translateY(-3px); }
        .destacado-card .emoji { font-size: 40px; margin-bottom: 10px; }
        .destacado-card h4 { color: #2c3a2c; margin: 8px 0; font-size: 16px; }
        .destacado-card p { color: #5d4427; font-size: 13px; margin: 0; }

        /* Cards de paquetes/precios */
        .paquetes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .paquete-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            transition: 0.2s;
            border-top: 6px solid #5d7547;
        }
        .paquete-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }

        .paquete-card.promo { border-top-color: #d97a2c; background: linear-gradient(135deg, #fff7ec, #fde0b8); }

        .paquete-card .descripcion {
            color: #2c3a2c;
            font-size: 15px;
            font-weight: 500;
            line-height: 1.4;
            min-height: 65px;
            margin-bottom: 15px;
        }
        .paquete-card .precio {
            color: #5d7547;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .paquete-card.promo .precio { color: #d97a2c; }
        .paquete-card .precio-mxn {
            font-size: 13px;
            color: #888;
            margin-bottom: 15px;
        }
        .paquete-card .btn-agendar {
            background: #5d7547;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin-top: auto;
            transition: 0.2s;
        }
        .paquete-card .btn-agendar:hover { background: #46583a; }
        .paquete-card.promo .btn-agendar { background: #d97a2c; }
        .paquete-card.promo .btn-agendar:hover { background: #b66317; }

        .badge-promo {
            display: inline-block;
            background: #d97a2c;
            color: white;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 10px;
            align-self: flex-start;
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

        .nota-precios {
            text-align: center;
            background: #d6f0c2;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 30px;
            color: #2c3a2c;
            font-size: 14px;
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
        <a href="../controlador/altas_controlador.php"  class="btn-opcion">Tu perfil</a>
        <a href="../controlador/alta_cita_controlaor.php"     class="btn-opcion">Solicita tu cita</a>
        <a href="../controlador/ubicacion_controlador.php" class="btn-opcion">Ubicación</a>
        <a href="../../controlador/inicio_controlador.php"    class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>


<div class="contenedor-servicios">

    <a href="home_controlador.php" class="btn-volver-arriba">← Volver al inicio</a>

    <h1 class="titulo-pagina">🌟 Nuestros Servicios</h1>
    <p class="subtitulo">Eduardo Román · Nutrición, salud y entrenamiento</p>

    <!-- ⭐ Servicios destacados -->
    <section class="seccion-servicios">
        <h2 class="seccion-titulo">⭐ Servicios destacados</h2>
        <div class="destacados-grid">
            <div class="destacado-card">
                <div class="emoji">🥗</div>
                <h4>Plan nutricional</h4>
                <p>Diseño personalizado de alimentación según tus objetivos</p>
            </div>
            <div class="destacado-card">
                <div class="emoji">📊</div>
                <h4>Evaluación antropométrica</h4>
                <p>Medición completa de composición corporal</p>
            </div>
            <div class="destacado-card">
                <div class="emoji">🏋️</div>
                <h4>Entrenamiento</h4>
                <p>Rutinas adaptadas para complementar tu plan</p>
            </div>
            <div class="destacado-card">
                <div class="emoji">💊</div>
                <h4>Suplementación</h4>
                <p>Recomendaciones profesionales según tus necesidades</p>
            </div>
        </div>
    </section>

    <!-- 📦 Paquetes Básicos -->
    <section class="seccion-servicios">
        <h2 class="seccion-titulo">📦 Paquetes Básicos</h2>

        <div class="paquetes-grid">
            <?php
if (!$basicos) {
    die("Error en basicos: " . mysqli_error($conexion));
}
?>
    <?php while ($p = mysqli_fetch_assoc($basicos)) { ?>
        <div class="paquete-card">
            <div class="descripcion"><?php echo $p['descripcion']; ?></div>
            <div class="precio">$<?php echo number_format($p['precio'], 2); ?></div>
            <div class="precio-mxn">MXN</div>
            <a href="alta_cita.php" class="btn-agendar">📅 Agendar cita</a>
        </div>
    <?php } ?>
</div>
    </section>

    <!-- 🎁 Paquetes Promocionales -->
    <section class="seccion-servicios">
        <h2 class="seccion-titulo">🎁 Paquetes Promocionales</h2>

        <div class="paquetes-grid">
            <?php
if (!$promos) {
    die("Error en promos: " . mysqli_error($conexion));
}
?>
            <?php while ($p = mysqli_fetch_assoc($promos)) { ?>
                <div class="paquete-card promo">
                    <span class="badge-promo">PROMO</span>
                    <div class="descripcion"><?php echo $p['descripcion']; ?></div>
                    <div class="precio">$<?php echo number_format($p['precio'], 2); ?></div>
                    <div class="precio-mxn">MXN</div>
                    <a href="alta_cita.php" class="btn-agendar">📅 Agendar cita</a>
                </div>
            <?php } ?>
        </div>
    </section>

    <div class="nota-precios">
        💡 Los precios pueden variar según necesidades específicas. Te invitamos a agendar una primera consulta para diseñar el plan ideal para ti.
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
