<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate");

// 1. ACTIVAR REPORTES DE ERROR
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../modelo/validar_modelo.php');

// INICIALIZAR INTENTOS Y BLOQUEO
if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}

if (!isset($_SESSION['bloqueo'])) {
    $_SESSION['bloqueo'] = 0;
}

// VERIFICAR SI ESTÁ BLOQUEADO
if (time() < $_SESSION['bloqueo']) {
    $tiempo = $_SESSION['bloqueo'] - time();
    echo "<h1>Sistema bloqueado</h1><br>";
    echo "<p>Intenta nuevamente en $tiempo segundos</p><br>";
    echo "<a href='inicio_controlador.php'>Volver</a>";
    exit();
}

// REVISAR SI LLEGAN LOS DATOS
if (!isset($_POST['usuario']) || !isset($_POST['password'])) {
    die("Error: No se están recibiendo los datos del formulario. Revisa que en index.php los input tengan name='usuario' y name='password'.");
}

$usuario_ingresado = $_POST['usuario'];
$password_ingresado = $_POST['password'];

$resultado = verificar_usuario($conexion, $usuario_ingresado, $password_ingresado);

$filas = mysqli_num_rows($resultado);

if($filas){
    $_SESSION['intentos'] = 0;
    header("location:home_controlador.php");
    exit();
} else {

    $_SESSION['intentos']++;

    if ($_SESSION['intentos'] < 3) {

        echo "<script>
                alert('Usuario o contraseña incorrectos. Intento ".$_SESSION['intentos']." de 3');
                window.location='inicio_controlador.php';
              </script>";

    } else {

        $_SESSION['bloqueo'] = time() + 30;
        $_SESSION['intentos'] = 0;

        echo "<script>
                alert('Sistema bloqueado por 30 segundos');
                window.location='inicio.php';
              </script>";
    }
}

mysqli_free_result($resultado);
mysqli_close($conexion);
require_once("../vista/validar_vista.php");
?>