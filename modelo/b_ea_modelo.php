<?php
require_once("db.php");

/* Obtener clientes */
function obtenerClientesEA() {
    global $conexion;
    $sql = "SELECT id_cliente, nombre FROM dbclientes ORDER BY id_cliente ASC";
    return mysqli_query($conexion, $sql);
}

/* Eliminar evaluaciones de un cliente */
function eliminarEvaluaciones($id_cliente) {
    global $conexion;
    $sql = "DELETE e FROM bdevaluaciones e
            INNER JOIN bdhistorial_clinico h ON e.id_historial = h.id_historial
            WHERE h.id_cliente = '$id_cliente'";
    mysqli_query($conexion, $sql);
}
?>