<?php
require_once("db.php");

/* Obtener clientes */
function obtenerClientes() {
    global $conexion;
    return mysqli_query($conexion, "SELECT id_cliente, nombre FROM dbclientes ORDER BY id_cliente ASC");
}

/* Obtener último registro dietético */
function obtenerUltimoRegistro($id_cliente) {
    global $conexion;
    $query = "SELECT id_ed FROM bdevaluacion_dietetica 
              WHERE id_cliente='$id_cliente' 
              ORDER BY id_ed DESC LIMIT 1";
    return mysqli_fetch_assoc(mysqli_query($conexion, $query));
}

/* Eliminar registro */
function eliminarRegistro($id_ed) {
    global $conexion;
    mysqli_query($conexion, "DELETE FROM bdevaluacion_dietetica WHERE id_ed='$id_ed'");
}
?>