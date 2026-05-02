<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Historial de Citas</title>
    <link rel="stylesheet" href="eu.css">
    <style>
        body { background-color: #8fa88f; font-family: Arial; }
        .contenedor {
            width: 85%; margin: 50px auto; background: #b8d8a3;
            padding: 30px; border-radius: 25px; text-align: center;
        }
        h2 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; }
        th { background: #ffdda3; color: black; padding: 12px 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }

        .estado { padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; display: inline-block; }
        .estado-proximo    { background: #a3d9ff; color: #0c3a6b; }
        .estado-completada { background: #b9eebd; color: #1c4a23; }
        .estado-cancelada  { background: #f4a4a4; color: #6b1c1c; }

        .acciones a {
            padding: 5px 10px; border-radius: 15px; text-decoration: none;
            font-size: 12px; margin: 0 2px; color: black;
        }
        .btn-completar { background: #b9eebd; }
        .btn-cancelar  { background: #ffdda3; }
        .btn-completar:hover { background: #97dba0; }
        .btn-cancelar:hover  { background: #ecd9b0; }
    </style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/citas_controlador.php"   class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_citas_controlador.php" class="btn-opcion">Gestionar citas</a>
        <a href="../controlador/home_controlador.php"    class="btn-opcion cerrar">Inicio</a>
        <a href="../inicio_controlador.php"  class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor">
    <h2>📜 Historial de Citas</h2>

    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Cambiar estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($resultado) > 0): ?>
                <?php while($f = mysqli_fetch_assoc($resultado)) {
                    $estado_txt = "Próxima"; $estado_class = "estado-proximo";
                    if ($f['cancelada'])  { $estado_txt = "Cancelada";  $estado_class = "estado-cancelada"; }
                    if ($f['completada']) { $estado_txt = "Completada"; $estado_class = "estado-completada"; }
                ?>
                <tr>
                    <td><?php echo $f['nombre']; ?></td>
                    <td><?php echo $f['fecha']; ?></td>
                    <td><?php echo date("g:i A", strtotime($f['hora'])); ?></td>
                    <td><?php echo $f['motivo']; ?></td>
                    <td><span class="estado <?php echo $estado_class; ?>"><?php echo $estado_txt; ?></span></td>
                    <td class="acciones">
                        <?php if (!$f['completada']): ?>
                            <a href="../controlador/historial_citas_controlador.php?completar=<?php echo $f['id_cita']; ?>" class="btn-completar">✓ Completar</a>
                        <?php endif; ?>
                        <?php if (!$f['cancelada']): ?>
                            <a href="../controlador/historial_citas_controlador.php?cancelar=<?php echo $f['id_cita']; ?>" class="btn-cancelar">✗ Cancelar</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
            <?php else: ?>
                <tr><td colspan="6" style="padding:30px; color:#666;">No hay citas en el historial.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}
</script>

</body>
</html>