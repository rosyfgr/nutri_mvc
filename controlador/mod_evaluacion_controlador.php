<?php
require_once("../modelo/mod_evaluacion_modelo.php");

$mensaje = "";

/* Obtener ID */
if (isset($_GET['id_historial']))      $id_historial = $_GET['id_historial'];
elseif (isset($_POST['id_historial'])) $id_historial = $_POST['id_historial'];
else                                   $id_historial = '';

/* GUARDAR */
if (isset($_POST['guardar'])) {

    if (actualizarEvaluacion($_POST)) {
        $mensaje = "Evaluación actualizada correctamente";
    } else {
        $mensaje = "Error al actualizar";
    }
}

/* Obtener datos */
$f = obtenerEvaluacion($id_historial);
$condiciones = obtenerCondiciones();

/* Mandar a vista */
require_once("../vista/mod_evaluacion_vista.php");