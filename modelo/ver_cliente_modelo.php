<?php
include("db.php");

function obtener_cliente($conexion, $id) {
    $sql = "SELECT * FROM dbclientes WHERE id_cliente = '$id'";
    $resultado = mysqli_query($conexion, $sql);
    return mysqli_fetch_assoc($resultado);
}
?>