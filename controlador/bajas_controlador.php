<?php
require_once("../modelo/bajas_modelo.php");

/* ELIMINAR */
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    eliminarCliente($id);

    header("Location: ../vista/bajas_vista.php");
    exit();
}

/* CONSULTA */
$resultado = obtenerClientesBajas();
$total = mysqli_num_rows($resultado);
require_once("../vista/bajas_vista.php");
?>