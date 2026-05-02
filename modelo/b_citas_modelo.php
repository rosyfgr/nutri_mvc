<?php
require_once("db.php");

function obtenerCitas($conexion){
    $sql = "SELECT c.id_cita, c.fecha, c.hora, c.motivo, c.id_cliente, cl.nombre
            FROM bdcitas c
            LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
            ORDER BY c.fecha DESC, c.hora DESC";

    return mysqli_query($conexion, $sql);
}

function eliminarCita($conexion, $id){
    mysqli_query($conexion, "DELETE FROM bdhistorial_citas WHERE id_cita = '$id'");
    return mysqli_query($conexion, "DELETE FROM bdcitas WHERE id_cita = '$id'");
}
?>