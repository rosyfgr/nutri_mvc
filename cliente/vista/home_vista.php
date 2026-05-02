<?php require_once("../../controlador/home_controlador.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title>Bienvenidos</title>
    <style>
        .tarjetas-home {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            max-width: 600px;
            margin: 30px auto;
        }
        .tarjetas-home .card {
            width: auto;
            height: 130px;
        }
    </style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="/nutri_m/cliente/controlador/home_controlador.php" class="btn-opcion cerrar">Inicio</a>
<a href="/nutri_m/cliente/controlador/altas_controlador.php" class="btn-opcion">Regístrate</a>
<a href="/nutri_m/cliente/controlador/alta_cita_controlador.php" class="btn-opcion">Solicita tu cita</a>
<a href="/nutri_m/cliente/controlador/servicios_controlador.php" class="btn-opcion">Servicios</a>
<a href="/nutri_m/cliente/controlador/ubicacion_controlador.php" class="btn-opcion">Ubicación</a>
    </div>
</div>

<div class="main-container">
    <img src="../../ima/logo.png" class="imagen_logo"/><br>
    <h1>¡Bienvenido al Sistema!</h1>

    <div class="tarjetas-home">
        <div class="card" onclick="irPerfil()">
            👤 Tu perfil
        </div>
        <div class="card" onclick="irCitas()">
            📅 Solicita tu cita
        </div>
        <div class="card" onclick="irServicios()">
            🌟 Servicios
        </div>
        <div class="card" onclick="irUbicacion()">
            📍 Ubicación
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
function irPerfil()    { window.location.href = "perfil_controlador.php"; }
function irCitas()     { window.location.href = "alta_cita_controlador.php"; }
function irServicios() { window.location.href = "servicios_controlador.php"; }
function irUbicacion() { window.location.href = "ubicacion_controlador.php"; }
</script>
</body>
</html>