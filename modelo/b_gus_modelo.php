<?php
require_once("db.php");

/* Obtener clientes */
function obtenerClientesGus() {
    global $conexion;
    return mysqli_query($conexion, "SELECT id_cliente, nombre FROM dbclientes ORDER BY id_cliente ASC");
}

/* Obtener último registro */
function obtenerUltimoGusto($id_cliente) {
    global $conexion;
    $sql = "SELECT id_dis_gustos FROM bddis_gustos 
            WHERE id_cliente='$id_cliente' 
            ORDER BY id_dis_gustos DESC LIMIT 1";
    return mysqli_fetch_assoc(mysqli_query($conexion, $sql));
}

/* Eliminar registro */
function eliminarGusto($id_dis_gustos) {
    global $conexion;
    mysqli_query($conexion, "DELETE FROM bddis_gustos WHERE id_dis_gustos='$id_dis_gustos'");
}
?>