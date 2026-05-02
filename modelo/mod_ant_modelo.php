<?php
require_once("db.php");

/* ELIMINADO: aquí no hay delete, solo lógica de actualización y consulta */

function actualizarAntecedentes($conexion, $id, $post) {
    $mensaje = "";

    $heredofamiliares     = $post['heredofamiliares'];
    $per_patologicas      = $post['per_patologicas'];
    $no_patologicas       = $post['no_patologicas'];
    $medicamentos         = $post['medicamentos'];
    $suplementos          = $post['suplementos'];
    $otros                = isset($post['otros']) ? $post['otros'] : '';

    $fatiga                  = isset($post['fatiga']) ? 1 : 0;
    $mareos                  = isset($post['mareos']) ? 1 : 0;
    $alteraciones_digestivas = isset($post['alteraciones_digestivas']) ? 1 : 0;
    $dolor_articular         = isset($post['dolor_articular']) ? 1 : 0;
    $caida_cabello           = isset($post['caida_cabello']) ? 1 : 0;
    $ansiedad                = isset($post['ansiedad']) ? 1 : 0;
    $somnolencia             = isset($post['somnolencia']) ? 1 : 0;

    $r = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT id_malestares FROM bdantecedentes WHERE id_cliente='$id' ORDER BY id_antecedentes DESC LIMIT 1"));
    $id_malestares = $r['id_malestares'];

    mysqli_query($conexion, "UPDATE bdcatalogo_malestares SET
        fatiga=$fatiga, mareos=$mareos,
        alteraciones_digestivas=$alteraciones_digestivas,
        dolor_articular=$dolor_articular,
        caida_cabello=$caida_cabello,
        ansiedad=$ansiedad,
        somnolencia=$somnolencia,
        otros='$otros'
        WHERE id_malestares='$id_malestares'");

    if(mysqli_query($conexion, "UPDATE bdantecedentes SET
        heredofamiliares='$heredofamiliares',
        per_patologicas='$per_patologicas',
        no_patologicas='$no_patologicas',
        medicamentos='$medicamentos',
        suplementos='$suplementos'
        WHERE id_cliente='$id' AND id_malestares='$id_malestares'")) {
        $mensaje = "Antecedentes actualizados correctamente";
    }

    return $mensaje;
}

function obtenerAntecedentes($conexion, $id) {
    $sql = "SELECT a.*, m.fatiga, m.mareos, m.alteraciones_digestivas,
                   m.dolor_articular, m.caida_cabello, m.ansiedad,
                   m.somnolencia, m.otros
            FROM bdantecedentes a
            LEFT JOIN bdcatalogo_malestares m ON a.id_malestares = m.id_malestares
            WHERE a.id_cliente = '$id'
            ORDER BY a.id_antecedentes DESC LIMIT 1";

    return mysqli_fetch_assoc(mysqli_query($conexion, $sql));
}
?>