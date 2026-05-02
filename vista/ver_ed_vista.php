<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ver Evaluación Dietética</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/evaluaciones_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_dietetica_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="form-ficha">

        <h1 class="titulo-form">EVALUACIÓN DIETÉTICA</h1>

        <p style="text-align:center; margin-bottom:20px;">
            <strong><?php echo $cliente['nombre']; ?></strong> — <?php echo $total; ?> registro(s)
        </p>

        <?php if ($total === 0): ?>

            <p style="text-align:center; color:#666;">
                No hay registros para este cliente.
            </p>

        <?php else: ?>

            <?php $num = $total; while($f = mysqli_fetch_assoc($registros)): ?>

            <div class="bloque-registro">
                <h3>Registro #<?php echo $num--; ?> | ID: <?php echo $f['id_ed']; ?></h3>

                <div class="fila"><label>Desayuno</label><input type="text" value="<?php echo $f['desayuno']; ?>" disabled></div>
                <div class="fila"><label>Almuerzo</label><input type="text" value="<?php echo $f['almuerzo']; ?>" disabled></div>
                <div class="fila"><label>Colación 1</label><input type="text" value="<?php echo $f['colacion']; ?>" disabled></div>
                <div class="fila"><label>Comida</label><input type="text" value="<?php echo $f['comida']; ?>" disabled></div>
                <div class="fila"><label>Colación 2</label><input type="text" value="<?php echo $f['colacion2']; ?>" disabled></div>
                <div class="fila"><label>Cena</label><input type="text" value="<?php echo $f['cena']; ?>" disabled></div>
                <div class="fila"><label>Extras</label><input type="text" value="<?php echo $f['extras']; ?>" disabled></div>

            </div>

            <?php endwhile; ?>

        <?php endif; ?>

        <div class="fila-boton">
            <a href="../controlador/b_dietetica_controlador.php" class="btn-actualizar">← Volver</a>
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