<?php
require_once("db.php");

function insertarCliente($conexion, $data){
    $nombre = $data['nombre'];
    $fecha_nacimiento = $data['fecha_nacimiento'];
    $celular = $data['celular'];
    $correo = $data['correo'];
    $edad = $data['edad'];
    $sexo = $data['sexo'];
    $nacionalidad = $data['nacionalidad'];
    $ocupacion = $data['ocupacion'];
    $religion = $data['religion'];

    $sql = "INSERT INTO dbclientes 
    (nombre, fecha_nacimiento, celular, correo, edad, sexo, nacionalidad, ocupacion, religion)
    VALUES 
    ('$nombre','$fecha_nacimiento','$celular','$correo','$edad','$sexo','$nacionalidad','$ocupacion','$religion')";

    return mysqli_query($conexion, $sql);
}
?>