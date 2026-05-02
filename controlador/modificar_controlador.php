<?php
require_once("../modelo/modificar_modelo.php");

$model = new ClienteModel($conexion);

$mensaje = "";

/* Obtener ID */
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    $id = '';
}

/* Actualizar */
if ($_POST) {

    $data = [
        'id'            => $id,
        'nombre'        => $_POST['nombre'],
        'fecha'         => $_POST['fecha'],
        'celular'       => $_POST['celular'],
        'correo'        => $_POST['correo'],
        'edad'          => $_POST['edad'],
        'sexo'          => $_POST['sexo'],
        'nacionalidad'  => $_POST['nacionalidad'],
        'ocupacion'     => $_POST['ocupacion'],
        'religion'      => $_POST['religion']
    ];

    if ($model->actualizarCliente($data)) {
        $mensaje = "Datos actualizados correctamente";
    }
}

/* Obtener datos */
$fila = $model->obtenerCliente($id);

/* Vista */
require_once("../vista/modificar_vista.php");