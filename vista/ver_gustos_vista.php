<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ver Gustos y Disgustos</title>
    <link rel="stylesheet" href="eu.css">

    <style>
        .pagina { justify-content: flex-start; }
    </style>
</head>
<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/b_gus_controlador.php" class="btn-opcion cerrar">Volver</a>
        <a href="../controlador/b_gus_controlador.php" class="btn-opcion">Buscar</a>
        <a href="../controlador/inicio_controlador.php" class="btn-opcion cerrar">Cerrar sesión</a>
    </div>
</div>

<div class="pagina">

    <div class="encabezado">
        <h1>GUSTOS Y DISGUSTOS</h1>
        <p>Preferencias alimentarias del paciente</p>
    </div>

    <div class="cliente-badge">
        👤 <?php echo $cliente['nombre']; ?> |
        ID: <?php echo $id; ?> |
        <?php echo $total; ?> registro(s)
    </div>

    <?php if ($total === 0): ?>

        <p class="sin-datos">No hay registros para este cliente.</p>

    <?php else: ?>

        <?php $num = $total; while($f = mysqli_fetch_assoc($registros)): ?>

        <div class="bloque">
            <div class="bloque-titulo">
                Registro #<?php echo $num--; ?> | ID: <?php echo $f['id_dis_gustos']; ?>
            </div>

            <div class="tarjetas">

                <div class="tarjeta">
                    <h2>Gustos alimentarios</h2>
                    <p><?php echo htmlspecialchars($f['gustos']); ?></p>
                </div>

                <div class="tarjeta">
                    <h2>Disgustos</h2>
                    <p><?php echo htmlspecialchars($f['disgustos']); ?></p>
                </div>

                <div class="tarjeta">
                    <h2>Solicitudes</h2>
                    <p><?php echo htmlspecialchars($f['solicitudes']); ?></p>
                </div>

            </div>
        </div>

        <?php endwhile; ?>

    <?php endif; ?>

    <div class="pie">
        <a href="../controlador/b_gus_controlador.php" class="btn-volver">← Volver</a>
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