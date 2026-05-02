<?php
require_once("../modelo/b_ant_modelo.php");

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    eliminarAntecedentes($conexion, $id);

    header("Location: ../vista/b_ant_vista.php?ok=eliminado");
    exit();
}

/* LISTADO */
$resultado = obtenerClientes($conexion);
require_once("../vista/b_ant_vista.php");
?>