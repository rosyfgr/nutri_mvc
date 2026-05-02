<?php require_once("../controlador/b_citas_controlador.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gestión de Citas</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        body { background-color: #8fa88f; font-family: Arial; }
        .contenedor {
            width: 80%; margin: 50px auto; background: #b8d8a3;
            padding: 30px; border-radius: 25px; text-align: center;
        }
        h2 { margin-bottom: 20px; }

        .barra-busqueda { margin-bottom: 20px; display: flex; justify-content: center; }
        .barra-busqueda input {
            width: 60%; padding: 10px 20px; border-radius: 30px; border: none;
            outline: none; font-size: 15px; box-shadow: 0 3px 8px rgba(0,0,0,0.15); background: #f9ffef;
        }

        table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; }
        th { background: #ffdda3; color: black; padding: 12px 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        tr:last-child td { border-bottom: none; }

        .acciones { display: flex; gap: 6px; justify-content: center; flex-wrap: wrap; }
        .btn-ver, .btn-modificar, .btn-eliminar {
            color: black; padding: 6px 12px; border-radius: 20px;
            text-decoration: none; font-size: 13px; border: none; cursor: pointer;
        }
        .btn-ver { background: #a3d9ff; }
        .btn-modificar { background: #ffdda3; }
        .btn-eliminar { background: #f4a4a4; }
        .btn-ver:hover { background: #7ec9f5; }
        .btn-modificar:hover { background: #ecd9b0; }
        .btn-eliminar:hover { background: #e87878; }

        .sin-resultados { display: none; padding: 20px; color: #666; font-style: italic; }

        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 2000;
        }
        .modal-box {
            background-color: #D6F8C1; padding: 30px 40px; border-radius: 20px;
            text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .modal-box p { font-size: 17px; margin-bottom: 20px; }
        .modal-acciones { display: flex; gap: 15px; justify-content: center; }

        .btn-nueva {
            display: inline-block; background: #5d7547; color: white;
            padding: 10px 25px; border-radius: 25px; text-decoration: none;
            margin-bottom: 20px; font-weight: bold;
        }
        .btn-nueva:hover { background: #46583a; }
    </style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/citas_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/alta_cita_controlador.php" class="btn-opcion">Nueva cita</a>
        <a href="../controlador/home_controlador.php" class="btn-opcion cerrar">Inicio</a>
        <a href="../inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>Gestión de Citas</h2>

    <a href="../controlador/alta_cita_controlador.php" class="btn-nueva">+ Nueva cita</a>

    <div class="barra-busqueda">
        <input type="text" id="buscador" placeholder="🔍  Buscar por cliente, fecha o motivo..." onkeyup="filtrarTabla()">
    </div>

    <table id="tablaCitas">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Motivo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($resultado) > 0): ?>
                <?php while($f = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $f['nombre']; ?></td>
                    <td><?php echo $f['fecha']; ?></td>
                    <td><?php echo date("g:i A", strtotime($f['hora'])); ?></td>
                    <td><?php echo $f['motivo']; ?></td>
                    <td>
                        <div class="acciones">
                            <a href="../controlador/ver_cita_controlador.php?id=<?php echo $f['id_cita']; ?>" class="btn-ver">Ver</a>
                            <a href=../controlador/mod_cita_controlador.php?id=<?php echo $f['id_cita']; ?>" class="btn-modificar">Modificar</a>
                            <button class="btn-eliminar" onclick="confirmarEliminar('<?php echo $f['id_cita']; ?>', '<?php echo htmlspecialchars($f['nombre']); ?>')">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            <?php else: ?>
                <tr><td colspan="5" style="padding:30px; color:#666;">No hay citas registradas todavía.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="sin-resultados" id="sinResultados">No se encontraron resultados.</p>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-box">
        <p>¿Seguro que quieres eliminar la cita de <strong id="nombreEliminar"></strong>?</p>
        <div class="modal-acciones">
            <a id="linkEliminar" href="#" class="btn-eliminar" style="padding:10px 25px;">Sí, eliminar</a>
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
    var filas = document.querySelectorAll("#tablaCitas tbody tr");
    var encontrados = 0;

    filas.forEach(function(fila) {
        var contenido = fila.textContent.toLowerCase();
        if (contenido.includes(texto)) {
            fila.style.display = "";
            encontrados++;
        } else {
            fila.style.display = "none";
        }
    });

    document.getElementById("sinResultados").style.display = encontrados === 0 ? "block" : "none";
}

function confirmarEliminar(id, nombre) {
    document.getElementById("nombreEliminar").textContent = nombre;
    document.getElementById("linkEliminar").href = "../controlador/b_citas_controlador.php?eliminar=" + id;
    document.getElementById("modalEliminar").style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modalEliminar").style.display = "none";
}
</script>

</body>
</html>