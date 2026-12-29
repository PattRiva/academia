<?php

require_once "../controladores/cursos.controlador.php";
require_once "../modelos/cursos.modelo.php";


class TablaCursosVentas{

 	/*=============================================
 	 MOSTRAR LA TABLA DE PRODUCTOS
  	=============================================*/ 

	public function mostrarTablaCursosVentas(){

		$perfil = $_GET["perfil"];
		$materia = $_GET["materia"];
		$horario = $_GET["horario"];

		if (trim($perfil) == "admin" ){
			$item = null;
			$item1 = null;
		}else{
			$item = "materia";
			$item1 = "horario";
		}
		
		
    	$valor = $materia;
    	// $valor1 = $horario;
    	$valor1 = null;
    	$orden = "orden";

  		$productos = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);
 		
  		if(count($productos) == 0){

  			echo '{"data": []}';

		  	return;
  		}	
		
  		$datosJson = '{
		  "data": [';

		  for($i = 0; $i < count($productos); $i++){


		  	/*=============================================
 	 		TRAEMOS LAS ACCIONES
  			=============================================*/ 

		  	$botones =  "<div class='btn-group'><button class='btn btn-primary agregarProducto recuperarBoton' idProducto='".$productos[$i]["id"]."'>Agregar</button></div>"; 

		  	$datosJson .='[
			      "'.($i+1).'",
			      "'.$productos[$i]["materia"].'",
			      "'.$productos[$i]["horario"]." ".$productos[$i]["paralelo"].'",

			      "'.$botones.'"
			    ],';

		  }

		  $datosJson = substr($datosJson, 0, -1);

		 $datosJson .=   '] 

		 }';
		
		echo $datosJson;


	}


}

/*=============================================
ACTIVAR TABLA DE PRODUCTOS
=============================================*/ 
$activarProductosVentas = new TablaCursosVentas();
$activarProductosVentas -> mostrarTablaCursosVentas();

