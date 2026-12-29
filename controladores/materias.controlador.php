<?php

class ControladorMateria{

	/*=============================================
	MOSTRAR MATERIA
	=============================================*/

	static public function ctrMostrarMateria($item, $valor, $orden){

		$tabla = "materias";

		$respuesta = ModeloMateria::mdlMostrarMateria($tabla, $item, $valor, $orden);

		return $respuesta;

	}

	/*=============================================
	CREAR MATERIA
	=============================================*/

	static public function ctrCrearMateria(){

		if(isset($_POST["nuevoNombre"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ() ]+$/', $_POST["nuevoNombre"]) &&
			   preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["nuevaAbrevia"]) &&	
			   preg_match('/^[0-9.]+$/', $_POST["nuevoValor"])){

		   		

				$tabla = "materias";

				$datos = array("orden" => $_POST["nuevoOrden"],
							   "nombre" => $_POST["nuevoNombre"],
							   "abrevia" => $_POST["nuevaAbrevia"],
							   "valor" => $_POST["nuevoValor"]);

				$respuesta = ModeloMateria::mdlIngresarMateria($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

						swal({
							  type: "success",
							  title: "El Materia ha sido guardado correctamente",
							  showConfirmButton: true,
							  confirmButtonText: "Cerrar"
							  }).then(function(result){
										if (result.value) {

										window.location = "materias";

										}
									})

						</script>';

				}else{


					echo'<script>

						swal({
							  type: "success",
							  title: "El Materia NO ha sido guardado correctamente",
							  showConfirmButton: true,
							  confirmButtonText: "Cerrar"
							  }).then(function(result){
										if (result.value) {

										window.location = "materias";

										}
									})

						</script>';


				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡El materia no puede ir con los campos vacíos o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "materias";

							}
						})

			  	</script>';
			}
		}

	}

	/*=============================================
	EDITAR MATERIA
	=============================================*/

	static public function ctrEditarMateria(){

		if(isset($_POST["editarDescripcion"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarDescripcion"])) {


				$tabla = "materias";

				$datos = array("Orden" => $_POST["editarOrden"],							   
							   "nombre" => $_POST["editarDescripcion"],
							   "abrevia" => $_POST["editarCodigo"],
							   "valor" => $_POST["editarPrecioCompra"],
							   "id" => $_POST["editarid"]);

				$respuesta = ModeloMateria::mdlEditarMateria($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

						swal({
							  type: "success",
							  title: "El materia ha sido editado correctamente",
							  showConfirmButton: true,
							  confirmButtonText: "Cerrar"
							  }).then(function(result){
										if (result.value) {

										window.location = "materias";

										}
									})

						</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡El Materia no puede ir con los campos vacíos o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
							if (result.value) {

							window.location = "materias";

							}
						})

			  	</script>';
			}
		}

	}

	/*=============================================
	BORRAR MATERIAS
	=============================================*/
	static public function ctrEliminarMateria(){

		if(isset($_GET["idMateria"])){

			$tabla ="materias";
			$datos = $_GET["idMateria"];

			$respuesta = ModeloMateria::mdlEliminarMateria($tabla, $datos);
			
			if($respuesta == "ok"){

				echo'<script>

				swal({
					  type: "success",
					  title: "El materia ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar"
					  }).then(function(result){
								if (result.value) {

								window.location = "materias";

								}
							})

				</script>';

			}else{
				echo'<script>

				swal({
					  type: "success",
					  title: "El materia no ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar"
					  }).then(function(result){
								if (result.value) {

								window.location = "materias";

								}
							})

				</script>';

			}		
		}


	}

	/*=============================================
	MOSTRAR SUMA VENTAS
	=============================================*/

	static public function ctrMostrarSumaVentas(){

		$tabla = "materias";

		$respuesta = ModeloMateria::mdlMostrarSumaVentas($tabla);

		return $respuesta;

	}


}