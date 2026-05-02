<?php
include("../modelo/ver_cliente_modelo.php");

if (!isset($_GET['id'])) {
    die("Error: falta el ID del cliente");
}

$id = $_GET['id'];

$fila = obtener_cliente($conexion, $id);

require_once("../vista/ver_cliente_vista.php");
?>