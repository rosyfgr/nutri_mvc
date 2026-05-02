<?php
require_once("../modelo/b_gus_modelo.php");

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $ultimo = obtenerUltimoGusto($id);

    if ($ultimo) {
        eliminarGusto($ultimo['id_dis_gustos']);
    }

    header("Location: ../vista/b_gus_vista.php");
    exit();
}

/* LISTAR */
$clientes = obtenerClientesGus();
require_once("../vista/b_gus_vista.php");
?>