<?php if (isset($error)): ?>
    <div style="background:#f4a4a4; padding:12px 20px; border-radius:10px; margin:10px 20px; color:#700;">
        ERROR: <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Alta de Evaluación</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/b_ea_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/home.php" class="btn-opcion cerrar">Inicio</a>
        <a href="../inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form method="POST" action="../controlador/a_ea_controlador.php?id_cliente=<?php echo $id_cliente; ?>" class="form-ficha">
            <h1 class="titulo-form">ALTA DE EVALUACIÓN</h1>

            <?php if ($id_historial_auto == ''): ?>
                <p style="text-align:center; color:#a33; background:#ffe5e5; padding:15px; border-radius:10px;">
                    ⚠️ Este cliente no tiene historial clínico registrado.<br>
                    Primero crea su historial clínico antes de hacer la evaluación.
                </p>
                <div class="fila-boton">
                    <a href="../controlador/b_ea_controlador.php" class="btn-actualizar">← Volver</a>
                </div>
            <?php else: ?>

            <!-- ID del historial oculto -->
            <input type="hidden" name="id_historial" value="<?php echo $id_historial_auto; ?>">

            <div class="fila-doble">
                <div class="fila">
                    <label>Cliente</label>
                    <input type="text" value="[<?php echo $id_cliente; ?>] <?php echo $nombre_cliente; ?>" disabled>
                </div>
                <div class="fila">
                    <label>Condición</label>
                    <select name="id_condicion" required>
                        <option value="">Seleccionar</option>
                        <?php while($row = mysqli_fetch_assoc($condiciones)) { ?>
                            <option value="<?php echo $row['id_condicion']; ?>">
                                <?php echo $row['descripcion']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <h3 class="seccion-titulo">Datos generales</h3>
            <div class="fila-doble">
                <div class="fila"><label>Peso (kg)</label>  <input type="number" step="0.1" name="peso"  value="0"></div>
                <div class="fila"><label>Talla (cm)</label> <input type="number" step="0.1" name="talla" value="0"></div>
            </div>

            <h3 class="seccion-titulo">Pliegues cutáneos (mm)</h3>
            <div class="fila-doble">
                <div class="fila"><label>Tríceps</label>            <input type="number" step="0.1" name="triceps"            value="0"></div>
                <div class="fila"><label>Subescapular</label>       <input type="number" step="0.1" name="subescapular"       value="0"></div>
                <div class="fila"><label>Bíceps</label>             <input type="number" step="0.1" name="biceps"             value="0"></div>
                <div class="fila"><label>Cresta ilíaca</label>      <input type="number" step="0.1" name="crestailiaca"       value="0"></div>
                <div class="fila"><label>Supraespinal</label>       <input type="number" step="0.1" name="supraespinal"       value="0"></div>
                <div class="fila"><label>Abdominal</label>          <input type="number" step="0.1" name="abdominal"          value="0"></div>
                <div class="fila"><label>Muslo anterior</label>     <input type="number" step="0.1" name="muslo_anterior"     value="0"></div>
                <div class="fila"><label>Pantorrilla medial</label> <input type="number" step="0.1" name="pantorrilla_medial" value="0"></div>
            </div>

            <h3 class="seccion-titulo">Perímetros (cm)</h3>
            <div class="fila-doble">
                <div class="fila"><label>Brazo relajado</label>     <input type="number" step="0.1" name="brazo_relajado"     value="0"></div>
                <div class="fila"><label>Brazo contraído</label>    <input type="number" step="0.1" name="brazo_contraido"    value="0"></div>
                <div class="fila"><label>Cintura</label>            <input type="number" step="0.1" name="cintura"            value="0"></div>
                <div class="fila"><label>Cadera</label>             <input type="number" step="0.1" name="cadera"             value="0"></div>
                <div class="fila"><label>Muslo medio</label>        <input type="number" step="0.1" name="muslo_medio"        value="0"></div>
                <div class="fila"><label>Pantorrilla máxima</label> <input type="number" step="0.1" name="pantorrilla_maxima" value="0"></div>
            </div>

            <h3 class="seccion-titulo">Diámetros óseos (cm)</h3>
            <div class="fila-doble">
                <div class="fila"><label>Biestiloideo radio</label>   <input type="number" step="0.1" name="biestiloideo_radio"   value="0"></div>
                <div class="fila"><label>Biepicondíleo húmero</label> <input type="number" step="0.1" name="biepicondileo_humero" value="0"></div>
                <div class="fila"><label>Biepicondíleo fémur</label>  <input type="number" step="0.1" name="biepicondileo_femur"  value="0"></div>
                <div class="fila"></div>
            </div>

            <h3 class="seccion-titulo">Otros datos</h3>
            <div class="fila-doble">
                <div class="fila"><label>Bioquímica</label>         <input type="text" name="bioquimica"         value=""></div>
                <div class="fila"><label>Evaluación clínica</label> <input type="text" name="evaluacion_clinica" value=""></div>
            </div>

            <div class="fila-boton">
                <input type="submit" name="guardar" value="Guardar">
                <a href="../controlador/b_ea_controlador.php" class="btn-actualizar" style="margin-left:10px;">← Volver</a>
            </div>

            <?php endif; ?>

        </form>

        <div class="contenedor-logo">
            <img src="../ima/logo.png" class="logo-lateral">
        </div>

    </div>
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