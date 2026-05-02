<?php
require_once("../modelo/mod_gus_modelo.php");

$model = new GustosModel($conexion);

$mensaje = "";

/* Obtener ID */
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id_cliente'])) {
    $id = $_POST['id_cliente'];
} else {
    $id = '';
}

/* Guardar */
if ($_POST && isset($_POST['guardar'])) {

    $data = [
        'id_dg'       => $_POST['id_dg'],
        'gustos'      => $_POST['gustos'],
        'disgustos'   => $_POST['disgustos'],
        'solicitudes' => $_POST['solicitudes']
    ];

    if ($model->actualizarGustos($data)) {
        $mensaje = "Registro actualizado correctamente";
    }
}

/* Datos */
$f = $model->obtenerUltimoRegistro($id);
$cliente = $model->obtenerCliente($id);

/* Vista */
require_once("../vista/mod_gus_vista.php");