<?php
require_once("../modelo/a_ed_modelo.php");

$id = $_GET['id'] ?? $_POST['id_cliente'] ?? '';

$cliente = null;
if ($id) {
    $cliente = obtenerCliente($conexion, $id);
}

// GUARDAR
if ($_POST && isset($_POST['guardar'])) {

    $data = [
        "id_cliente" => $_POST['id_cliente'],
        "desayuno" => $_POST['desayuno'],
        "almuerzo" => $_POST['almuerzo'],
        "colacion" => $_POST['colacion'],
        "comida" => $_POST['comida'],
        "colacion2" => $_POST['colacion2'],
        "cena" => $_POST['cena'],
        "extras" => $_POST['extras']
    ];

    if (insertarDietetica($conexion, $data)) {
        echo "<script>alert('Guardado correctamente'); window.location='../vista/a_dietetica_view.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error al guardar');</script>";
    }
}

// CARGAR VISTA
require_once("../vista/a_ed_vista.php");