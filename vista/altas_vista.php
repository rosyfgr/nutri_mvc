<?php require_once("../controlador/altas_controlador.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Altas</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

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
        <a href="../inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form method="POST" class="form-ficha">
            <h1 class="titulo-form">ALTAS</h1>

            <div class="fila">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>

            <div class="fila">
                <label>Fecha de nacimiento</label>
                <input type="date" name="fecha_nacimiento">
            </div>

            <div class="fila">
                <label>Celular</label>
                <input type="text" name="celular">
            </div>

            <div class="fila">
                <label>Correo</label>
                <input type="email" name="correo">
            </div>

            <div class="fila">
                <label>Edad</label>
                <input type="number" name="edad">
            </div>

            <div class="fila">
                <label>Sexo</label>
                <select name="sexo">
                    <option>Masculino</option>
                    <option>Femenino</option>
                </select>
            </div>

            <div class="fila">
                <label>Nacionalidad</label>
                <input type="text" name="nacionalidad">
            </div>

            <div class="fila">
                <label>Ocupación</label>
                <input type="text" name="ocupacion">
            </div>

            <div class="fila">
                <label>Religión</label>
                <input type="text" name="religion">
            </div>

            <div class="fila-boton">
                <input type="submit" value="Guardar">
            </div>

        </form>

        <div class="contenedor-logo">
            <img src="../ima/logo.png" class="logo-lateral">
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