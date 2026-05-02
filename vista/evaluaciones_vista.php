<?php
require_once("../controlador/evaluaciones_controlador.php");
?>
<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title>Evaluaciones</title>
</head>
<body>

<div class="main-container">
    <img src="../ima/logo.png" class="imagen_logo"/><br>
    <h1>¿Qué deseas ver?</h1>

    <div class="tarjetas">
        <div class="card" onclick="irHistorialCli()">
            Historiales Clínicos
        </div>
        <div class="card" onclick="irAntro()">
            Evaluaciones Antropométricas
        </div>
        <div class="card" onclick="irDie()">
            Evaluaciones Dietéticas
        </div>
        <div class="card" onclick="irAnte()">
            Antecedentes
        </div>
        <div class="card" onclick="irGus()">
            Gustos y disgustos
        </div>
    </div>

    <br><br>
    <a href="../controlador/home_controlador.php" class="btn-opcion1">Volver</a>
</div>

<script>
function irHistorialCli() {
    window.location.href = "../controlador/historial_clinico_controlador.php";
}
function irAnte() {
    window.location.href = "../controlador/antecedentes_controlador.php";
}
function irDie() {
    window.location.href = "../controlador/evaluacion_dietetica_controlador.php";
}
function irAntro() {
    window.location.href = "../controlador/evalua_antropometricas_controlador.php";
}
function irGus() {
    window.location.href = "../controlador/disGustos_controlador.php";
}
</script>

</body>
</html>