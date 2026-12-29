<?php

require_once "../controladores/profesores.controlador.php";
require_once "../modelos/profesores.modelo.php";

class AjaxProfesores{

	/*=============================================
	EDITAR CATEGORÍA
	=============================================*/	

	public $idProfesor;

	public function ajaxEditarProfesor(){

		$item = "id";
		$valor = $this->idProfesor;

		$respuesta = ControladorProfesor::ctrMostrarProfesor($item, $valor);

		echo json_encode($respuesta);

	}
}

/*=============================================
EDITAR CATEGORÍA
=============================================*/	
if(isset($_POST["idProfesor"])){

	$horario = new AjaxProfesores();
	$horario -> idProfesor = $_POST["idProfesor"];
	$horario -> ajaxEditarProfesor();
}
