<?php
include("../modelo/ver_ed_modelo.php");

$id = $_GET['id'];

$cliente = obtener_cliente($conexion, $id);
$registros = obtener_evaluaciones_dieteticas($conexion, $id);
$total = contar_registros($registros);

require_once("../vista/ver_ed_vista.php");
?>