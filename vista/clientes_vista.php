<?php
require_once("../controlador/clientes_controlador.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<div id="sidebar" class="sidebar" style="left: 0;">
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

<div class="contenido">
    <h1 class="titulo">CLIENTES</h1>
    <img src="../ima/logo.png" class="logo-pantalla">
</div>

</body>
</html>