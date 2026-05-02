<?php
require_once("db.php");

function generarID($prefijo) {
    return $prefijo . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
}

function obtenerClientes($conexion) {
    return mysqli_query($conexion, "SELECT * FROM dbclientes");
}

function obtenerClientePorId($conexion, $id) {
    $id = mysqli_real_escape_string($conexion, $id);
    return mysqli_fetch_assoc(mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'"));
}

function insertarAntecedentes($conexion, $data) {
    mysqli_begin_transaction($conexion);

    $id_antecedentes = generarID("A");
    $id_malestares   = generarID("M");

    mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=0");

    mysqli_query($conexion, "INSERT INTO bdantecedentes 
        (id_antecedentes, id_cliente, heredofamiliares, per_patologicas, no_patologicas, medicamentos, suplementos, id_malestares)
        VALUES 
        ('$id_antecedentes', '{$data['id_cliente']}', '{$data['heredofamiliares']}', '{$data['per_patologicas']}', '{$data['no_patologicas']}', '{$data['medicamentos']}', '{$data['suplementos']}', '$id_malestares')");

    mysqli_query($conexion, "INSERT INTO bdcatalogo_malestares 
        (id_malestares, fatiga, mareos, alteraciones_digestivas, dolor_articular, caida_cabello, ansiedad, somnolencia, otros)
        VALUES 
        ('$id_malestares', {$data['fatiga']}, {$data['mareos']}, {$data['alteraciones_digestivas']}, {$data['dolor_articular']}, {$data['caida_cabello']}, {$data['ansiedad']}, {$data['somnolencia']}, '{$data['otros']}')");

    mysqli_query($conexion, "SET FOREIGN_KEY_CHECKS=1");

    mysqli_commit($conexion);
}