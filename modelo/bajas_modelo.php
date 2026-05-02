<?php
require_once("db.php");

/* Obtener clientes */
function obtenerClientesBajas() {
    global $conexion;
    $sql = "SELECT * FROM dbclientes";
    return mysqli_query($conexion, $sql);
}

/* Eliminar cliente */
function eliminarCliente($id) {
    global $conexion;
    $sql = "DELETE FROM dbclientes WHERE id_cliente = '$id'";
    mysqli_query($conexion, $sql);
}
?>