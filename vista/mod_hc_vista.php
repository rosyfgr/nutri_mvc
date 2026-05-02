<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Modificar Historial Clínico</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<?php if ($mensaje): ?>
<div id="toast" class="toast"><?php echo $mensaje; ?></div>
<?php endif; ?>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/home_controlador.php" class="btn-opcion cerrar">Inicio</a>
        <a href="../controlador/historial_clinico_controlador.php" class="btn-opcion">Historial Clínico</a>
        <a href="../controlador/evaluacion_controlador.php" class="btn-opcion">Evaluaciones</a>
        <a href="../controlador/evaluacion_dietetica_controlador.php" class="btn-opcion">Evaluación Dietética</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
<form class="form-ficha" method="POST">

    <h1 class="titulo-form">MODIFICAR HISTORIAL CLÍNICO</h1>

    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="hidden" name="guardar" value="1">

    <div class="fila">
        <label>ID Cliente</label>
        <input type="text" value="<?php echo $id; ?>" disabled>
    </div>

    <div class="fila">
        <label>Fecha</label>
        <input type="date" name="fecha" value="<?php echo $f['fecha'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Horas de sueño</label>
        <input type="number" name="hora_sueno" value="<?php echo $f['hora_sueno'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Nivel de estrés</label>
        <select name="id_estres">
            <?php while($row = mysqli_fetch_assoc($estres)): ?>
            <option value="<?php echo $row['id_estres']; ?>"
                <?php if(isset($f['id_estres']) && $row['id_estres'] == $f['id_estres']) echo 'selected'; ?>>
                <?php echo $row['descripcion']; ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="fila">
        <label>Actividad física</label>
        <input type="text" name="actividad_fisica" value="<?php echo $f['actividad_fisica'] ?? ''; ?>">
    </div>

    <div class="fila">
        <label>Hábitos</label>
        <select name="id_habitos">
            <?php while($row = mysqli_fetch_assoc($habitos)): ?>
            <option value="<?php echo $row['id_habitos']; ?>"
                <?php if(isset($f['id_habitos']) && $row['id_habitos'] == $f['id_habitos']) echo 'selected'; ?>>
                <?php echo $row['alcohol'].' / '.$row['tabaco']; ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="fila"><label>Alergias</label> <input type="text" name="alergias" value="<?php echo $f['alergias'] ?? ''; ?>"></div>
    <div class="fila"><label>Intolerancia</label> <input type="text" name="intolerancia" value="<?php echo $f['intolerancia'] ?? ''; ?>"></div>
    <div class="fila"><label>Cirugías recientes</label> <input type="text" name="cirugias_recientes" value="<?php echo $f['cirugias_recientes'] ?? ''; ?>"></div>
    <div class="fila"><label>Lesiones recientes</label> <input type="text" name="lesiones_recientes" value="<?php echo $f['lesiones_recientes'] ?? ''; ?>"></div>

    <div class="fila">
        <label>Última desparasitación</label>
        <input type="date" name="ult_desparasitadas" value="<?php echo $f['ult_desparasitadas'] ?? ''; ?>">
    </div>

    <div class="fila-boton">
        <input type="submit" value="Actualizar">
        <a href="../controlador/bh_controlador.php" class="btn-actualizar" style="margin-left:10px;">← Volver</a>
    </div>

</form>
</div>

<script>
function toggleMenu() {
    var menu = document.getElementById("sidebar");
    var boton = document.getElementById("btnMenu");
    menu.classList.toggle("activo");
    boton.style.display = menu.classList.contains("activo") ? "none" : "block";
}

setTimeout(() => {
    let toast = document.getElementById("toast");
    if (toast) {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 500);
    }
}, 4000);
</script>

</body>
</html>