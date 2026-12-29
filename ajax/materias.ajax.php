<?php

require_once "../controladores/materias.controlador.php";
require_once "../modelos/materias.modelo.php";

class AjaxMateria{

  /*=============================================
  GENERAR CÓDIGO A PARTIR DE ID CATEGORIA
  =============================================*/
  public $idCategoria;

  public function ajaxCrearCodigoMateria(){

  	$item = "id_categoria";
  	$valor = $this->idCategoria;
    $orden = "id";

  	$respuesta = ControladorMateria::ctrMostrarMateria($item, $valor, $orden);

  	echo json_encode($respuesta);

  }


  /*=============================================
  EDITAR MATERIA
  =============================================*/ 

  public $idMateria;
  public $traerMateria;
  public $nombreMateria;

  public function ajaxEditarMateria(){

    if($this->traerMateria == "ok"){

      $item = null;
      $valor = null;
      $orden = "id";

      $respuesta = ControladorMateria::ctrMostrarMateria($item, $valor,
        $orden);

      echo json_encode($respuesta);


    }else if($this->nombreMateria != ""){

      $item = "descripcion";
      $valor = $this->nombreMateria;
      $orden = "id";

      $respuesta = ControladorMateria::ctrMostrarMateria($item, $valor,
        $orden);

      echo json_encode($respuesta);

    }else{

      $item = "id";
      $valor = $this->idMateria;
      $orden = "Orden";

      $respuesta = ControladorMateria::ctrMostrarMateria($item, $valor, $orden);

      echo json_encode($respuesta);

    }

  }

}



/*=============================================
EDITAR MATERIA
=============================================*/ 

if(isset($_POST["idMateria"])){

  $editarMateria = new AjaxMateria();
  $editarMateria -> idMateria = $_POST["idMateria"];
  $editarMateria -> ajaxEditarMateria();

}

/*=============================================
TRAER MATERIA
=============================================*/ 

if(isset($_POST["traerMateria"])){

  $traerMateria = new AjaxMateria();
  $traerMateria -> traerMateria = $_POST["traerMateria"];
  $traerMateria -> ajaxEditarMateria();

}

/*=============================================
TRAER MATERIA
=============================================*/ 

if(isset($_POST["nombreMateria"])){

  $traerMateria = new AjaxMateria();
  $traerMateria -> nombreMateria = $_POST["nombreMateria"];
  $traerMateria -> ajaxEditarMateria();

}






