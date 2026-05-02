<?php
require_once("../modelo/servicios_modelo.php");

$basicos = obtenerBasicos();
$promos  = obtenerPromos();
require_once("../vista/servicios_vista.php");
?>