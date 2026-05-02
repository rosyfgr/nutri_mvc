<?php
require_once("db.php");

class ClienteModel {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /* Obtener cliente */
    public function obtenerCliente($id) {
        $sql = "SELECT * FROM dbclientes WHERE id_cliente='$id'";
        return mysqli_fetch_assoc(mysqli_query($this->conexion, $sql));
    }

    /* Actualizar cliente */
    public function actualizarCliente($data) {

        $sql = "UPDATE dbclientes SET 
            nombre='{$data['nombre']}',
            fecha_nacimiento='{$data['fecha']}',
            celular='{$data['celular']}',
            correo='{$data['correo']}',
            edad='{$data['edad']}',
            sexo='{$data['sexo']}',
            nacionalidad='{$data['nacionalidad']}',
            ocupacion='{$data['ocupacion']}',
            religion='{$data['religion']}'
            WHERE id_cliente='{$data['id']}'";

        return mysqli_query($this->conexion, $sql);
    }
}