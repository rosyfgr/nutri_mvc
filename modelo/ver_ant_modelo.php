<?php
include("db.php");

function obtener_antecedentes($conexion, $id) {
    $sql = "SELECT a.heredofamiliares, a.per_patologicas, a.no_patologicas,
                   a.medicamentos, a.suplementos, a.id_malestares,
                   c.nombre
            FROM bdantecedentes a
            LEFT JOIN dbclientes c ON a.id_cliente = c.id_cliente
            WHERE a.id_cliente = '$id'
            ORDER BY a.id_antecedentes DESC LIMIT 1";

    $f = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

    $m = null;
    if ($f && !empty($f['id_malestares'])) {
        $id_mal = mysqli_real_escape_string($conexion, $f['id_malestares']);
        $m = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM bdcatalogo_malestares WHERE id_malestares = '$id_mal'"));
    }

    return [$f, $m];
}
?>