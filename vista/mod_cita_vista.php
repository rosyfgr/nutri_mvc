<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Cita</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        * { box-sizing: border-box; }

        body {
            background-color: #adc4a2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Contenedor principal centrado */
        .form-cita-mod {
            width: 600px;
            max-width: calc(100% - 40px);
            margin: 30px auto;
            background: linear-gradient(135deg, #d6f0c2, #c8e8b3);
            padding: 40px 50px;
            border-radius: 25px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }

        .titulo-cita {
            text-align: center;
            font-size: 26px;
            color: #2c3a2c;
            margin: 0 0 28px;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        /* Cada fila ocupa 100% del contenedor */
        .grupo-campo {
            margin-bottom: 16px;
        }
        .grupo-campo label.titulo-campo {
            display: block;
            font-weight: bold;
            color: #2c3a2c;
            font-size: 14px;
            margin-bottom: 6px;
            padding-left: 8px;
        }

        .grupo-campo input,
        .grupo-campo select {
            width: 100% !important;
            min-width: 0;
            display: block !important;
            padding: 11px 18px !important;
            border-radius: 22px !important;
            border: none !important;
            background: #f9ffef !important;
            font-size: 14px !important;
            font-family: Arial, sans-serif !important;
            outline: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            color: #2c3a2c;
            text-align: left !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            transition: 0.2s;
        }
        .grupo-campo input:focus,
        .grupo-campo select:focus {
            box-shadow: 0 4px 10px rgba(93,117,71,0.25);
        }

        /* Fecha y Hora lado a lado, dentro del marco */
        .fila-doble {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .botones-form {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        .btn-form-actualizar {
            background: linear-gradient(135deg, #5d7547, #46583a);
            color: white;
            padding: 12px 38px;
            border: none;
            border-radius: 25px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(93,117,71,0.3);
            transition: 0.2s;
        }
        .btn-form-actualizar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(93,117,71,0.4);
        }
        .btn-form-volver {
            background: linear-gradient(135deg, #fde0b8, #f5cf95);
            color: #2c3a2c;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(217,122,44,0.2);
            display: inline-flex;
            align-items: center;
            transition: 0.2s;
        }
        .btn-form-volver:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(217,122,44,0.3);
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #4CAF50, #43a047);
            color: white;
            padding: 14px 24px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            font-size: 14px;
            z-index: 1000;
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body>

<?php if (!empty($mensaje)): ?>
<div id="toast" class="toast">✓ <?php echo $mensaje; ?></div>
<?php endif; ?>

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

<form class="form-cita-mod" method="POST">
    <h1 class="titulo-cita">MODIFICAR CITA</h1>

    <?php if (!empty($f)): ?>

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="grupo-campo">
        <label class="titulo-campo">Cliente</label>
        <select name="id_cliente" required>
            <?php while($c = mysqli_fetch_assoc($clientes)) { ?>
                <option value="<?php echo $c['id_cliente']; ?>"
                    <?php if($c['id_cliente'] == $f['id_cliente']) echo 'selected'; ?>>
                    [<?php echo $c['id_cliente']; ?>] <?php echo $c['nombre']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="grupo-campo">
        <label class="titulo-campo">Motivo</label>
        <input type="text" name="motivo" value="<?php echo $f['motivo']; ?>" required>
    </div>

    <div class="grupo-campo">
        <label class="titulo-campo">Plan</label>
        <select name="id_plan" required>
            <?php while($p = mysqli_fetch_assoc($planes)) { ?>
                <option value="<?php echo $p['id_plan']; ?>"
                    <?php if($p['id_plan'] == $f['id_plan']) echo 'selected'; ?>>
                    <?php echo $p['descripcion']." ($".number_format($p['precio'],2).")"; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="fila-doble">
        <div class="grupo-campo" style="margin-bottom:0;">
            <label class="titulo-campo">Fecha</label>
            <input type="date" name="fecha" value="<?php echo $f['fecha']; ?>" required>
        </div>
        <div class="grupo-campo" style="margin-bottom:0;">
            <label class="titulo-campo">Hora</label>
            <select name="hora" required>
                <?php foreach($horarios as $h) { ?>
                    <option value="<?php echo $h; ?>"
                        <?php if($h.':00' == $f['hora']) echo 'selected'; ?>>
                        <?php echo date("g:i A", strtotime($h)); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="grupo-campo">
        <label class="titulo-campo">Duración</label>
        <select name="duracion">
            <option value="30"  <?php if($f['duracion']==30) echo 'selected'; ?>>30 minutos</option>
            <option value="45"  <?php if($f['duracion']==45) echo 'selected'; ?>>45 minutos</option>
            <option value="60"  <?php if($f['duracion']==60) echo 'selected'; ?>>1 hora</option>
            <option value="90"  <?php if($f['duracion']==90) echo 'selected'; ?>>1 hora 30 min</option>
        </select>
    </div>

    <div class="botones-form">
        <a href="../controlador/b_citas_controlador.php" class="btn-form-volver">← Volver</a>
        <button type="submit" name="guardar" class="btn-form-actualizar">Actualizar</button>
    </div>

    <?php else: ?>
        <p style="text-align:center; color:#666; margin:30px 0;">Cita no encontrada.</p>
        <div class="botones-form">
            <a href="../controlador/b_citas_controlador.php" class="btn-form-volver">← Volver</a>
        </div>
    <?php endif; ?>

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