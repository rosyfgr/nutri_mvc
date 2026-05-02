<?php
require_once("db.php");

function obtenerCliente($conexion, $id) {
    $id = mysqli_real_escape_string($conexion, $id);
    $q = mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'");
    return mysqli_fetch_assoc($q);
}

function insertarGustos($conexion, $data) {
    $id_dg = 'DG' . rand(1000, 9999);

    $sql = "INSERT INTO bddis_gustos 
    VALUES (
        '$id_dg',
        '{$data['id_cliente']}',
        '{$data['gustos']}',
        '{$data['disgustos']}',
        '{$data['solicitudes']}'
    )";

    return mysqli_query($conexion, $sql);
}