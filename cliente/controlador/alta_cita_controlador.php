<?php
require_once("../modelo/alta_cita_modelo.php");

$mensaje_error = "";
$mensaje_ok    = "";

/* GUARDAR */
if (isset($_POST['guardar'])) {

    $nombre_ingresado = trim($_POST['nombre_cliente']);
    $id_plan          = $_POST['id_plan'];
    $motivo           = $_POST['motivo'];
    $fecha            = $_POST['fecha'];
    $hora             = $_POST['hora'];
    $duracion         = $_POST['duracion'];

    /* Validar que el cliente esté en la BD */
    $busca = mysqli_query($conexion, "SELECT id_cliente FROM dbclientes WHERE LOWER(nombre) = LOWER('$nombre_ingresado') LIMIT 1");

    if (mysqli_num_rows($busca) == 0) {
        $mensaje_error = "El cliente \"$nombre_ingresado\" no está registrado. Primero debe darse de alta en la sección de Clientes.";
    } else {
        $cliente = mysqli_fetch_assoc($busca);
        $id_cliente = $cliente['id_cliente'];

        /* Validar que no haya otra cita a la misma hora */
        $check = mysqli_query($conexion, "SELECT id_cita FROM bdcitas WHERE fecha='$fecha' AND hora='$hora'");
        if (mysqli_num_rows($check) > 0) {
            $mensaje_error = "Ya hay una cita registrada en esa fecha y hora. Elige otro horario.";
        } else {
            $id_cita = "C".rand(100,999);
            /* id_tipo_cita lo dejamos vacío porque ya no se usa */
            $sql = "INSERT INTO bdcitas (id_cita, id_cliente, id_plan, motivo, fecha, hora, duracion, id_tipo_cita)
                    VALUES ('$id_cita','$id_cliente','$id_plan','$motivo','$fecha','$hora','$duracion','')";

            if (mysqli_query($conexion, $sql)) {
                $id_hc = "HC".rand(100,999);
                mysqli_query($conexion, "INSERT INTO bdhistorial_citas (id_historialc, id_cita, proximo, cancelada, completada) VALUES ('$id_hc','$id_cita',1,0,0)");
                echo "<script>alert('Cita registrada correctamente'); window.location='b_citas.php';</script>";
            } else {
                $mensaje_error = "Error al guardar: ".mysqli_error($conexion);
            }
        }
    }
}

/* Catálogo de planes */
$planes = mysqli_query($conexion, "SELECT * FROM bdplanes ORDER BY precio ASC");

$horarios = ['10:00','11:00','12:00','13:00','15:00','16:00','17:00','18:00'];

require_once("../vista/alta_cita_vista.php");
?>