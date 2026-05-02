<?php
require_once("db.php");

function completarCita($id) {
    global $conexion;
    mysqli_query($conexion, "UPDATE bdhistorial_citas SET completada=1, proximo=0, cancelada=0 WHERE id_cita='$id'");
}

function cancelarCita($id) {
    global $conexion;
    mysqli_query($conexion, "UPDATE bdhistorial_citas SET cancelada=1, proximo=0, completada=0 WHERE id_cita='$id'");
}

function obtenerHistorialCitas() {
    global $conexion;
    $sql = "SELECT c.id_cita, c.fecha, c.hora, c.motivo, cl.nombre,
                   h.proximo, h.cancelada, h.completada
            FROM bdcitas c
            LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
            LEFT JOIN bdhistorial_citas h ON c.id_cita = h.id_cita
            ORDER BY c.fecha DESC, c.hora DESC";
    return mysqli_query($conexion, $sql);
}
?>