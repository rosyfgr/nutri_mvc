<?php
include("../modelo/ver_cita_modelo.php");

$id = isset($_GET['id']) ? $_GET['id'] : '';

$f = obtener_cita($conexion, $id);

require_once("../vista/ver_cita_vista.php");
?>