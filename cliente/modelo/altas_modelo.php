<?php
require_once("db.php");

function insertarCliente($nombre, $fecha_nacimiento, $celular, $correo, $edad, $sexo, $nacionalidad, $ocupacion, $religion) {
    global $conexion;

    $sql = "INSERT INTO dbclientes 
    (nombre, fecha_nacimiento, celular, correo, edad, sexo, nacionalidad, ocupacion, religion)
    VALUES 
    ('$nombre','$fecha_nacimiento','$celular','$correo','$edad','$sexo','$nacionalidad','$ocupacion','$religion')";

    return mysqli_query($conexion, $sql);
}
?>