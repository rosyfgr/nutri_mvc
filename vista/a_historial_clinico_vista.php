<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Historial Clínico</title>
    <link rel="stylesheet" href="eu.css">
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>
<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/bh_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/bh_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="contenido-altas">
    <div class="contenedor-flex">

        <form method="POST" action="../controlador/a_historial_clinico_controlador.php?id=<?php echo $id_preseleccionado; ?>" class="form-ficha">
            <h1 class="titulo-form">HISTORIAL CLÍNICO</h1>

            <div class="fila">
                <label>Cliente</label>
                <?php if ($id_preseleccionado): ?>
                    <input type="text" value="[<?php echo $id_preseleccionado; ?>] <?php echo $cliente['nombre'] ?? ''; ?>" disabled>
                    <input type="hidden" name="id_cliente" value="<?php echo $id_preseleccionado; ?>">
                <?php else: ?>
                <select name="id_cliente" required>
                    <option value="">Seleccionar</option>
                    <?php while($row = mysqli_fetch_assoc($clientes)) { ?>
                        <option value="<?php echo $row['id_cliente']; ?>">
                            <?php echo $row['id_cliente']; ?>
                        </option>
                    <?php } ?>
                </select>
                <?php endif; ?>
            </div>

            <div class="fila">
                <label>Fecha</label>
                <input type="date" name="fecha">
            </div>

            <div class="fila">
                <label>Horas de sueño</label>
                <input type="number" name="hora_sueno">
            </div>

            <div class="fila">
                <label>Nivel de estrés</label>
                <select name="id_estres">
                    <option value="">Seleccionar</option>
                    <?php while($row = mysqli_fetch_assoc($estres)) { ?>
                        <option value="<?php echo $row['id_estres']; ?>">
                            <?php echo $row['descripcion']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="fila">
                <label>Actividad física</label>
                <input type="text" name="actividad_fisica">
            </div>

            <div class="fila">
                <label>Hábitos</label>
                <select name="id_habitos">
                    <option value="">Seleccionar</option>
                    <?php while($row = mysqli_fetch_assoc($habitos)) { ?>
                        <option value="<?php echo $row['id_habitos']; ?>">
                            <?php echo $row['alcohol']." / ".$row['tabaco']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="fila">
                <label>Alergias</label>
                <input type="text" name="alergias">
            </div>

            <div class="fila">
                <label>Intolerancia</label>
                <input type="text" name="intolerancia">
            </div>

            <div class="fila">
                <label>Cirugías recientes</label>
                <input type="text" name="cirugias_recientes">
            </div>

            <div class="fila">
                <label>Lesiones recientes</label>
                <input type="text" name="lesiones_recientes">
            </div>

            <div class="fila">
                <label>Última desparasitación</label>
                <input type="date" name="ult_desparasitadas">
            </div>

            <div class="fila-boton">
                <input type="submit" name="guardar" value="Guardar">
            </div>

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