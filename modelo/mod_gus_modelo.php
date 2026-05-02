<?php
require_once("db.php");

class GustosModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /* Obtener cliente */
    public function obtenerCliente($id_cliente) {
        $sql = "SELECT nombre FROM dbclientes WHERE id_cliente='$id_cliente'";
        return mysqli_fetch_assoc(mysqli_query($this->conexion, $sql));
    }

    /* Obtener último registro de gustos */
    public function obtenerUltimoRegistro($id_cliente) {
        $sql = "SELECT * 
                FROM bddis_gustos 
                WHERE id_cliente='$id_cliente' 
                ORDER BY id_dis_gustos DESC 
                LIMIT 1";

        return mysqli_fetch_assoc(mysqli_query($this->conexion, $sql));
    }

    /* Actualizar gustos */
    public function actualizarGustos($data) {

        $sql = "UPDATE bddis_gustos SET
            gustos='{$data['gustos']}',
            disgustos='{$data['disgustos']}',
            solicitudes='{$data['solicitudes']}'
            WHERE id_dis_gustos='{$data['id_dg']}'";

        return mysqli_query($this->conexion, $sql);
    }
}