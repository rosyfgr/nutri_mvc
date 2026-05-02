<?php
require_once("db.php");

class CitaModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /* Obtener rango de semana */
    public function obtenerRangoSemana($fecha) {

        $timestamp = strtotime($fecha);
        $dia_semana = date('N', $timestamp);

        $lunes = date('Y-m-d', strtotime("-".($dia_semana - 1)." days", $timestamp));
        $viernes = date('Y-m-d', strtotime("+4 days", strtotime($lunes)));

        return [
            'lunes' => $lunes,
            'viernes' => $viernes
        ];
    }

    /* Obtener citas de la semana */
    public function obtenerCitasSemana($lunes, $viernes) {

        $sql = "SELECT c.id_cita, c.fecha, c.hora, c.motivo, c.duracion,
                       cl.nombre, cl.id_cliente,
                       p.descripcion AS plan_desc,
                       h.proximo, h.cancelada, h.completada
                FROM bdcitas c
                LEFT JOIN dbclientes cl ON c.id_cliente = cl.id_cliente
                LEFT JOIN bdplanes p ON c.id_plan = p.id_plan
                LEFT JOIN bdhistorial_citas h ON c.id_cita = h.id_cita
                WHERE c.fecha BETWEEN '$lunes' AND '$viernes'
                ORDER BY c.fecha ASC, c.hora ASC";

        return mysqli_query($this->conexion, $sql);
    }

    /* Mapear citas */
    public function mapearCitas($resultado) {

        $mapa = [];

        while ($f = mysqli_fetch_assoc($resultado)) {
            $clave = $f['fecha'] . '_' . substr($f['hora'], 0, 5);
            $mapa[$clave] = $f;
        }

        return $mapa;
    }
}