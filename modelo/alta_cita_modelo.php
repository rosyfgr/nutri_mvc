<?php
require_once("db.php");

function buscarClientePorNombre($conexion, $nombre) {
    $nombre = mysqli_real_escape_string($conexion, $nombre);
    $sql = "SELECT id_cliente FROM dbclientes 
            WHERE LOWER(nombre) = LOWER('$nombre') 
            LIMIT 1";
    return mysqli_query($conexion, $sql);
}

function existeCita($conexion, $fecha, $hora) {
    $sql = "SELECT id_cita FROM bdcitas 
            WHERE fecha='$fecha' AND hora='$hora'";
    return mysqli_query($conexion, $sql);
}

function obtenerPlanes($conexion) {
    return mysqli_query($conexion, "SELECT * FROM bdplanes ORDER BY precio ASC");
}

function insertarCita($conexion, $data) {
    $id_cita = "C".rand(100,999);

    $sql = "INSERT INTO bdcitas 
    (id_cita, id_cliente, id_plan, motivo, fecha, hora, duracion, id_tipo_cita)
    VALUES (
        '$id_cita',
        '{$data['id_cliente']}',
        '{$data['id_plan']}',
        '{$data['motivo']}',
        '{$data['fecha']}',
        '{$data['hora']}',
        '{$data['duracion']}',
        ''
    )";

    if (mysqli_query($conexion, $sql)) {
        $id_hc = "HC".rand(100,999);
        mysqli_query($conexion, "INSERT INTO bdhistorial_citas 
        (id_historialc, id_cita, proximo, cancelada, completada)
        VALUES ('$id_hc','$id_cita',1,0,0)");

        return true;
    }

    return false;
}