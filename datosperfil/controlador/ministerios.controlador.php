<?php

class ControladorMinisterios{

	/*=============================================
	CREAR MINISTERIOS
	=============================================*/

	static public function ctrCrearMinisterios(){

		if(isset($_POST["nuevoNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["nuevoNombre"])){

				$tabla = "ministerios";

				$datos = array("nombre"=>$_POST["nuevoNombre"],
					           "codigo"=>$_POST["nuevoCodigo"]);

				$respuesta = ModeloMinisterios::mdlIngresarMinisterios($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Ministerio ha sido guardada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "ministerios";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡EL Ministerio no puede ir vacía o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "ministerios";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	MOSTRAR MINISTERIOS
	=============================================*/

	static public function ctrMostrarMinisterios($item, $valor){

		$tabla = "ministerios";

		$respuesta = ModeloMinisterios::mdlMostrarMinisterios($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
	EDITAR HORARIO
	=============================================*/

	static public function ctrEditarMinisterios(){

		if(isset($_POST["editarNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["editarNombre"])){

				$tabla = "ministerios";

				$datos = array("nombre"=>$_POST["editarNombre"],
							   "codigo"=>$_POST["editarCodigo"],
							   "id"=>$_POST["editarId"]);

				$respuesta = ModeloMinisterios::mdlEditarMinisterios($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "ministerios";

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

							window.location = "ministerios";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	BORRAR MINISTERIOS
	=============================================*/

	static public function ctrBorrarMinisterios(){

		if(isset($_GET["idMinisterios"])){

			$tabla ="ministerios";
			$datos = $_GET["idMinisterios"];

			$respuesta = ModeloMinisterios::mdlBorrarMinisterios($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido borrada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "ministerios";

									}
								})

					</script>';
			}
		}
		
	}
}
