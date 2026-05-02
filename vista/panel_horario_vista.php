<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Panel de Control - Horario</title>
<link rel="stylesheet" href="eu.css">

<style>
        body { background-color: #adc4a2; font-family: Arial, sans-serif; margin: 0; }

        .contenedor-panel {
            max-width: 1300px;
            margin: 30px auto;
            padding: 25px;
        }

        .titulo-panel {
            background: white;
            padding: 20px 35px;
            border-radius: 35px;
            text-align: center;
            font-size: 22px;
            color: #2c3a2c;
            font-weight: bold;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .nav-semana {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .nav-semana a {
            background: #5d7547;
            color: white;
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }
        .nav-semana a:hover { background: #46583a; }
        .nav-semana .rango {
            background: #fde0b8;
            padding: 8px 20px;
            border-radius: 20px;
            color: #2c3a2c;
            font-weight: bold;
            font-size: 14px;
        }

        /* Layout principal: tabla + sidebar */
        .layout-panel {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 25px;
        }

        /* Tabla de horario */
        .tabla-horario {
            background: #fde0b8;
            border-radius: 25px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }
        .tabla-horario table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
        }
        .tabla-horario th {
            background: #e9f3dc;
            padding: 12px;
            border-radius: 25px;
            color: #2c3a2c;
            font-weight: bold;
            font-size: 14px;
            text-align: center;
        }
        .tabla-horario td {
            background: #e9f3dc;
            padding: 12px;
            border-radius: 25px;
            text-align: center;
            font-size: 13px;
            min-height: 30px;
            min-width: 90px;
            color: #2c3a2c;
            cursor: default;
        }
        .tabla-horario td.hora-col {
            background: #e9f3dc;
            font-weight: bold;
            color: #2c3a2c;
            cursor: default;
        }
        .tabla-horario td.reservado {
            background: #5d7547;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }
        .tabla-horario td.reservado:hover { background: #46583a; transform: scale(1.05); }
        .tabla-horario td.reservado.completada { background: #4a7a4f; }
        .tabla-horario td.reservado.cancelada  { background: #b85959; }

        .tabla-horario td.vacio { background: #f5fbe7; cursor: default; }

        /* Sidebar derecho */
        .sidebar-info {
            background: #fde0b8;
            border-radius: 25px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            text-align: center;
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        .avatar-circulo {
            width: 90px;
            height: 90px;
            background: #5d7547;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 50px;
            color: white;
        }
        .info-cita-detalle {
            text-align: left;
            color: #2c3a2c;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }
        .info-cita-detalle p {
            margin: 6px 0;
            padding-bottom: 6px;
            border-bottom: 1px dashed #c9a772;
        }
        .info-cita-detalle p:last-child { border: none; }
        .info-cita-detalle strong { color: #46583a; }

        .botones-acciones {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn-accion-panel {
            background: #d97a2c;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            border: none;
            cursor: pointer;
            display: block;
            text-align: center;
            transition: 0.2s;
        }
        .btn-accion-panel:hover { background: #b66317; }
        .btn-accion-panel.btn-mod { background: #d97a2c; }
        .btn-accion-panel.btn-cancel { background: #c84141; }
        .btn-accion-panel.btn-cancel:hover { background: #a32626; }

        .sin-cita {
            color: #5d4427;
            font-style: italic;
            padding: 15px;
            font-size: 13px;
        }

        .leyenda {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 15px;
            font-size: 12px;
            color: #2c3a2c;
        }
        .leyenda-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .leyenda-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            display: inline-block;
        }

        .btn-volver-arriba {
            display: inline-block;
            background: #ccc;
            color: #333;
            padding: 10px 25px;
            border-radius: 20px;
            text-decoration: none;
            margin-bottom: 15px;
        }

        @media (max-width: 900px) {
            .layout-panel { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<button id="btnMenu" class="btn-menu" onclick="toggleMenu()">☰</button>

<div id="sidebar" class="sidebar">
    <button class="btn-cerrar" onclick="toggleMenu()">✖</button>
    <h3>Menú</h3>
    <div class="submenu-botones">
        <a href="../controlador/citas_controlador.php">Volver</a>
        <a href="../controlador/b_citas_controlador.php">Lista</a>
        <a href="../controlador/alta_cita_controlador.php">Nueva</a>
        <a href="../controlador/home_controlador.php">Inicio</a>
        <a href="../controlador/inicio_controlador.php">Cerrar sesión</a>
    </div>
</div>

<div class="contenedor-panel">

    <a href="../controlador/citas_controlador.php" class="btn-volver-arriba">← Volver</a>

    <div style="text-align:center;">
        <div class="titulo-panel">📅 Panel de control - Horario de consultas</div>
    </div>

    <!-- Navegación entre semanas -->
    <div class="nav-semana">
        <a href="?semana=<?php echo $semana_anterior; ?>">← Semana anterior</a>
        <span class="rango">
            <?php echo date('d M', strtotime($lunes)); ?> - <?php echo date('d M Y', strtotime($viernes)); ?>
        </span>
        <a href="?semana=<?php echo $semana_siguiente; ?>">Semana siguiente →</a>
    </div>

    <div class="layout-panel">

        <!-- TABLA DE HORARIOS -->
        <div class="tabla-horario">
            <table>
                <thead>
                    <tr>
                        <th>Horario</th>
                        <?php foreach ($dias as $d) {
                            $resaltar = ($d[1] == date('Y-m-d')) ? "style='background:#5d7547;color:white;'" : "";
                            echo "<th $resaltar>{$d[0]}<br><small>".date('d/m', strtotime($d[1]))."</small></th>";
                        } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($horarios as $h) { ?>
                    <tr>
                        <td class="hora-col"><?php echo date('g:i A', strtotime($h)); ?></td>
                        <?php foreach ($dias as $d) {
                            $clave = $d[1] . '_' . $h;
                            if (isset($citas_mapa[$clave])) {
                                $cita = $citas_mapa[$clave];
                                $clase = "reservado";
                                if ($cita['completada']) $clase .= " completada";
                                if ($cita['cancelada'])  $clase .= " cancelada";
                                echo "<td class='$clase' onclick='mostrarDetalle(".json_encode($cita).")'>Reservado</td>";
                            } else {
                                echo "<td class='vacio'></td>";
                            }
                        } ?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="leyenda">
                <div class="leyenda-item"><span class="leyenda-color" style="background:#5d7547;"></span> Próxima</div>
                <div class="leyenda-item"><span class="leyenda-color" style="background:#4a7a4f;"></span> Completada</div>
                <div class="leyenda-item"><span class="leyenda-color" style="background:#b85959;"></span> Cancelada</div>
                <div class="leyenda-item"><span class="leyenda-color" style="background:#f5fbe7;border:1px solid #ccc;"></span> Disponible</div>
            </div>
        </div>

        <!-- SIDEBAR INFO -->
        <div class="sidebar-info">
            <div class="avatar-circulo">👤</div>

            <div id="detalleCita">
                <div class="sin-cita">
                    👈 Pícale a un horario reservado para ver los detalles de la cita
                </div>
            </div>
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

function mostrarDetalle(cita) {
    var estado = "Próxima";
    if (cita.completada == 1) estado = "Completada";
    if (cita.cancelada == 1)  estado = "Cancelada";

    /* formatear hora */
    var hora = cita.hora.substring(0,5);
    var partes = hora.split(':');
    var h = parseInt(partes[0]);
    var ampm = h >= 12 ? 'PM' : 'AM';
    var h12 = h > 12 ? h - 12 : (h == 0 ? 12 : h);
    var horaTxt = h12 + ':' + partes[1] + ' ' + ampm;

    var html = `
        <div class="info-cita-detalle">
            <p><strong>Paciente:</strong><br>${cita.nombre}</p>
            <p><strong>Fecha:</strong> ${cita.fecha}</p>
            <p><strong>Horario:</strong> ${horaTxt}</p>
            <p><strong>Duración:</strong> ${cita.duracion} min</p>
            <p><strong>Motivo:</strong><br>${cita.motivo}</p>
            <p><strong>Plan:</strong><br>${cita.plan_desc || '-'}</p>
            <p><strong>Estado:</strong> ${estado}</p>
        </div>
        <div class="botones-acciones">
            <a href="ver_cita.php?id=${cita.id_cita}" class="btn-accion-panel">Ver Detalle</a>
            <a href="mod_cita.php?id=${cita.id_cita}" class="btn-accion-panel btn-mod">Modificar</a>
            <a href="historial_citas.php?cancelar=${cita.id_cita}" class="btn-accion-panel btn-cancel"
               onclick="return confirm('¿Cancelar la cita de ${cita.nombre}?');">Cancelar</a>
        </div>
    `;
    document.getElementById('detalleCita').innerHTML = html;
}
</script>

</body>
</html>