<?php
require_once("../modelo/mod_cita_modelo.php");

$mensaje = "";

if (isset($_GET['id']))      $id = $_GET['id'];
elseif (isset($_POST['id'])) $id = $_POST['id'];
else $id = '';

$horarios = ['10:00','11:00','12:00','13:00','15:00','16:00','17:00','18:00'];

if (isset($_POST['guardar'])) {
    if (actualizarCita($conexion, $id, $_POST)) {
        $mensaje = "Cita actualizada correctamente";
    } else {
        $mensaje = "Error: ".mysqli_error($conexion);
    }
}

$f = obtenerCita($conexion, $id);
$clientes = obtenerClientes($conexion);
$planes   = obtenerPlanes($conexion);

require_once("../vista/mod_cita_vista.php");
?>