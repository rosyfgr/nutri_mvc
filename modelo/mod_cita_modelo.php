<?php
require_once("db.php");

function actualizarCita($conexion, $id, $post) {

    $id_cliente = $post['id_cliente'];
    $id_plan    = $post['id_plan'];
    $motivo     = $post['motivo'];
    $fecha      = $post['fecha'];
    $hora       = $post['hora'];
    $duracion   = $post['duracion'];

    $sql = "UPDATE bdcitas SET
        id_cliente='$id_cliente',
        id_plan='$id_plan',
        motivo='$motivo',
        fecha='$fecha',
        hora='$hora',
        duracion='$duracion'
        WHERE id_cita='$id'";

    return mysqli_query($conexion, $sql);
}

function obtenerCita($conexion, $id) {
    return mysqli_fetch_assoc(
        mysqli_query($conexion, "SELECT * FROM bdcitas WHERE id_cita = '$id'")
    );
}

function obtenerClientes($conexion) {
    return mysqli_query($conexion, "SELECT id_cliente, nombre FROM dbclientes ORDER BY nombre");
}

function obtenerPlanes($conexion) {
    return mysqli_query($conexion, "SELECT * FROM bdplanes ORDER BY precio ASC");
}
?>