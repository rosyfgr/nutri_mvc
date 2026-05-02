<?php if (isset($error)): ?>
    <div style="background:#f4a4a4; padding:12px 20px; border-radius:10px; margin:10px 20px; color:#700;">
        ERROR: <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Alta Antecedentes</title>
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

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/b_ant_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_ant_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form method="POST" action="../controlador/a_ant_controlador.php?id=<?php echo htmlspecialchars($id_preseleccionado); ?>" class="form-ficha">
            <h1 class="titulo-form">ANTECEDENTES</h1>

           <div class="fila">
                <label>Cliente</label>
                <?php if ($id_preseleccionado): ?>
                    <?php 
                    $id_seguro = mysqli_real_escape_string($conexion, $id_preseleccionado);
                    $c = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id_seguro'")); 
                    ?>
                    <input type="text" value="[<?php echo htmlspecialchars($id_preseleccionado); ?>] <?php echo htmlspecialchars($c['nombre'] ?? 'Desconocido'); ?>" disabled>
                    <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($id_preseleccionado); ?>">
                <?php else: ?>
                    <select name="id_cliente" required>
                        <option value="">Seleccionar</option>
                        <?php while($row = mysqli_fetch_assoc($clientes)) { ?>
                            <option value="<?php echo $row['id_cliente']; ?>">
                                <?php echo htmlspecialchars($row['id_cliente']); ?> - <?php echo htmlspecialchars($row['nombre']); ?>
                            </option>
                        <?php } ?>
                    </select>
                <?php endif; ?>
            </div>

            <div class="fila">
                <label>Antecedentes Heredofamiliares</label>
                <textarea name="heredofamiliares" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>Personales Patológicas</label>
                <textarea name="per_patologicas" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>No Patológicas</label>
                <textarea name="no_patologicas" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>Medicamentos</label>
                <textarea name="medicamentos" rows="3"></textarea>
            </div>

            <div class="fila">
                <label>Suplementos</label>
                <textarea name="suplementos" rows="3"></textarea>
            </div>

            <div class="fila-malestares">
                <label>Malestares</label>
                <div class="grid-checkbox">
                    <label class="check-item"><input type="checkbox" name="fatiga" value="1"> Fatiga</label>
                    <label class="check-item"><input type="checkbox" name="mareos" value="1"> Mareos</label>
                    <label class="check-item"><input type="checkbox" name="alteraciones_digestivas" value="1"> Alteraciones Digestivas</label>
                    <label class="check-item"><input type="checkbox" name="dolor_articular" value="1"> Dolor Articular</label>
                    <label class="check-item"><input type="checkbox" name="caida_cabello" value="1"> Caída de Cabello</label>
                    <label class="check-item"><input type="checkbox" name="ansiedad" value="1"> Ansiedad</label>
                    <label class="check-item"><input type="checkbox" name="somnolencia" value="1"> Somnolencia</label>
                </div>
                </div>

            <div class="fila">
                <label>Otros malestares</label>
                <input type="text" name="otros">
            </div>

            <div class="fila-boton">
                <input type="submit" name="guardar" value="Guardar">
            </div>

        </form>

        <div class="contenedor-logo">
            <img src="../ima/logo.png" class="logo-lateral">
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
</script>

</body>
</html>