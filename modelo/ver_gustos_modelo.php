<?php
include("db.php");

function obtener_cliente($conexion, $id) {
    return mysqli_fetch_assoc(
        mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'")
    );
}

function obtener_gustos($conexion, $id) {
    return mysqli_query(
        $conexion,
        "SELECT * FROM bddis_gustos WHERE id_cliente='$id' ORDER BY id_dis_gustos DESC"
    );
}

function contar_gustos($result) {
    return mysqli_num_rows($result);
}
?>