<?php
require_once("db.php");
function obtenerBasicos() {
    global $conexion;
    $res = mysqli_query($conexion, "SELECT * FROM bdplanes");
    return $res;
}

function obtenerPromos() {
    global $conexion;
    $res = mysqli_query($conexion, "SELECT * FROM bdplanes");
    return $res;
}
?>