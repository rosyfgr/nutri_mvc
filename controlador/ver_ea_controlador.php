<?php
include("../modelo/ver_ea_modelo.php");

$id_cliente = isset($_GET['id_cliente']) ? $_GET['id_cliente'] : '';

$nombre_cliente = obtener_nombre_cliente($conexion, $id_cliente);
$f = obtener_evaluacion($conexion, $id_cliente);

require_once("../vista/ver_ea_vista.php");
?>