<?php
require_once("../modelo/modificaciones_modelo.php");

$resultado = obtenerPacientes();

/* mandar a vista */
require_once("../vista/modificaciones_vista.php");