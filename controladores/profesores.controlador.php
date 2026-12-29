<?php

class ControladorProfesor{

	/*=============================================
	CREAR HORARIOS
	=============================================*/

	static public function ctrCrearProfesor(){

		if(isset($_POST["nuevoNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["nuevoNombre"])){

				$tabla = "profesores";

				$datos = array("nombre"=>$_POST["nuevoNombre"],
								"perfil"=>$_POST["nuevoPerfil"],
					           "codigo"=>$_POST["nuevoCodigo"]);

				$respuesta = ModeloProfesor::mdlIngresarProfesor($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Profesor ha sido guardada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "maestros";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡EL Profesor no puede ir vacía o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "maestros";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	MOSTRAR HORARIOS
	=============================================*/

	static public function ctrMostrarProfesor($item, $valor){

		$tabla = "profesores";

		$respuesta = ModeloProfesor::mdlMostrarProfesor($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
	EDITAR HORARIO
	=============================================*/

	static public function ctrEditarProfesor(){

		if(isset($_POST["editarNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarNombre"])){

				$tabla = "profesores";

				$datos = array("nombre"=>$_POST["editarNombre"],
							   "perfil"=>$_POST["editarPerfil"],
							   "codigo"=>$_POST["editarCodigo"],
							   "id"	   =>$_POST["editarId"]);

				$respuesta = ModeloProfesor::mdlEditarProfesor($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "maestros";

									}
								})

					</script>';

				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "La categoría NO ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "maestros";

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

							window.location = "maestros";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	BORRAR HORARIOS
	=============================================*/

	static public function ctrBorrarProfesor(){

		if(isset($_GET["idProfesor"])){

			$tabla ="profesores";
			$datos = $_GET["idProfesor"];

			$respuesta = ModeloProfesor::mdlBorrarProfesor($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido borrada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "maestros";

									}
								})

					</script>';
			}
		}
		
	}
}
