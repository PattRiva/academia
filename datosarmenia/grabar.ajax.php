<?php

require_once "controlador/personas.controlador.php";
require_once "modelo/personas.modelo.php";


// --- AQUÍ VA TU CONEXIÓN A LA BD ---
$tabla = "personas";
$datos = array(	"id" => $_GET['id'],
				"nombre" => $_GET['nom'],
				"apellido" => $_GET['app'],
				"ced" => $_GET['ced'],
				"fn" => $_GET['fn'],
				"phone" => $_GET['phone'],
				"email" => $_GET['email'],
				"dir" => $_GET['dir'],
				"ecivil" => $_GET['ecivil'],
				"aut" => 'Si',
				"iglesia" => $_GET['iglesia'],
				"disc" => $_GET['disc'],
				"bautizo" => $_GET['bautizo']);

$respuesta=ModeloPersonas::mdlEditarPersonas($tabla, $datos);

echo ($respuesta);
?>
