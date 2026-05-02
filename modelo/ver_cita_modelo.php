<?php
include("db.php");

function obtener_cita($conexion, $id) {

    $sql = "SELECT c.*, cl.nombre, cl.celular, p.descripcion AS plan_desc, p.precio
            FROM bdcitas c
            LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
            LEFT JOIN bdplanes p ON c.id_plan = p.id_plan
            WHERE c.id_cita = '$id'";

    return mysqli_fetch_assoc(mysqli_query($conexion, $sql));
}
?>