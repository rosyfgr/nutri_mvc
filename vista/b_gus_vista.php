<?php
require_once("../controlador/b_gus_controlador.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gustos y Disgustos - Clientes</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/evaluaciones_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_gus_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Gustos y Disgustos - Clientes</h2>

    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="🔍 Buscar por nombre o ID..." onkeyup="filtrarTabla()">
    </div>

    <table id="tablaClientes">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($c = mysqli_fetch_assoc($clientes)): ?>
            <tr>
                <td><?php echo $c['id_cliente']; ?></td>
                <td><?php echo $c['nombre']; ?></td>
                <td>
                    <div class="acciones">
                        <a href="../controlador/a_gus_controlador.php?id=<?php echo $c['id_cliente']; ?>" class="btn-agregar">Agregar</a>
                        <a href="../controlador/ver_gustos_controlador.php?id=<?php echo $c['id_cliente']; ?>" class="btn-ver">Ver</a>
                        <a href="../controlador/mod_gus_controlador.php?id=<?php echo $c['id_cliente']; ?>" class="btn-modificar">Modificar</a>
                        <button class="btn-eliminar" onclick="confirmarEliminar(<?php echo $c['id_cliente']; ?>, '<?php echo htmlspecialchars($c['nombre']); ?>')">Eliminar</button>
                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron clientes.</p>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Eliminar el último registro de gustos de <strong id="nombreEliminar"></strong>?</p>
        <div class="modal-acciones">
            <a id="linkEliminar" href="#" class="btn-eliminar">Sí, eliminar</a>
            <button class="btn-modificar" onclick="cerrarModal()">Cancelar</button>
        </div>
    </div>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar"), boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}

function filtrarTabla() {
    var texto = document.getElementById("buscador").value.toLowerCase();
    var filas = document.querySelectorAll("#tablaClientes tbody tr");
    var n = 0;

    filas.forEach(f => {
        var ok = f.cells[0].textContent.toLowerCase().includes(texto) || 
                 f.cells[1].textContent.toLowerCase().includes(texto);
        f.style.display = ok ? "" : "none";
        if (ok) n++;
    });

    document.getElementById("sinResultados").style.display = n === 0 ? "block" : "none";
}

function confirmarEliminar(id, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "../controlador/b_gus_controlador.php?eliminar=" + id;
    document.getElementById("modalEliminar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>

</body>
</html>