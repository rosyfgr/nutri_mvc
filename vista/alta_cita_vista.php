<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Solicita una cita</title>
<link rel="stylesheet" href="eu.css">
<style>
        .form-cita {
            width: 850px;
            margin: 30px auto;
            background: linear-gradient(135deg, #d6f0c2, #c8e8b3);
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        .titulo-cita {
            text-align: center;
            font-size: 28px;
            color: #2c3a2c;
            margin-bottom: 25px;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .alerta {
            padding: 12px 20px;
            border-radius: 15px;
            margin-bottom: 18px;
            font-size: 14px;
            text-align: center;
        }
        .alerta-error    { background: #ffd6d6; color: #882222; border: 1px solid #c84141; }

        .campo-pill {
            display: flex;
            align-items: center;
            background: #fde0b8;
            padding: 6px 12px;
            border-radius: 20px;
            margin-bottom: 14px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            transition: 0.2s;
        }
        .campo-pill:focus-within {
            box-shadow: 0 4px 12px rgba(93,117,71,0.2);
        }
        .campo-pill label {
            width: 110px;
            font-weight: bold;
            color: #2c3a2c;
            text-align: right;
            padding-right: 12px;
        }
        .campo-pill input,
        .campo-pill select {
            flex: 1;
            padding: 9px 14px;
            border-radius: 18px;
            border: none;
            background: white;
            font-size: 14px;
            outline: none;
        }
        .fila-plan-duracion {
            display: grid;
            grid-template-columns: 2.2fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }
        .fila-plan-duracion .campo-pill { margin-bottom: 0; min-width: 0; }
        .fila-plan-duracion .campo-pill label { width: 90px; font-size: 13px; }
        .fila-plan-duracion .campo-pill select { min-width: 0; max-width: 100%; }

        .grid-fecha-hora {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 18px;
        }
        .caja-fecha, .caja-hora {
            background: #f0f9e3;
            border: 2px solid #5d7547;
            border-radius: 14px;
            padding: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .caja-fecha h4, .caja-hora h4 {
            margin: 0 0 12px;
            text-align: center;
            color: #2c3a2c;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        .caja-fecha input[type="date"] {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
            background: white;
        }
        .lista-horas {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .lista-horas label {
            display: block;
            background: #c9dcb1;
            padding: 9px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            text-align: center;
            transition: 0.2s;
            border-bottom: 2px solid #5d7547;
        }
        .lista-horas label:hover { background: #b0c89a; }
        .lista-horas input[type="radio"] { display: none; }
        .lista-horas input[type="radio"]:checked + span {
            background: #5d7547;
            color: white;
            display: block;
            padding: 9px 14px;
            border-radius: 8px;
            margin: -9px -14px;
        }

        .btn-reservar-wrap {
            text-align: center;
            margin-top: 35px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        .btn-reservar {
            background: linear-gradient(135deg, #fde0b8, #f5cf95);
            color: #2c3a2c;
            padding: 12px 40px;
            border-radius: 25px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(217,122,44,0.25);
            transition: 0.2s;
        }
        .btn-reservar:hover {
            background: linear-gradient(135deg, #f5cf95, #e8b87d);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(217,122,44,0.35);
        }
        .btn-volver-cita {
            background: #ccc;
            color: #333;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
        }
        .ayuda {
            font-size: 12px;
            color: #666;
            text-align: center;
            margin-bottom: 15px;
        }
</style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/citas_controlador.php"     class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_citas_controlador.php"   class="btn-opcion">Ver citas</a>
        <a href="../controlador/home_controlador.php"      class="btn-opcion cerrar">Inicio</a>
        <a href="../inicio_controlador.php"    class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<form method="POST" class="form-cita">
    <h1 class="titulo-cita">REGISTRA UNA CITA</h1>

    <?php if ($mensaje_error): ?>
        <div class="alerta alerta-error">⚠️ <?php echo $mensaje_error; ?></div>
    <?php endif; ?>

    <div class="campo-pill">
        <label>Nombre:</label>
        <input type="text" name="nombre_cliente" placeholder="Escribe tu nombre completo" required
               value="<?php echo isset($_POST['nombre_cliente']) ? htmlspecialchars($_POST['nombre_cliente']) : ''; ?>">
    </div>
    <p class="ayuda">📌 Tu nombre debe coincidir con uno ya registrado en el sistema</p>

    <div class="campo-pill">
        <label>Motivo:</label>
        <input type="text" name="motivo" placeholder="Ej: Subir de peso, control mensual..." required
               value="<?php echo isset($_POST['motivo']) ? htmlspecialchars($_POST['motivo']) : ''; ?>">
    </div>

    <div class="fila-plan-duracion">
        <div class="campo-pill">
            <label>Plan:</label>
            <select name="id_plan" required>
                <option value="">Seleccionar plan</option>
                <?php while($p = mysqli_fetch_assoc($planes)) { ?>
                    <option value="<?php echo $p['id_plan']; ?>">
                        <?php echo $p['descripcion']." ($".number_format($p['precio'],2).")"; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="campo-pill">
            <label>Duración:</label>
            <select name="duracion" required>
                <option value="30">30 minutos</option>
                <option value="45">45 minutos</option>
                <option value="60" selected>1 hora</option>
                <option value="90">1 hora 30 min</option>
            </select>
        </div>
    </div>

    <div class="grid-fecha-hora">
        <div class="caja-fecha">
            <h4>📅 FECHA</h4>
            <input type="date" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
        </div>

        <div class="caja-hora">
            <h4>🕐 HORARIOS DISPONIBLES</h4>
            <div class="lista-horas">
                <?php foreach($horarios as $i => $h) { ?>
                    <label>
                        <input type="radio" name="hora" value="<?php echo $h; ?>" <?php if($i==0) echo 'required'; ?>>
                        <span><?php echo date("g:i A", strtotime($h)); ?></span>
                    </label>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="btn-reservar-wrap">
        <a href="../controlador/citas_controlador.php" class="btn-volver-cita">← Volver</a>
        <button type="submit" name="guardar" class="btn-reservar">Reservar</button>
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