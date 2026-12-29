<?php

require_once "../controladores/horarios.controlador.php";
require_once "../modelos/horarios.modelo.php";

class AjaxHorarios{

	/*=============================================
	EDITAR CATEGORÍA
	=============================================*/	

	public $idHorario;

	public function ajaxEditarHorario(){

		$item = "id";
		$valor = $this->idHorario;

		$respuesta = ControladorHorario::ctrMostrarHorario($item, $valor);

		echo json_encode($respuesta);

	}
}

/*=============================================
EDITAR CATEGORÍA
=============================================*/	
if(isset($_POST["idHorario"])){

	$horario = new AjaxHorarios();
	$horario -> idHorario = $_POST["idHorario"];
	$horario -> ajaxEditarHorario();
}
