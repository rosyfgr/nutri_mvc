<?php
include("db.php");

function obtener_nombre_cliente($conexion, $id_cliente) {
    $nombre_cliente = '';

    if ($id_cliente != '') {
        $q = mysqli_query($conexion, "SELECT nombre FROM dbclientes WHERE id_cliente = '$id_cliente'");
        $c = mysqli_fetch_assoc($q);
        if ($c) $nombre_cliente = $c['nombre'];
    }

    return $nombre_cliente;
}

function obtener_evaluacion($conexion, $id_cliente) {

    $sql = "SELECT e.*, c.descripcion AS condicion_desc
            FROM bdevaluaciones e
            INNER JOIN bdhistorial_clinico h ON e.id_historial = h.id_historial
            LEFT JOIN bdcatalogo_condicion c ON e.id_condicion = c.id_condicion
            WHERE h.id_cliente = '$id_cliente'
            ORDER BY e.id_evaluaciones DESC
            LIMIT 1";

    $resultado = mysqli_query($conexion, $sql);
    return mysqli_fetch_assoc($resultado);
}
?>