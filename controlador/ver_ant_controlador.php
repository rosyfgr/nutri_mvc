<?php
include("../modelo/ver_ant_modelo.php");

if (isset($_GET['id'])) $id = $_GET['id'];
else die("Error: No se recibió el ID del cliente.");

list($f, $m) = obtener_antecedentes($conexion, $id);

$c = ['nombre' => $f['nombre'] ?? ''];

$m_list = [];
if ($m) {
    if (!empty($m['fatiga']))                  $m_list[] = "Fatiga";
    if (!empty($m['mareos']))                  $m_list[] = "Mareos";
    if (!empty($m['alteraciones_digestivas'])) $m_list[] = "Alteraciones Digestivas";
    if (!empty($m['dolor_articular']))         $m_list[] = "Dolor Articular";
    if (!empty($m['caida_cabello']))           $m_list[] = "Caída de Cabello";
    if (!empty($m['ansiedad']))                $m_list[] = "Ansiedad";
    if (!empty($m['somnolencia']))             $m_list[] = "Somnolencia";
}
$malestares_texto = implode(", ", $m_list);

if ($m && !empty($m['otros'])) {
    $malestares_texto .= ($malestares_texto ? " | Otros: " : "Otros: ") . $m['otros'];
}

if (empty($malestares_texto)) $malestares_texto = "Ninguno seleccionado";

require_once("../vista/ver_ant_vista.php");
?>