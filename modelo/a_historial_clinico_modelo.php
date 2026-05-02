<?php
require_once("db.php");

function obtenerClientes($conexion) {
    return mysqli_query($conexion, "SELECT * FROM dbclientes");
}

function obtenerEstres($conexion) {
    return mysqli_query($conexion, "SELECT * FROM bdestres");
}

function obtenerHabitos($conexion) {
    return mysqli_query($conexion, "SELECT * FROM bdhabitos");
}

function obtenerClientePorId($conexion, $id) {
    $id = mysqli_real_escape_string($conexion, $id);
    return mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'"));
}

function insertarHistorial($conexion, $data) {
    $id_historial = "H".rand(100,999);

    $sql = "INSERT INTO bdhistorial_clinico 
    VALUES (
        '$id_historial',
        '{$data['id_cliente']}',
        '{$data['fecha']}',
        '{$data['hora_sueno']}',
        '{$data['id_estres']}',
        '{$data['actividad_fisica']}',
        '{$data['id_habitos']}',
        '{$data['alergias']}',
        '{$data['intolerancia']}',
        '{$data['cirugias_recientes']}',
        '{$data['lesiones_recientes']}',
        '{$data['ult_desparasitadas']}'
    )";

    return mysqli_query($conexion, $sql);
}