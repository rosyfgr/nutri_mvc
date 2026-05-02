<?php
include("db.php");

function obtener_historial($conexion, $id) {

    $sql = "SELECT h.*, e.descripcion AS estres_desc, hb.alcohol, hb.tabaco
            FROM bdhistorial_clinico h
            LEFT JOIN bdestres e ON h.id_estres = e.id_estres
            LEFT JOIN bdhabitos hb ON h.id_habitos = hb.id_habitos
            WHERE h.id_cliente = '$id'";

    $resultado = mysqli_query($conexion, $sql);
    return mysqli_fetch_assoc($resultado);
}
?>