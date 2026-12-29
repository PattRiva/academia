<?php

require_once "../controladores/ciclos.controlador.php";
require_once "../modelos/ciclos.modelo.php";

class AjaxCiclos{

	/*=============================================
	EDITAR CICLO
	=============================================*/	

	public $idCiclo;

	public function ajaxEditarCiclo(){

		$item = "id";
		$valor = $this->idCiclo;

		$respuesta = ControladorCiclos::ctrMostrarCiclos($item, $valor);

		echo json_encode($respuesta);

	}

	/*=============================================
	ACTIVAR CICLO
	=============================================*/	

	public $activarCiclo;
	public $activarId;


	public function ajaxActivarCiclo(){

		$tabla = "ciclos";

		$item1 = "estado";
		$valor1 = $this->activarCiclo;

		$item2 = "id";
		$valor2 = $this->activarId;

		$respuesta = ModeloCiclos::mdlActualizarCiclo($tabla, $item1, $valor1, $item2, $valor2);

	}

/*=============================================
	ACTIVAR Inscripcion
	=============================================*/	

	public $activarInsc;
	public $activarId1;


	public function ajaxActivarInsc(){

		$tabla = "ciclos";

		$item1 = "inscripcion";
		$valor1 = $this->activarInsc;

		$item2 = "id";
		$valor2 = $this->activarId1;

		$respuesta = ModeloCiclos::mdlActualizarCiclo($tabla, $item1, $valor1, $item2, $valor2);

	}


	/*=============================================
	VALIDAR NO REPETIR CICLO
	=============================================*/	

	public $validarCiclo;

	public function ajaxValidarCiclo(){

		$item = "ciclo";
		$valor = $this->validarCiclo;

		$respuesta = ControladorCiclos::ctrMostrarCiclos($item, $valor);

		echo json_encode($respuesta);

	}
}

/*=============================================
EDITAR CICLO
=============================================*/
if(isset($_POST["idCiclo"])){

	$editar = new AjaxCiclos();
	$editar -> idCiclo = $_POST["idCiclo"];
	$editar -> ajaxEditarCiclo();

}

/*=============================================
ACTIVAR CICLO
=============================================*/	

if(isset($_POST["activarCiclo"])){

	$activarCiclo = new AjaxCiclos();
	$activarCiclo -> activarCiclo = $_POST["activarCiclo"];
	$activarCiclo -> activarId = $_POST["activarId"];
	$activarCiclo -> ajaxActivarCiclo();

}


/*=============================================
ACTIVAR Inscripcion
=============================================*/	

if(isset($_POST["activarInsc"])){

	$activarInsc = new AjaxCiclos();
	$activarInsc -> activarInsc = $_POST["activarInsc"];
	$activarInsc -> activarId1 = $_POST["activarId1"];
	$activarInsc -> ajaxActivarInsc();

}

/*=============================================
VALIDAR NO REPETIR CICLO
=============================================*/

if(isset( $_POST["validarCiclo"])){

	$valCiclo = new AjaxCiclos();
	$valCiclo -> validarCiclo = $_POST["validarCiclo"];
	$valCiclo -> ajaxValidarCiclo();

}