<?php
require_once("../controlador/b_ea_controlador.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Evaluaciones Antropométricas</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        .contenedor { width: 75%; }
        .btn-alta { background:#b9eebd; color:black; padding:6px 12px; border-radius:20px; text-decoration:none; font-size:13px; border:none; cursor:pointer; }
        .btn-alta:hover { background:#97dba0; }
    </style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/evaluaciones_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_ea_controlador.php" class="btn-opcion">Buscar</a>
        <a href="inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Evaluaciones Antropométricas</h2>

    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="🔍 Buscar por ID o nombre..." onkeyup="filtrarTabla()">
    </div>

    <table id="tablaEval">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($f = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $f['id_cliente']; ?></td>
                <td><?php echo $f['nombre']; ?></td>
                <td>
                    <div class="acciones">
                        <a href="../controlador/a_ea_controlador.php?id_cliente=<?php echo $f['id_cliente']; ?>" class="btn-alta">Alta</a>
                        <a href="../controlador/ver_ea_controlador.php?id_cliente=<?php echo $f['id_cliente']; ?>" class="btn-ver">Ver</a>
                        <a href="../controlador/mod_ea_controlador.php?id_cliente=<?php echo $f['id_cliente']; ?>" class="btn-modificar">Modificar</a>
                        <button class="btn-eliminar" onclick="confirmarEliminar('<?php echo $f['id_cliente']; ?>', '<?php echo htmlspecialchars($f['nombre']); ?>')">Eliminar</button>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron resultados con esa búsqueda.</p>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Seguro que quieres eliminar las evaluaciones de <strong id="nombreEliminar"></strong>?</p>
        <div class="modal-acciones">
            <a id="linkEliminar" href="#" class="btn-eliminar">Sí, eliminar</a>
            <button class="btn-modificar" onclick="cerrarModal()">Cancelar</button>
        </div>
    </div>
</div>

<script>
function toggleMenu() {
    var menu  = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}

function filtrarTabla() {
    var texto = document.getElementById("buscador").value.toLowerCase();
    var filas = document.querySelectorAll("#tablaEval tbody tr");
    var encontrados = 0;

    filas.forEach(function(fila) {
        var id     = fila.cells[0].textContent.toLowerCase();
        var nombre = fila.cells[1].textContent.toLowerCase();
        if (id.includes(texto) || nombre.includes(texto)) {
            fila.style.display = "";
            encontrados++;
        } else {
            fila.style.display = "none";
        }
    });

    document.getElementById("sinResultados").style.display = encontrados === 0 ? "block" : "none";
}

function confirmarEliminar(idCliente, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "../controlador/b_ea_controlador.php?eliminar=" + idCliente;
    document.getElementById("modalEliminar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>

</body>
</html>