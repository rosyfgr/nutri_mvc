<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ver Antecedentes</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/b_ant_controlaor.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_ant_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">
        <form class="form-ficha">
            <h1 class="titulo-form">DATOS GUARDADOS</h1>

            <?php if ($f): ?>

                <div class="fila">
                    <label>Nombre del Paciente</label>
                    <input type="text" value="<?php echo htmlspecialchars($f['nombre'] ?? ''); ?>" disabled>
                </div>

                <div class="fila">
                    <label>Heredofamiliares</label>
                    <textarea rows="3" disabled><?php echo htmlspecialchars($f['heredofamiliares'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Pers. Patológicas</label>
                    <textarea rows="3" disabled><?php echo htmlspecialchars($f['per_patologicas'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>No Patológicas</label>
                    <textarea rows="3" disabled><?php echo htmlspecialchars($f['no_patologicas'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Medicamentos</label>
                    <textarea rows="2" disabled><?php echo htmlspecialchars($f['medicamentos'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Suplementos</label>
                    <textarea rows="2" disabled><?php echo htmlspecialchars($f['suplementos'] ?? ''); ?></textarea>
                </div>

                <div class="fila">
                    <label>Malestares Seleccionados</label>
                    <input type="text" value="<?php echo htmlspecialchars($malestares_texto); ?>" disabled>
                </div>

            <?php else: ?>
                <div style="text-align:center; padding:20px; background:white; border-radius:15px; color:red;">
                    <h3>No se encontraron datos</h3>
                    <p>El cliente con ID <?php echo htmlspecialchars($id); ?> no tiene antecedentes registrados.</p>
                </div>
            <?php endif; ?>

            <div class="fila-boton">
                <a href="../controlador/b_ant_controlador.php" class="btn-actualizar">Regresar</a>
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
    menu.classList.toggle("activo") ;
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>

</body>
</html>