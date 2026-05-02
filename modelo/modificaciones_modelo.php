<?php
require_once("db.php");

function obtenerPacientes(){
    global $conexion;

    $sql = "SELECT * FROM dbclientes";
    return mysqli_query($conexion, $sql);
}