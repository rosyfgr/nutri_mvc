<?php
require_once("db.php");

function buscarClientePorNombre($nombre) {
    global $conexion;
    $nombre = mysqli_real_escape_string($conexion, $nombre);
    $sql = "SELECT id_cliente FROM dbclientes WHERE LOWER(nombre)=LOWER('$nombre') LIMIT 1";
    return mysqli_query($conexion, $sql);
}

function verificarCitaExistente($fecha, $hora) {
    global $conexion;
    $sql = "SELECT id_cita FROM bdcitas WHERE fecha='$fecha' AND hora='$hora'";
    return mysqli_query($conexion, $sql);
}

function insertarCita($id_cita, $id_cliente, $id_plan, $motivo, $fecha, $hora, $duracion) {
    global $conexion;
    $sql = "INSERT INTO bdcitas (id_cita, id_cliente, id_plan, motivo, fecha, hora, duracion, id_tipo_cita)
            VALUES ('$id_cita','$id_cliente','$id_plan','$motivo','$fecha','$hora','$duracion','')";
    return mysqli_query($conexion, $sql);
}

function insertarHistorial($id_hc, $id_cita) {
    global $conexion;
    $sql = "INSERT INTO bdhistorial_citas (id_historialc, id_cita, proximo, cancelada, completada)
            VALUES ('$id_hc','$id_cita',1,0,0)";
    return mysqli_query($conexion, $sql);
}


?>