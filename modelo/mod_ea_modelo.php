<?php
require_once("db.php");

class EvaluacionModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /* Obtener nombre del cliente */
    public function obtenerCliente($id_cliente) {
        $q = mysqli_query($this->conexion, "SELECT nombre FROM dbclientes WHERE id_cliente = '$id_cliente'");
        return mysqli_fetch_assoc($q);
    }

    /* Obtener última evaluación */
    public function obtenerUltimaEvaluacion($id_cliente) {
        $sql = "SELECT e.*
                FROM bdevaluaciones e
                INNER JOIN bdhistorial_clinico h ON e.id_historial = h.id_historial
                WHERE h.id_cliente = '$id_cliente'
                ORDER BY e.id_evaluaciones DESC
                LIMIT 1";

        return mysqli_fetch_assoc(mysqli_query($this->conexion, $sql));
    }

    /* Obtener catálogo de condiciones */
    public function obtenerCondiciones() {
        return mysqli_query($this->conexion, "SELECT * FROM bdcatalogo_condicion ORDER BY id_condicion");
    }

    /* Actualizar evaluación */
    public function actualizarEvaluacion($data) {

        $sql = "UPDATE bdevaluaciones SET
            id_condicion='{$data['id_condicion']}',
            peso='{$data['peso']}', 
            talla='{$data['talla']}',
            triceps='{$data['triceps']}', 
            subescapular='{$data['subescapular']}', 
            biceps='{$data['biceps']}', 
            crestailiaca='{$data['crestailiaca']}',
            supraespinal='{$data['supraespinal']}', 
            abdominal='{$data['abdominal']}', 
            muslo_anterior='{$data['muslo_anterior']}',
            pantorrilla_medial='{$data['pantorrilla_medial']}', 
            brazo_relajado='{$data['brazo_relajado']}',
            brazo_contraido='{$data['brazo_contraido']}', 
            cintura='{$data['cintura']}', 
            cadera='{$data['cadera']}',
            muslo_medio='{$data['muslo_medio']}', 
            pantorrilla_maxima='{$data['pantorrilla_maxima']}',
            biestiloideo_radio='{$data['biestiloideo_radio']}', 
            biepicondileo_humero='{$data['biepicondileo_humero']}',
            biepicondileo_femur='{$data['biepicondileo_femur']}',
            bioquimica='{$data['bioquimica']}', 
            evaluacion_clinica='{$data['evaluacion_clinica']}'
            WHERE id_evaluaciones='{$data['id_evaluaciones']}'";

        return mysqli_query($this->conexion, $sql);
    }
}
    