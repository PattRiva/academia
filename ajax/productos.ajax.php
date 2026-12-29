<?php

require_once "../controladores/cursos.controlador.php";
require_once "../modelos/cursos.modelo.php";

require_once "../controladores/materias.controlador.php";
require_once "../modelos/materias.modelo.php";

class AjaxProductos{

  /*=============================================
  GENERAR CÓDIGO A PARTIR DE ID CATEGORIA
  =============================================*/
  public $idCategoria;

  public function ajaxCrearCodigoProducto(){

  	$item = "id_categoria";
  	$valor = $this->idCategoria;
    $orden = "id";

  	$respuesta = ControladorProductos::ctrMostrarProductos($item, $valor, $orden);

  	echo json_encode($respuesta);

  }


  /*=============================================
  EDITAR PRODUCTO
  =============================================*/ 

  public $idProducto;
  public $traerProductos;
  public $filtroProducto;
  public $nombreProducto;

  public function ajaxEditarProducto(){

    if($this->traerProductos == "ok"){
      if($this->filtroProducto == "todo"){
        $item = null;
        $valor = null;
      }else{
        $item = "materia";
        $valor = $this->filtroProducto;
      }

      $item1=null;
      $valor1="";
      $orden = "orden";

      $respuesta = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);

      echo json_encode($respuesta);


    }else if($this->nombreProducto != ""){

      $item = "materia";
      $item1 = "1";
      $valor = $this->nombreProducto;
      $valor1 = "";
      $orden = "id";

      $respuesta = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);

      echo json_encode($respuesta);

    }else{

      $item = "id";
      $item1 = "";
      $valor = $this->idProducto;
      $valor1 = "";
      $orden = "orden";

      $respuesta = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);

      echo json_encode($respuesta);
      

    }

  }

}


/*=============================================
GENERAR CÓDIGO A PARTIR DE ID CATEGORIA
=============================================*/	

if(isset($_POST["idCategoria"])){

	$codigoProducto = new AjaxProductos();
	$codigoProducto -> idCategoria = $_POST["idCategoria"];
	$codigoProducto -> ajaxCrearCodigoProducto();

}
/*=============================================
EDITAR PRODUCTO
=============================================*/ 

if(isset($_POST["idProducto"])){

  $editarProducto = new AjaxProductos();
  $editarProducto -> idProducto = $_POST["idProducto"];
  $editarProducto -> ajaxEditarProducto();

}

/*=============================================
TRAER PRODUCTO
=============================================*/ 

if(isset($_POST["traerProductos"])){

  $traerProductos = new AjaxProductos();
  $traerProductos -> traerProductos = $_POST["traerProductos"];
   $traerProductos -> filtroProducto = $_POST["filtroProducto"];
  $traerProductos -> ajaxEditarProducto();

}

/*=============================================
TRAER PRODUCTO
=============================================*/ 

if(isset($_POST["nombreProducto"])){

  $traerProductos = new AjaxProductos();
  $traerProductos -> nombreProducto = $_POST["nombreProducto"];
  $traerProductos -> ajaxEditarProducto();

}






