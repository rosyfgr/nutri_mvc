<?php
require_once("db.php");

function actualizarEvaluacion($data){
    global $conexion;

    $sql = "UPDATE bdevaluaciones SET
        id_condicion='{$data['id_condicion']}',
        peso='{$data['peso']}', talla='{$data['talla']}',
        triceps='{$data['triceps']}', subescapular='{$data['subescapular']}', biceps='{$data['biceps']}', crestailiaca='{$data['crestailiaca']}',
        supraespinal='{$data['supraespinal']}', abdominal='{$data['abdominal']}', muslo_anterior='{$data['muslo_anterior']}',
        pantorrilla_medial='{$data['pantorrilla_medial']}', brazo_relajado='{$data['brazo_relajado']}',
        brazo_contraido='{$data['brazo_contraido']}', cintura='{$data['cintura']}', cadera='{$data['cadera']}',
        muslo_medio='{$data['muslo_medio']}', pantorrilla_maxima='{$data['pantorrilla_maxima']}',
        biestiloideo_radio='{$data['biestiloideo_radio']}', biepicondileo_humero='{$data['biepicondileo_humero']}',
        biepicondileo_femur='{$data['biepicondileo_femur']}',
        bioquimica='{$data['bioquimica']}', evaluacion_clinica='{$data['evaluacion_clinica']}'
        WHERE id_evaluaciones='{$data['id_evaluaciones']}'";

    return mysqli_query($conexion, $sql);
}

function obtenerEvaluacion($id_historial){
    global $conexion;

    $sql = "SELECT * FROM bdevaluaciones 
            WHERE id_historial = '$id_historial' 
            ORDER BY id_evaluaciones DESC LIMIT 1";

    return mysqli_fetch_assoc(mysqli_query($conexion, $sql));
}

function obtenerCondiciones(){
    global $conexion;
    return mysqli_query($conexion, "SELECT * FROM bdcatalogo_condicion ORDER BY id_condicion");
}