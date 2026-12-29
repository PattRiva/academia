<?php

class ControladorHorario{

	/*=============================================
	CREAR HORARIOS
	=============================================*/

	static public function ctrCrearHorario(){

		if(isset($_POST["nuevoNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() -_]+$/', $_POST["nuevoNombre"])){

				$tabla = "horarios";

				$datos = array("nombre"=>$_POST["nuevoNombre"],
					           "codigo"=>$_POST["nuevoCodigo"]);

				$respuesta = ModeloHorario::mdlIngresarHorario($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Horario ha sido guardada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "horarios";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡EL Horario no puede ir vacía o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "horarios";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	MOSTRAR HORARIOS
	=============================================*/

	static public function ctrMostrarHorario($item, $valor){

		$tabla = "horarios";

		$respuesta = ModeloHorario::mdlMostrarHorario($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
	EDITAR HORARIO
	=============================================*/

	static public function ctrEditarHorario(){

		if(isset($_POST["editarNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() -_]+$/', $_POST["editarNombre"])){

				$tabla = "horarios";

				$datos = array("nombre"=>$_POST["editarNombre"],
							   "codigo"=>$_POST["editarCodigo"],
							   "id"=>$_POST["editarId"]);

				$respuesta = ModeloHorario::mdlEditarHorario($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "horarios";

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

							window.location = "horarios";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	BORRAR HORARIOS
	=============================================*/

	static public function ctrBorrarHorario(){

		if(isset($_GET["idHorario"])){

			$tabla ="horarios";
			$datos = $_GET["idHorario"];

			$respuesta = ModeloHorario::mdlBorrarHorario($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido borrada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "horarios";

									}
								})

					</script>';
			}
		}
		
	}
}
