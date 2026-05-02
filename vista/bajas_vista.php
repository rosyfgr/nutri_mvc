<?php
require_once("../controlador/bajas_controlador.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gestión de Bajas</title>

    <link rel="stylesheet" href="eu.css">
</head>

<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/home_controlador.php" class="btn-opcion cerrar">Inicio</a>
        <a href="../controlador/altas_controlador.php" class="btn-opcion">Altas</a>
        <a href="../controlador/bajas_controlador.php" class="btn-opcion">Bajas</a>
        <a href="../controlador/modificaciones_controlador.php" class="btn-opcion">Modificaciones</a>
        <a href="../controlador/consultas_controladpr.php" class="btn-opcion">Consultas</a>
        <a href="../inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="main-container">
    <img src="../ima/logo.png" class="imagen_logo">
    <h2>Gestión de Bajas de Pacientes</h2>

    <?php if ($total > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila = mysqli_fetch_array($resultado)) { ?>
                <tr>
                    <td><?= $fila['id_cliente']; ?></td>
                    <td><?= $fila['nombre']; ?></td>
                    <td><?= $fila['correo']; ?></td>
                    <td>
                        <button class="btn-abrir-modal" onclick="confirmarBaja(<?= $fila['id_cliente']; ?>)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="error-box">No hay datos disponibles.</div>
    <?php endif; ?>
</div>

<div id="miModal" class="modal-overlay">
    <div class="modal-box">
        <p>¿Seguro que quieres eliminar?</p>
        <a id="linkEliminar" href="#" class="btn-confirmar">Sí, eliminar</a>
        <button class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
    </div>
</div>

<script>
function confirmarBaja(id) {
    document.getElementById('miModal').style.display = 'flex';
    document.getElementById('linkEliminar').href = "../controlador/bajas_controlador.php?id=" + id;
}

function cerrarModal() {
    document.getElementById('miModal').style.display = 'none';
}

function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");

    menu.classList.toggle("activo");

    if (menu.classList.contains("activo")) {
        boton.style.display = "none";
    } else {
        boton.style.display = "block";
    }
}
</script>

</body>
</html>