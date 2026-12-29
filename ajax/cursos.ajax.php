<?php

require_once "../controladores/cursos.controlador.php";
require_once "../modelos/cursos.modelo.php";



class AjaxCursos{

	/*=============================================
	EDITAR USUARIO
	=============================================*/	


	public $idCurso;

	public function ajaxEditarCurso(){

		$item = "id";
		$item1 = null;
		$orden = "orden";
		$valor = $this->idCurso;
		$valor1 = null; 

		$respuesta = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);

		echo json_encode($respuesta);

	

	}

	/*=============================================
	ACTIVAR USUARIO
	=============================================*/	


	public $activarCurso;
	public $activarId;


	public function ajaxActivarCurso(){

		$tabla = "cursos";

		$item1 = "estado";
		$valor1 = $this->activarCurso;

		$item2 = "id";
		$valor2 = $this->activarId;

		$respuesta = ModeloCursos::mdlActualizarCurso($tabla, $item1, $valor1, $item2, $valor2);



	}


}


/*=============================================
EDITAR CATEGORÍA
=============================================*/	
if(isset($_POST["idCurso"])){

	$Curso = new AjaxCursos();
	$Curso -> idCurso = $_POST["idCurso"];
	$Curso -> ajaxEditarCurso();
}

/*=============================================
ACTIVAR USUARIO
=============================================*/	

if(isset($_POST["activarCurso"])){

	$activarCurso = new AjaxCursos();
	$activarCurso -> activarCurso = $_POST["activarCurso"];
	$activarCurso -> activarId = $_POST["activarId"];
	$activarCurso -> ajaxActivarCurso();

}





