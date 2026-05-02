<?php
require_once("../modelo/mod_hc_modelo.php");

$model = new HistorialModel($conexion);

$mensaje = "";

/* Obtener ID */
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    $id = '';
}

/* Guardar */
if ($_POST && isset($_POST['guardar'])) {

    $data = [
        'id'                     => $id,
        'fecha'                  => $_POST['fecha'],
        'hora_sueno'             => $_POST['hora_sueno'],
        'id_estres'              => $_POST['id_estres'],
        'actividad_fisica'       => $_POST['actividad_fisica'],
        'id_habitos'             => $_POST['id_habitos'],
        'alergias'               => $_POST['alergias'],
        'intolerancia'           => $_POST['intolerancia'],
        'cirugias_recientes'     => $_POST['cirugias_recientes'],
        'lesiones_recientes'     => $_POST['lesiones_recientes'],
        'ult_desparasitadas'     => $_POST['ult_desparasitadas']
    ];

    if ($model->actualizarHistorial($data)) {
        $mensaje = "Historial actualizado correctamente";
    }
}

/* Datos */
$f       = $model->obtenerHistorial($id);
$estres  = $model->obtenerEstres();
$habitos = $model->obtenerHabitos();

/* Vista */
require_once("../vista/mod_hc_vista.php");