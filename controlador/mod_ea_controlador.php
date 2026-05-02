<?php
require_once("../modelo/mod_ea_modelo.php");

$model = new EvaluacionModel($conexion);

$mensaje = "";

/* Tomar el id_cliente */
if (isset($_GET['id_cliente'])) {
    $id_cliente = $_GET['id_cliente'];
} elseif (isset($_POST['id_cliente'])) {
    $id_cliente = $_POST['id_cliente'];
} else {
    $id_cliente = '';
}

/* Nombre del cliente */
$nombre_cliente = '';
if ($id_cliente != '') {
    $c = $model->obtenerCliente($id_cliente);
    if ($c) {
        $nombre_cliente = $c['nombre'];
    }
}

/* GUARDAR CAMBIOS */
if (isset($_POST['guardar'])) {

    $data = [
        'id_evaluaciones'      => $_POST['id_evaluaciones'],
        'id_condicion'         => $_POST['id_condicion'],
        'peso'                 => $_POST['peso'],
        'talla'                => $_POST['talla'],
        'triceps'              => $_POST['triceps'],
        'subescapular'         => $_POST['subescapular'],
        'biceps'               => $_POST['biceps'],
        'crestailiaca'         => $_POST['crestailiaca'],
        'supraespinal'         => $_POST['supraespinal'],
        'abdominal'            => $_POST['abdominal'],
        'muslo_anterior'       => $_POST['muslo_anterior'],
        'pantorrilla_medial'   => $_POST['pantorrilla_medial'],
        'brazo_relajado'       => $_POST['brazo_relajado'],
        'brazo_contraido'      => $_POST['brazo_contraido'],
        'cintura'              => $_POST['cintura'],
        'cadera'               => $_POST['cadera'],
        'muslo_medio'          => $_POST['muslo_medio'],
        'pantorrilla_maxima'   => $_POST['pantorrilla_maxima'],
        'biestiloideo_radio'   => $_POST['biestiloideo_radio'],
        'biepicondileo_humero' => $_POST['biepicondileo_humero'],
        'biepicondileo_femur'  => $_POST['biepicondileo_femur'],
        'bioquimica'           => $_POST['bioquimica'],
        'evaluacion_clinica'   => $_POST['evaluacion_clinica']
    ];

    if ($model->actualizarEvaluacion($data)) {
        $mensaje = "Evaluación actualizada correctamente";
    } else {
        $mensaje = "Error: " . mysqli_error($conexion);
    }
}

/* Cargar datos */
$f = $model->obtenerUltimaEvaluacion($id_cliente);
$condiciones = $model->obtenerCondiciones();

/* Llamar vista */
require_once("../vista/mod_ea_vista.php");