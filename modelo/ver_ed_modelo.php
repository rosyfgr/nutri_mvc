<?php
include("db.php");

function obtener_cliente($conexion, $id) {
    return mysqli_fetch_assoc(
        mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente='$id'")
    );
}

function obtener_evaluaciones_dieteticas($conexion, $id) {
    return mysqli_query(
        $conexion,
        "SELECT * FROM bdevaluacion_dietetica WHERE id_cliente='$id' ORDER BY id_ed DESC"
    );
}

function contar_registros($result) {
    return mysqli_num_rows($result);
}
?>