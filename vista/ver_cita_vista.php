<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Detalle de Cita</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/b_citas_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/home_controlador.php" class="btn-opcion cerrar">Inicio</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>
<style>
        * { box-sizing: border-box; }

        body {
            background-color: #adc4a2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .form-cita-ver {
            width: 700px;
            max-width: 95%;
            margin: 30px auto;
            background: linear-gradient(135deg, #d6f0c2, #c8e8b3);
            padding: 40px 50px;
            border-radius: 25px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }

        .titulo-cita {
            text-align: center;
            font-size: 28px;
            color: #2c3a2c;
            margin: 0 0 30px;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .seccion-titulo {
            text-align: center;
            color: #2c3a2c;
            font-size: 16px;
            font-weight: bold;
            margin: 22px 0 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #5d7547;
            letter-spacing: 0.5px;
        }

        /* TODAS las filas usan exactamente el mismo grid */
        .fila-form {
            display: grid;
            grid-template-columns: 130px 1fr;
            align-items: center;
            gap: 20px;
            margin-bottom: 14px;
        }
        .fila-form > label {
            font-weight: bold;
            color: #2c3a2c;
            font-size: 14px;
            text-align: left;
        }
        .fila-form > input,
        .fila-form > .campo-doble {
            width: 100%;
        }
        .fila-form input {
            padding: 11px 16px;
            border-radius: 22px;
            border: none;
            background: #f9ffef;
            font-size: 14px;
            font-family: Arial, sans-serif;
            outline: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            color: #2c3a2c;
            opacity: 1;
            text-overflow: ellipsis;
        }

        .fila-doble-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 14px;
        }
        .fila-doble-form .fila-form {
            margin-bottom: 0;
            grid-template-columns: 80px 1fr;
            gap: 12px;
        }

        .botones-form {
            text-align: center;
            margin-top: 30px;
        }
        .btn-form-volver {
            background: linear-gradient(135deg, #fde0b8, #f5cf95);
            color: #2c3a2c;
            padding: 12px 40px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(217,122,44,0.2);
            display: inline-block;
            transition: 0.2s;
        }
        .btn-form-volver:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(217,122,44,0.3);
        }
    </style>

<form class="form-cita-ver">
    <h1 class="titulo-cita">DETALLE DE CITA</h1>

    <?php if ($f): ?>

    <h3 class="seccion-titulo">Información del cliente</h3>

    <div class="fila-form">
        <label>Cliente</label>
        <input type="text" value="[<?php echo $f['id_cliente']; ?>] <?php echo $f['nombre']; ?>" disabled>
    </div>

    <div class="fila-form">
        <label>Celular</label>
        <input type="text" value="<?php echo $f['celular']; ?>" disabled>
    </div>

    <h3 class="seccion-titulo">Detalles de la cita</h3>

    <div class="fila-doble-form">
        <div class="fila-form">
            <label>Fecha</label>
            <input type="text" value="<?php echo $f['fecha']; ?>" disabled>
        </div>
        <div class="fila-form">
            <label>Hora</label>
            <input type="text" value="<?php echo date('g:i A', strtotime($f['hora'])); ?>" disabled>
        </div>
    </div>

    <div class="fila-form">
        <label>Duración</label>
        <input type="text" value="<?php echo $f['duracion']; ?> minutos" disabled>
    </div>

    <div class="fila-form">
        <label>Motivo</label>
        <input type="text" value="<?php echo $f['motivo']; ?>" disabled>
    </div>

    <h3 class="seccion-titulo">Plan contratado</h3>

    <div class="fila-form">
        <label>Plan</label>
        <input type="text" value="<?php echo $f['plan_desc']; ?>" disabled>
    </div>

    <div class="fila-form">
        <label>Precio</label>
        <input type="text" value="$<?php echo number_format($f['precio'],2); ?>" disabled>
    </div>

    <?php else: ?>
        <p style="text-align:center; color:#666; margin:30px 0;">Cita no encontrada.</p>
    <?php endif; ?>

    <div class="botones-form">
        <a href="../controlador/b_citas_controlador.php" class="btn-form-volver">← Volver</a>
    </div>
</form>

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