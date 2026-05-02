<?php require_once("../controlador/b_ant_controlador.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Antecedentes</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        body { background-color: #8fa88f; font-family: Arial; }

        .contenedor {
            width: 70%;
            margin: 50px auto;
            background: #b8d8a3;
            padding: 30px;
            border-radius: 25px;
            text-align: center;
        }

        h2 { margin-bottom: 20px; }

        .barra-busqueda {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
        }

        .barra-busqueda input {
            width: 60%;
            padding: 10px 20px;
            border-radius: 30px;
            border: none;
            outline: none;
            font-size: 15px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            background: #f9ffef;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        th { background: #ffdda3; color: black; padding: 12px 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        tr:last-child td { border-bottom: none; }

        .acciones { display: flex; gap: 8px; justify-content: center; }

        .btn-ver       { background: #a3d9ff; color: black; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }
        .btn-modificar { background: #ffdda3; color: black; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }
        .btn-eliminar  { background: #f4a4a4; color: black; padding: 6px 14px; border-radius: 20px; border: none; cursor: pointer; font-size: 13px; }
        .btn-agregar   { background: #b5e8a0; color: black; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }

        .btn-ver:hover        { background: #7ec9f5; }
        .btn-modificar:hover  { background: #ecd9b0; }
        .btn-eliminar:hover   { background: #e87878; }
        .btn-agregar:hover    { background: #90d475; }

        .sin-resultados { display: none; padding: 20px; color: #666; font-style: italic; }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            z-index: 9999;
            animation: aparecer 0.4s ease;
        }

        @keyframes aparecer {
            from { opacity: 0; transform: translateX(100%); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 2000; }
        .modal-box { background-color: #D6F8C1; padding: 30px 40px; border-radius: 20px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
        .modal-box p { font-size: 17px; margin-bottom: 20px; }
        .modal-acciones { display: flex; gap: 15px; justify-content: center; }
    </style>
</head>
<body>

<?php if(isset($_GET['ok'])): ?>
<div id="toast" class="toast">
    <?php
    if($_GET['ok'] == "1")             echo "✔ Antecedentes guardados correctamente";
    elseif($_GET['ok'] == "eliminado") echo "🗑 Antecedentes eliminados correctamente";
    ?>
</div>
<script>
setTimeout(() => {
    let t = document.getElementById("toast");
    if(t) t.remove();
}, 3000);
</script>
<?php endif; ?>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/evaluaciones_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_ant_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Antecedentes</h2>

    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="Buscar por nombre o ID..." onkeyup="filtrarTabla()">
    </div>

    <table id="tablaClientes">
        <tbody>
            <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $fila['id_cliente']; ?></td>
                <td><?php echo $fila['nombre']; ?></td>
                <td>
                    <div class="acciones">
                        <a href="../controlador/a_ant_controlador.php?id=<?php echo $fila['id_cliente']; ?>" class="btn-agregar">Agregar</a>
                        <a href="../controlador/ver_ant_controlador.php?id=<?php echo $fila['id_cliente']; ?>" class="btn-ver">Ver</a>
                        <a href="../controlador/mod_ant_controlador.php?id=<?php echo $fila['id_cliente']; ?>" class="btn-modificar">Modificar</a>
                        <button class="btn-eliminar" onclick="confirmarEliminar('<?php echo $fila['id_cliente']; ?>','<?php echo htmlspecialchars($fila['nombre']); ?>')">Eliminar</button>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron clientes.</p>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Eliminar los antecedentes de <strong id="nombreEliminar"></strong>?</p>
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

function confirmarEliminar(id, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "../controlador/b_ant_controlador.php?eliminar=" + id;
    document.getElementById("modalEliminar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>

</body>
</html>