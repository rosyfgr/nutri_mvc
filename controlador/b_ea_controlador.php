<?php
require_once("../modelo/b_ea_modelo.php");

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $id_cliente = $_GET['eliminar'];

    eliminarEvaluaciones($id_cliente);

    header("Location: ../vista/b_ea_vista.php");
    exit();
}

/* LISTAR */
$resultado = obtenerClientesEA();
require_once("../vista/b_ea_vista.php");
?>