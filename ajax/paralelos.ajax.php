<?php

require_once "../controladores/paralelos.controlador.php";
require_once "../modelos/paralelos.modelo.php";

class AjaxParalelos{

	/*=============================================
	EDITAR CATEGORÍA
	=============================================*/	

	public $idParalelo;

	public function ajaxEditarParalelo(){

		$item = "id";
		$valor = $this->idParalelo;

		$respuesta = ControladorParalelo::ctrMostrarParalelo($item, $valor);

		echo json_encode($respuesta);

	}
}

/*=============================================
EDITAR CATEGORÍA
=============================================*/	
if(isset($_POST["idParalelo"])){

	$paralelo = new AjaxParalelos();
	$paralelo -> idParalelo = $_POST["idParalelo"];
	$paralelo -> ajaxEditarParalelo();
}
