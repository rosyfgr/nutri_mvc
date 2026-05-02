<?php
require_once("../modelo/panel_horario_modelo.php");

$model = new CitaModel($conexion);

/* Semana actual */
$hoy = $_GET['semana'] ?? date('Y-m-d');

$rango = $model->obtenerRangoSemana($hoy);

$lunes = $rango['lunes'];
$viernes = $rango['viernes'];

/* navegación */
$semana_anterior = date('Y-m-d', strtotime("-7 days", strtotime($lunes)));
$semana_siguiente = date('Y-m-d', strtotime("+7 days", strtotime($lunes)));

/* datos */
$resultado = $model->obtenerCitasSemana($lunes, $viernes);
$citas_mapa = $model->mapearCitas($resultado);

/* días */
$dias = [
    ['Lunes',     $lunes],
    ['Martes',    date('Y-m-d', strtotime("+1 day", strtotime($lunes)))],
    ['Miércoles', date('Y-m-d', strtotime("+2 day", strtotime($lunes)))],
    ['Jueves',    date('Y-m-d', strtotime("+3 day", strtotime($lunes)))],
    ['Viernes',   date('Y-m-d', strtotime("+4 day", strtotime($lunes)))],
];

$horarios = [
    '08:00','09:00','10:00','11:00','12:00',
    '13:00','14:00','15:00','16:00','17:00','18:00'
];

/* Vista */
require_once("../vista/panel_horario_vista.php");