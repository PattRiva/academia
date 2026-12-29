<?php

require_once "../controladores/ventas.controlador.php";
require_once "../modelos/ventas.modelo.php";


class AjaxNotas{

	/*=============================================
	EDITAR Nota
	=============================================*/	


	public $idNota;

	public function ajaxEditarNota(){

		$item = "id";
		$valor = $this->idNota;

		$respuesta = ControladorVentas::ctrMostrarVentas($item, $valor);

		echo json_encode($respuesta);

	

	}

}


/*=============================================
EDITAR NOTA
=============================================*/	

if(isset($_POST["idNota"])){
	$Nota = new AjaxNotas();
	$Nota -> idNota = $_POST["idNota"];
	$Nota -> ajaxEditarNota();
}




