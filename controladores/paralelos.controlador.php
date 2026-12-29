<?php

class ControladorParalelo{

	/*=============================================
	CREAR PARALELOS
	=============================================*/

	static public function ctrCrearParalelo(){

		if(isset($_POST["nuevoNombre"])){

			if(preg_match('/^[a-zA-Z ]+$/', $_POST["nuevoNombre"])){

				$tabla = "paralelos";

				$datos = array("nombre"=>$_POST["nuevoNombre"],
					           "codigo"=>$_POST["nuevoCodigo"]);

				$respuesta = ModeloParalelo::mdlIngresarParalelo($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Paralelo ha sido guardada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "paralelos";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡EL Paralelo no puede ir vacía o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "paralelos";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	MOSTRAR PARALELOS
	=============================================*/

	static public function ctrMostrarParalelo($item, $valor){

		$tabla = "paralelos";

		$respuesta = ModeloParalelo::mdlMostrarParalelo($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
	EDITAR PARALELO
	=============================================*/

	static public function ctrEditarParalelo(){

		if(isset($_POST["editarNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["editarNombre"])){

				$tabla = "paralelos";

				$datos = array("nombre"=>$_POST["editarNombre"],
							   "codigo"=>$_POST["editarCodigo"],
							   "id"=>$_POST["editarId"]);

				$respuesta = ModeloParalelo::mdlEditarParalelo($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "paralelos";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡La categoría no puede ir vacía o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "paralelos";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	BORRAR PARALELOS
	=============================================*/

	static public function ctrBorrarParalelo(){

		if(isset($_GET["idParalelo"])){

			$tabla ="paralelos";
			$datos = $_GET["idParalelo"];

			$respuesta = ModeloParalelo::mdlBorrarParalelo($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido borrada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "paralelos";

									}
								})

					</script>';
			}
		}
		
	}
}
