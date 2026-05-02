<?php
require_once("db.php");

/* Obtener clientes */
function obtenerClientesHC() {
    global $conexion;
    $sql = "SELECT * FROM dbclientes ORDER BY id_cliente ASC";
    return mysqli_query($conexion, $sql);
}

/* Eliminar historial clínico */
function eliminarHistorial($id_cliente) {
    global $conexion;
    $sql = "DELETE FROM bdhistorial_clinico WHERE id_cliente = '$id_cliente'";
    mysqli_query($conexion, $sql);
}
?>