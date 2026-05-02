<?php
require_once("db.php");

class HistorialModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /* Obtener historial por cliente */
    public function obtenerHistorial($id_cliente) {
        $sql = "SELECT * FROM bdhistorial_clinico WHERE id_cliente='$id_cliente'";
        return mysqli_fetch_assoc(mysqli_query($this->conexion, $sql));
    }

    /* Obtener catálogo estrés */
    public function obtenerEstres() {
        return mysqli_query($this->conexion, "SELECT * FROM bdestres");
    }

    /* Obtener catálogo hábitos */
    public function obtenerHabitos() {
        return mysqli_query($this->conexion, "SELECT * FROM bdhabitos");
    }

    /* Actualizar historial */
    public function actualizarHistorial($data) {

        $sql = "UPDATE bdhistorial_clinico SET
            fecha='{$data['fecha']}', 
            hora_sueno='{$data['hora_sueno']}', 
            id_estres='{$data['id_estres']}',
            actividad_fisica='{$data['actividad_fisica']}', 
            id_habitos='{$data['id_habitos']}',
            alergias='{$data['alergias']}', 
            intolerancia='{$data['intolerancia']}',
            cirugias_recientes='{$data['cirugias_recientes']}', 
            lesiones_recientes='{$data['lesiones_recientes']}',
            ult_desparasitadas='{$data['ult_desparasitadas']}'
            WHERE id_cliente='{$data['id']}'";

        return mysqli_query($this->conexion, $sql);
    }
}