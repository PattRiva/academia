<?php

require_once "../controladores/personas.controlador.php";
require_once "../modelos/personas.modelo.php";

class AjaxUsuarios{

  /*=============================================
  EDITAR USUARIO
  =============================================*/ 

  public $idUsuario;

  public function ajaxEditarUsuario(){

    $item = "RollId";
    $valor = $this->idUsuario;

    $respuesta = ControladorPersonas::ctrMostrarPersonas($item, $valor);

    echo json_encode($respuesta);


  }

}

/*=============================================
EDITAR USUARIO
=============================================*/
if(isset($_POST["idUsuario"])){

  $editar = new AjaxUsuarios();
  $editar -> idUsuario = $_POST["idUsuario"];
  $editar -> ajaxEditarUsuario();

}

