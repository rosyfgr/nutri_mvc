<?php
require_once("db.php");

function obtenerCliente($conexion, $id) {
    $id = mysqli_real_escape_string($conexion, $id);
    $q = mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'");
    return mysqli_fetch_assoc($q);
}

function insertarDietetica($conexion, $data) {
    $id_ed = 'ED' . rand(1000, 9999);

    $sql = "INSERT INTO bdevaluacion_dietetica 
    VALUES (
        '$id_ed',
        '{$data['id_cliente']}',
        '{$data['desayuno']}',
        '{$data['almuerzo']}',
        '{$data['colacion']}',
        '{$data['comida']}',
        '{$data['colacion2']}',
        '{$data['cena']}',
        '{$data['extras']}'
    )";

    return mysqli_query($conexion, $sql);
}