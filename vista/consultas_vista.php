<?php
require_once("../controlador/consultas_controlador.php");
?>

<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title>Citas</title>
    <style>
        .tarjetas-citas {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 600px;
            margin: 30px auto;
        }
        .tarjetas-citas .card {
            width: auto;
            height: 130px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/home_controlador.php"           class="btn-opcion cerrar">Inicio</a>
        <a href="../controlador/alta_cita_controlador.php"      class="btn-opcion">Registrar cita</a>
        <a href="../controlador/b_citas_controlador.php"        class="btn-opcion">Gestionar citas</a>
        <a href="../controlador/panel_horario_controlador.php"  class="btn-opcion">Panel de horario</a>
        <a href="../controlador/historial_citas_controlador.php" class="btn-opcion">Historial</a>
        <a href="../inicio_controlador.php"         class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="main-container">
    <img src="../ima/logo.png" class="logo-pantalla">
    <h1>Gestión de Citas</h1>

    <div class="tarjetas-citas">
        <div class="card" onclick="irAlta()">
            📅 Registrar cita
        </div>
        <div class="card" onclick="irPanel()">
            🗓️ Panel de horario
        </div>
        <div class="card" onclick="irBuscar()">
            🔍 Ver / Modificar citas
        </div>
        <div class="card" onclick="irHistorial()">
            📜 Historial
        </div>
    </div>
    <br><br>
    <a href="../controlador/home_controlador.php"           class="btn-opcion1">Volver</a>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
function irAlta()      { window.location.href = "../controlador/alta_cita_controlador.php"; }
function irPanel()     { window.location.href = "../controlador/panel_horario_controlador.php"; }
function irBuscar()    { window.location.href = "../controlador/b_citas_controlador.php"; }
function irHistorial() { window.location.href = "../controlador/historial_citas_controlador.php"; }
</script>
</body>
</html>
