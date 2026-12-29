<?php

require_once "../controladores/materias.controlador.php";
require_once "../modelos/materias.modelo.php";




class TablaMateria{

 	/*=============================================
 	 MOSTRAR LA TABLA DE MATERIAS
  	=============================================*/ 

	public function mostrarTablaMateria(){

		$item = null;
    	$valor = null;
    	$orden = "Orden";

  		$materia = ControladorMateria::ctrMostrarMateria($item, $valor, $orden);	

  		if(count($materia) == 0){

  			echo '{"data": []}';

		  	return;
  		}
		
  		$datosJson = '{
		  "data": [';

		  for($i = 0; $i < count($materia); $i++){

		  	/*=============================================
 	 		TRAEMOS LAS ACCIONES
  			=============================================*/ 

  			if(isset($_GET["perfilOculto"]) && $_GET["perfilOculto"] == "Especial"){

  				$botones =  "<div class='btn-group'><button class='btn btn-warning btnEditarMateria' idMateria='".$materia[$i]["id"]."' data-toggle='modal' data-target='#modalEditarMateria'><i class='fa fa-pencil'></i></button></div>"; 

  			}else{

  				 $botones =  "<div class='btn-group'><button class='btn btn-warning btnEditarMateria' idMateria='".$materia[$i]["id"]."' data-toggle='modal' data-target='#modalEditarMateria'><i class='fa fa-pencil'></i></button><button class='btn btn-danger btnEliminarMateria' idMateria='".$materia[$i]["id"]."'><i class='fa fa-times'></i></button></div>"; 

  			}

		 
		  	$datosJson .='[
			      "'.($i+1).'",
			      "'.$materia[$i]["Orden"].'",
			      "'.$materia[$i]["nombre"].'",
			      "'.$materia[$i]["abrevia"].'",
			      "'.$materia[$i]["valor"].'",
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
ACTIVAR TABLA DE MATERIAS
=============================================*/ 
$activarMateria = new TablaMateria();
$activarMateria -> mostrarTablaMateria();

