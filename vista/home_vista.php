<!DOCTYPE html>
<html>
<head>
    <link href="eu.css" rel="stylesheet" type="text/css">
    <meta charset="utf-8">
    <title> Bienvenidosss </title>
</head>
<body>

<div class="main-container">
    <img src="../ima/logo.png" class="imagen_logo"/><br>
    <h1>¡Bienvenido al Sistema!</h1>
    <p>Has iniciado sesión correctamente.</p>

    <div class="tarjetas">
        <div class="card" onclick="irClientes()">
            👤 Clientes
        </div>
        <div class="card" onclick="irCitas()">
            Citas y Horarios
        </div>
        <div class="card" onclick="irEvaluaciones()">
            Evaluaciones
        </div>
    </div>

    <br><br>
    <a href="../controlador/inicio_controlador.php" class="btn-opcion1">Cerrar sesión</a>
</div>

<script>
function irClientes() {
    window.location.href = "../controlador/clientes_controlador.php";
}
function irCitas() {
    window.location.href = "../controlador/citas_controlador.php";
}
function irEvaluaciones() {
    window.location.href = "../controlador/evaluaciones_controlador.php";
}
</script>

</body>
</html>