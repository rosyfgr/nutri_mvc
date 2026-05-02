<?php
require_once("../modelo/a_gus_modelo.php");

$id = $_GET['id'] ?? $_POST['id_cliente'] ?? '';

$cliente = null;
if ($id) {
    $cliente = obtenerCliente($conexion, $id);
}

// GUARDAR
if ($_POST && isset($_POST['guardar'])) {

    $data = [
        "id_cliente" => $_POST['id_cliente'],
        "gustos" => $_POST['gustos'],
        "disgustos" => $_POST['disgustos'],
        "solicitudes" => $_POST['solicitudes']
    ];

    if (insertarGustos($conexion, $data)) {
        echo "<script>alert('Guardado correctamente'); window.location='../b_gus.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error al guardar');</script>";
    }
}

// CARGAR VISTA
require_once("../vista/a_gus_vista.php");