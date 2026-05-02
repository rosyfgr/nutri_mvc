<?php
require_once("db.php");

function obtenerClientes($conexion){
    return mysqli_query($conexion, "SELECT * FROM dbclientes ORDER BY id_cliente ASC");
}

function obtenerMalestaresPorCliente($conexion, $id_cliente){
    $r = mysqli_fetch_assoc(mysqli_query($conexion, 
        "SELECT id_malestares FROM bdantecedentes WHERE id_cliente='$id_cliente'"
    ));
    return $r['id_malestares'] ?? '';
}

function eliminarAntecedentes($conexion, $id_cliente){
    $id_malestares = obtenerMalestaresPorCliente($conexion, $id_cliente);

    if ($id_malestares) {
        mysqli_query($conexion, "DELETE FROM bdcatalogo_malestares WHERE id_malestares='$id_malestares'");
    }

    return mysqli_query($conexion, "DELETE FROM bdantecedentes WHERE id_cliente='$id_cliente'");
}
?>