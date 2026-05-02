<?php
require_once("../modelo/altas_modelo.php");

if ($_POST) {

    if (insertarCliente($conexion, $_POST)) {
        echo "<script>alert('Cliente registrado correctamente');</script>";
    }
}require_once("../vista/altas_vista.php");
?>
