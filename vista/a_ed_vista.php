<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Agregar Evaluación Dietética</title>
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
        <a href="../inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <form class="form-ficha" method="POST" action="../controlador/a_ed_controlador.php?id=<?php echo $id; ?>">
        <h1 class="titulo-form">AGREGAR EVALUACIÓN DIETÉTICA</h1>

        <input type="hidden" name="id_cliente" value="<?php echo $id; ?>">
        <input type="hidden" name="guardar" value="1">

        <div class="fila">
            <label>Cliente</label>
            <input type="text" value="[<?php echo $id; ?>] <?php echo $cliente['nombre'] ?? ''; ?>" disabled>
        </div>

        <div class="fila"><label>Desayuno</label>   <input type="text" name="desayuno"  placeholder="Ej: avena, fruta, jugo"></div>
        <div class="fila"><label>Almuerzo</label>   <input type="text" name="almuerzo"  placeholder="Ej: fruta, yogur"></div>
        <div class="fila"><label>Colación 1</label> <input type="text" name="colacion"  placeholder="Ej: galletas, nueces"></div>
        <div class="fila"><label>Comida</label>     <input type="text" name="comida"    placeholder="Ej: arroz, pollo, verduras"></div>
        <div class="fila"><label>Colación 2</label> <input type="text" name="colacion2" placeholder="Ej: fruta, gelatina"></div>
        <div class="fila"><label>Cena</label>       <input type="text" name="cena"      placeholder="Ej: sopa, pan, leche"></div>
        <div class="fila"><label>Extras</label>     <input type="text" name="extras"    placeholder="Ej: refrescos, dulces"></div>

        <div class="fila-boton">
            <input type="submit" value="Guardar">
            <a href="../controlador/b_dietetica.php" class="btn-actualizar" style="margin-left:10px;">← Volver</a>
        </div>
    </form>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar"), boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>

</body>
</html>