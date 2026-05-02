<?php
include("../modelo/ver_gustos_modelo.php");

$id = $_GET['id'];

$cliente = obtener_cliente($conexion, $id);
$registros = obtener_gustos($conexion, $id);
$total = contar_gustos($registros);

require_once("../vista/ver_gustos_vista.php");
?>