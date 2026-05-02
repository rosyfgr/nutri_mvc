<?php
require_once("../modelo/b_dietetica_modelo.php");

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $ultimo = obtenerUltimoRegistro($id);

    if ($ultimo) {
        eliminarRegistro($ultimo['id_ed']);
    }

    header("Location: ../vista/b_dietetica_vista.php");
    exit();
}

/* LISTAR CLIENTES */
$clientes = obtenerClientes();
require_once("../vista/b_dietetica_vista.php");
?>