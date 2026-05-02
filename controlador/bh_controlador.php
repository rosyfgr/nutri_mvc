<?php
require_once("../modelo/bh_modelo.php");

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    eliminarHistorial($id);

    header("Location: ../vista/bh_vista.php");
    exit();
}

/* CONSULTA */
$resultado = obtenerClientesHC();
require_once("../vista/bh_vista.php");
?>