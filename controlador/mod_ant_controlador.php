<?php
require_once("../modelo/mod_ant_modelo.php");

$mensaje = "";

$id = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = $_POST['id'];
}

if ($_POST && isset($_POST['guardar'])) {
    $mensaje = actualizarAntecedentes($conexion, $id, $_POST);
}

$f = obtenerAntecedentes($conexion, $id);

require_once("../vista/mod_ant_vista.php");
?>