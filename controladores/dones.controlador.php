<?php

class ControladorDones{

	/*=============================================
	CREAR DONES
	=============================================*/

	static public function ctrCrearDones(){

		if(isset($_POST["nuevoNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["nuevoNombre"])){

				$tabla = "dones";

				$datos = array("nombre"=>$_POST["nuevoNombre"],
					           "codigo"=>$_POST["nuevoCodigo"]);

				$respuesta = ModeloDones::mdlIngresarDones($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Dones ha sido guardada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "dones";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡EL Dones no puede ir vacía o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "dones";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	MOSTRAR DONES
	=============================================*/

	static public function ctrMostrarDones($item, $valor){

		$tabla = "dones";

		$respuesta = ModeloDones::mdlMostrarDones($tabla, $item, $valor);

		return $respuesta;
	
	}

	/*=============================================
	EDITAR HORARIO
	=============================================*/

	static public function ctrEditarDones(){

		if(isset($_POST["editarNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ:() ]+$/', $_POST["editarNombre"])){

				$tabla = "dones";

				$datos = array("nombre"=>$_POST["editarNombre"],
							   "codigo"=>$_POST["editarCodigo"],
							   "id"=>$_POST["editarId"]);

				$respuesta = ModeloDones::mdlEditarDones($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "dones";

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

							window.location = "dones";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	BORRAR DONES
	=============================================*/

	static public function ctrBorrarDones(){

		if(isset($_GET["idDones"])){

			$tabla ="dones";
			$datos = $_GET["idDones"];

			$respuesta = ModeloDones::mdlBorrarDones($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

					swal({
						  type: "success",
						  title: "La categoría ha sido borrada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "dones";

									}
								})

					</script>';
			}
		}
		
	}
}
