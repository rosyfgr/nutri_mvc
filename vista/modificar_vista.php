<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="eu.css" rel="stylesheet" type="text/css">
</head>
<body>

<?php if ($mensaje != ""): ?>
<div id="toast" class="toast">
    <?php echo $mensaje; ?>
</div>
<?php endif; ?>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/home_controlador.php" class="btn-opcion cerrar">Inicio</a>
        <a href="../controlador/altas_controlador.php" class="btn-opcion">Altas</a>
        <a href="../controlador/bajas_controlador.php" class="btn-opcion">Bajas</a>
        <a href="../controlador/modificaciones_controlador.php" class="btn-opcion">Modificaciones</a>
        <a href="../controlador/consultas_controlador.php" class="btn-opcion">Consultas</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<form class="form-ficha" method="POST">

    <h1 class="titulo-form">CLIENTE</h1>

    <!-- ID visible -->
    <div class="fila">
        <label>ID</label>
        <input type="text" value="<?php echo $fila['id_cliente'] ?? ''; ?>" disabled>
    </div>

    <!-- ID oculto -->
    <input type="hidden" name="id" value="<?php echo $fila['id_cliente'] ?? ''; ?>">

    <div class="fila">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?php echo $fila['nombre'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Fecha</label>
        <input type="date" name="fecha" value="<?php echo $fila['fecha_nacimiento'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Celular</label>
        <input type="text" name="celular" value="<?php echo $fila['celular'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Correo</label>
        <input type="text" name="correo" value="<?php echo $fila['correo'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Edad</label>
        <input type="text" name="edad" value="<?php echo $fila['edad'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Sexo</label>
        <input type="text" name="sexo" value="<?php echo $fila['sexo'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Nacionalidad</label>
        <input type="text" name="nacionalidad" value="<?php echo $fila['nacionalidad'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Ocupación</label>
        <input type="text" name="ocupacion" value="<?php echo $fila['ocupacion'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Religión</label>
        <input type="text" name="religion" value="<?php echo $fila['religion'] ?? ''; ?>">
    </div>

    <button type="submit" class="btn-actualizar">Actualizar</button>
    <a href="../controlador/modificaciones_controlador.php" class="btn-actualizar">Atrás</a>

</form>

<script>
setTimeout(() => {
    let toast = document.getElementById("toast");
    if (toast) {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 500);
    }
}, 5000);

function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>

</body>
</html>