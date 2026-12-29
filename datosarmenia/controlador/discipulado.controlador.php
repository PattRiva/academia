<?php

class ControladorDiscipulado{

	/*=============================================
	CREAR DISCIPULADOS
	=============================================*/

	static public function ctrCrearDiscipulado(){

		if(isset($_POST["nuevoNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["nuevoNombre"])){

				$tabla = "discipulados";

				$datos = array("nombre"=>$_POST["nuevoNombre"],
					           "codigo"=>$_POST["nuevoCodigo"]);

				$respuesta = ModeloDiscipulado::mdlIngresarDiscipulado($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Discipulado ha sido guardada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "discipulados";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡EL Discipulado no puede ir vacía o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "discipulados";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	MOSTRAR DISCIPULADOS
	=============================================*/

	static public function ctrMostrarDiscipulado($item, $valor){

		$tabla = "discipulados";

		$respuesta = ModeloDiscipulado::mdlMostrarDiscipulado($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
	EDITAR HORARIO
	=============================================*/

	static public function ctrEditarDiscipulado(){

		if(isset($_POST["editarNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["editarNombre"])){

				$tabla = "discipulados";

				$datos = array("nombre"=>$_POST["editarNombre"],
							   "codigo"=>$_POST["editarCodigo"],
							   "id"=>$_POST["editarId"]);

				$respuesta = ModeloDiscipulado::mdlEditarDiscipulado($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "discipulados";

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

							window.location = "discipulados";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	BORRAR DISCIPULADOS
	=============================================*/

	static public function ctrBorrarDiscipulado(){

		if(isset($_GET["idDiscipulado"])){

			$tabla ="discipulados";
			$datos = $_GET["idDiscipulado"];

			$respuesta = ModeloDiscipulado::mdlBorrarDiscipulado($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido borrada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "discipulados";

									}
								})

					</script>';
			}
		}
		
	}
}
