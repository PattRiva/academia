<?php

class ControladorGrupoDisc{

	/*=============================================
	CREAR HORARIOS
	=============================================*/

	static public function ctrCrearDisc(){

		if(isset($_POST["nuevoDisc"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["nuevoDisc"])){

				$tabla = "grupoDisc";

				$datos = array("nombre"=>$_POST["nuevoDisc"],
					           "codigo"=>$_POST["nuevoCodigo"]);

				$respuesta = ModeloGrupoDisc::mdlIngresarDisc($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Discipulo ha sido guardada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "discipulado";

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

	static public function ctrMostrarGrupoDisc($item, $valor){

		$tabla = "grupoDisc";

		$respuesta = ModeloGrupoDisc::mdlMostrarGrupoDisc($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
	EDITAR HORARIO
	=============================================*/

	static public function ctrEditarHorario(){

		if(isset($_POST["editarNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["editarNombre"])){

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

	static public function ctrBorrarDisc(){

		if(isset($_GET["idDisc"])){

			$tabla ="grupoDisc";
			$datos = $_GET["idDisc"];

			$respuesta = ModeloGrupoDisc::mdlBorrarDisc($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

					swal({
						  type: "success",
						  title: "El Discipulo ha sido borrada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "discipulado";

									}
								})

					</script>';
			}
		}
		
	}
}
