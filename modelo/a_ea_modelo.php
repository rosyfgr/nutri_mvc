<?php
require_once("db.php");

function obtenerCliente($conexion, $id_cliente) {
    $id_cliente = mysqli_real_escape_string($conexion, $id_cliente);
    $q = mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente = '$id_cliente'");
    return mysqli_fetch_assoc($q);
}

function obtenerHistorial($conexion, $id_cliente) {
    $id_cliente = mysqli_real_escape_string($conexion, $id_cliente);
    $q = mysqli_query($conexion, "SELECT id_historial FROM bdhistorial_clinico 
        WHERE id_cliente = '$id_cliente' 
        ORDER BY id_historial DESC LIMIT 1");
    return mysqli_fetch_assoc($q);
}

function obtenerCondiciones($conexion) {
    return mysqli_query($conexion, "SELECT * FROM bdcatalogo_condicion ORDER BY id_condicion");
}

function insertarEvaluacion($conexion, $data) {

    $id_evaluaciones = "E".rand(100,999);

    $sql = "INSERT INTO bdevaluaciones (
        id_evaluaciones, id_condicion, peso, talla, triceps, subescapular, biceps, crestailiaca,
        supraespinal, abdominal, muslo_anterior, pantorrilla_medial, brazo_relajado, brazo_contraido,
        cintura, cadera, muslo_medio, pantorrilla_maxima, biestiloideo_radio, biepicondileo_humero,
        biepicondileo_femur, bioquimica, evaluacion_clinica, id_historial
    ) VALUES (
        '$id_evaluaciones', '{$data['id_condicion']}', '{$data['peso']}', '{$data['talla']}', '{$data['triceps']}', '{$data['subescapular']}', '{$data['biceps']}', '{$data['crestailiaca']}',
        '{$data['supraespinal']}', '{$data['abdominal']}', '{$data['muslo_anterior']}', '{$data['pantorrilla_medial']}', '{$data['brazo_relajado']}', '{$data['brazo_contraido']}',
        '{$data['cintura']}', '{$data['cadera']}', '{$data['muslo_medio']}', '{$data['pantorrilla_maxima']}', '{$data['biestiloideo_radio']}', '{$data['biepicondileo_humero']}',
        '{$data['biepicondileo_femur']}', '{$data['bioquimica']}', '{$data['evaluacion_clinica']}', '{$data['id_historial']}'
    )";

    return mysqli_query($conexion, $sql);
}