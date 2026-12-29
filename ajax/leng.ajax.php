<?php

require_once "../controladores/usuarios.controlador.php";
require_once "../modelos/usuarios.modelo.php";

class AjaxLang{

	/*=============================================
	EDITAR CICLO
	=============================================*/	

	public $idCond;
	public $idUser;

	public function ajaxEditarLang(){

		$tabla = "usuarios";

		$item1 = "lenguaje";
		$valor1 = $this->idCond;

		$item2 = "usuario";
		$valor2 = $this->idUser;

		$respuesta = ModeloUsuarios::mdlActualizarUsuario($tabla, $item1, $valor1, $item2, $valor2);

		session_start();
		$_SESSION['lang'] = $valor1;

	}

	
}

/*=============================================
EDITAR Lenguaje
=============================================*/
if(isset($_POST["condicion"])){

	$editar = new AjaxLang();
	$editar -> idCond = $_POST["condicion"];
	$editar -> idUser = $_POST["user"];
	$editar -> ajaxEditarLang();

}
