<?php
require_once("../modelo/altas_modelo.php");

if ($_POST) {
    $nombre = $_POST['nombre'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $nacionalidad = $_POST['nacionalidad'];
    $ocupacion = $_POST['ocupacion'];
    $religion = $_POST['religion'];

    insertarCliente($nombre, $fecha_nacimiento, $celular, $correo, $edad, $sexo, $nacionalidad, $ocupacion, $religion);

    echo "<script>alert('Cliente registrado correctamente');</script>";
}
require_once("../vista/altas_vista.php");
?>