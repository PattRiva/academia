<?php

class ControladorPersonas{

	

	/*=============================================
	MOSTRAR PERSONAS
	=============================================*/

	static public function ctrMostrarPersonas($item, $valor){

		$tabla = "personas";

		$respuesta = ModeloPersonas::MdlMostrarPersonas($tabla, $item, $valor);
	

		return $respuesta;
	}

	


}