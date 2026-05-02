<?php
include('db.php'); 

function verificar_usuario($conexion, $usuario_ingresado, $password_ingresado) {
    $consulta = "SELECT * FROM dbusuarios WHERE usuario='$usuario_ingresado' AND contrasena='$password_ingresado'";
    $resultado = mysqli_query($conexion, $consulta);

    if (!$resultado) {
        die("Error en la consulta SQL: " . mysqli_error($conexion));
    }

    return $resultado;
}
?>