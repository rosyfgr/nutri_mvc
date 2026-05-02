<?php
include("../modelo/ver_hc_modelo.php");

$id = $_GET['id'];

$f = obtener_historial($conexion, $id);

require_once("../vista/ver_hc_vista.php");
?>