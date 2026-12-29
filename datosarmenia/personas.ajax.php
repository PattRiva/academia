<?php

require_once "controlador/personas.controlador.php";
require_once "modelo/personas.modelo.php";

// Ejemplo básico: Conexión y consulta
$id = $_GET['id'];

// --- AQUÍ VA TU CONEXIÓN A LA BD ---
$item = "RollId";
$valor = $id;

$respuesta = ControladorPersonas::ctrMostrarPersonas($item, $valor);

echo json_encode($respuesta);
?>
