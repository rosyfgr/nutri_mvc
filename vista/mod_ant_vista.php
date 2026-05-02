<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Antecedentes</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        .form-ficha {
            max-width: 750px;
            width: 100%;
            padding: 20px 30px;
            box-sizing: border-box;
        }

        .fila {
            display: grid;
            grid-template-columns: 220px 1fr;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .fila label {
            font-weight: bold;
            font-size: 13px;
            text-align: left;
            white-space: nowrap;
        }

        .form-ficha textarea,
        .form-ficha input[type="text"],
        .form-ficha select {
            border-radius: 20px;
            border: none;
            padding: 7px 14px;
            background: #f0f7e8;
            font-size: 13px;
            width: 100%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            resize: none;
            box-sizing: border-box;
        }

        .form-ficha textarea {
            border-radius: 12px;
            height: 38px;
        }

        .fila-malestares {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 12px;
            margin-bottom: 12px;
            align-items: start;
        }

        .fila-malestares > label {
            font-weight: bold;
            font-size: 13px;
            text-align: left;
            padding-top: 4px;
            white-space: nowrap;
        }

        .grid-checkbox {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 16px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            cursor: pointer;
            white-space: nowrap;
        }

        .check-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            border-radius: 50%;
            appearance: none;
            -webkit-appearance: none;
            background: #f0f7e8;
            border: 2px solid #7a9a7a;
            cursor: pointer;
            flex-shrink: 0;
        }

        .check-item input[type="checkbox"]:checked {
            background: #5a7a5a;
            border-color: #5a7a5a;
        }

        .contenedor-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding-top: 30px;
        }

        .logo-lateral {
            max-width: 220px;
        }
    </style>
</head>
<body>

<?php if ($mensaje): ?>
<div id="toast" class="toast"><?php echo $mensaje; ?></div>
<?php endif; ?>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/b_ant_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_ant_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../inicio.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form class="form-ficha" method="POST">
            <h1 class="titulo-form">MODIFICAR ANTECEDENTES</h1>

            <input type="hidden" name="id"      value="<?php echo $id; ?>">
            <input type="hidden" name="guardar" value="1">

            <div class="fila">
                <label>ID Cliente</label>
                <input type="text" value="<?php echo $id; ?>" disabled>
            </div>

            <div class="fila">
                <label>Heredofamiliares</label>
                <textarea name="heredofamiliares"><?php echo htmlspecialchars($f['heredofamiliares'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>Personales Patológicas</label>
                <textarea name="per_patologicas"><?php echo htmlspecialchars($f['per_patologicas'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>No Patológicas</label>
                <textarea name="no_patologicas"><?php echo htmlspecialchars($f['no_patologicas'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>Medicamentos</label>
                <textarea name="medicamentos"><?php echo htmlspecialchars($f['medicamentos'] ?? ''); ?></textarea>
            </div>

            <div class="fila">
                <label>Suplementos</label>
                <textarea name="suplementos"><?php echo htmlspecialchars($f['suplementos'] ?? ''); ?></textarea>
            </div>

            <div class="fila-malestares">
                <label>Malestares</label>
                <div class="grid-checkbox">
                    <label class="check-item"><input type="checkbox" name="fatiga" value="1" <?php if(!empty($f['fatiga'])) echo 'checked'; ?>> Fatiga</label>
                    <label class="check-item"><input type="checkbox" name="mareos" value="1" <?php if(!empty($f['mareos'])) echo 'checked'; ?>> Mareos</label>
                    <label class="check-item"><input type="checkbox" name="alteraciones_digestivas" value="1" <?php if(!empty($f['alteraciones_digestivas'])) echo 'checked'; ?>> Alteraciones Digestivas</label>
                    <label class="check-item"><input type="checkbox" name="dolor_articular" value="1" <?php if(!empty($f['dolor_articular'])) echo 'checked'; ?>> Dolor Articular</label>
                    <label class="check-item"><input type="checkbox" name="caida_cabello" value="1" <?php if(!empty($f['caida_cabello'])) echo 'checked'; ?>> Caída de Cabello</label>
                    <label class="check-item"><input type="checkbox" name="ansiedad" value="1" <?php if(!empty($f['ansiedad'])) echo 'checked'; ?>> Ansiedad</label>
                    <label class="check-item"><input type="checkbox" name="somnolencia" value="1" <?php if(!empty($f['somnolencia'])) echo 'checked'; ?>> Somnolencia</label>
                </div>
            </div>

            <div class="fila">
                <label>Otros malestares</label>
                <input type="text" name="otros" value="<?php echo htmlspecialchars($f['otros'] ?? ''); ?>">
            </div>

            <div class="fila-boton">
                <input type="submit" value="Actualizar">
                <a href="../controlador/b_ant_controlador.php" class="btn-actualizar" style="margin-left:10px;">← Volver</a>
            </div>
        </form>

        <div class="contenedor-logo">
            <img src="ima/logo.png" class="logo-lateral">
        </div>

    </div>
</div>

<script>
function toggleMenu() {
    var menu  = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}

setTimeout(() => {
    let toast = document.getElementById("toast");
    if (toast) { toast.style.opacity = "0"; setTimeout(() => toast.remove(), 500); }
}, 4000);
</script>
</body>
</html>