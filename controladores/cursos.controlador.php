<?php

class ControladorCursos{


	/*=============================================
	REGISTRO DE USUARIO
	=============================================*/

	static public function ctrCrearCurso(){

		if(isset($_POST["nuevoCursoMateria"])){		

				$tabla = "cursos";

				$datos = array("materia" => $_POST["nuevoCursoMateria"],
					           "horario" => $_POST["nuevoHorario"],
					           "paralelo" => $_POST["nuevoParalelo"],
					           "profesor" => $_POST["nuevoProfesor"],
					           "coordinador" => $_POST["nuevoCoordinador"],
					           "grupows" => $_POST["nuevoGw"],
					           "valor" => $_POST["nuevoValor"],
					           "estado" => "1",
					           "orden"=>$_POST["nuevoOrden"]);

				$respuesta = ModeloCursos::mdlIngresarCurso($tabla, $datos);
			
				if($respuesta == "ok"){

					echo '<script>

					swal({

						type: "success",
						title: "¡El curso ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "cursos";

						}

					});
				

					</script>';


				}else{
					echo '<script>

					swal({

						type: "success",
						title: "¡El curso NO ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "cursos";

						}

					});
				

					</script>';


				}


		}


	}

	/*=============================================
	MOSTRAR USUARIO
	=============================================*/

	static public function ctrMostrarCursos($item, $valor, $item1, $valor1, $orden){

		$tabla = "cursos";

		$respuesta = ModeloCursos::MdlMostrarCursos($tabla, $item, $valor, $item1, $valor1, $orden);

		return $respuesta;
	}

	/*=============================================
	EDITAR CURSO
	=============================================*/

	static public function ctrEditarCurso(){

		if(isset($_POST["editarMateria"])){


				$tabla = "cursos";

				$datos = array("materia" => $_POST["editarMateria"],
					           "horario" => $_POST["editarHorario"],
					           "profesor" => $_POST["editarProfesor"],
					           "coordinador" => $_POST["editarCoordinador"],
					           "valor" => $_POST["editarValor"],
					           "grupows" => $_POST["editarGw"],
					           "id" => $_POST["editarId"],
					           "optativos" => $_POST["editarOpt"],
					           "orden"=>$_POST["editarOrden"]);
				echo "<script>console.log('Debug Objects: " . $datos["id"] . "' );</script>";

				$respuesta = ModeloCursos::mdlEditarCurso($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El Curso ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';

				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "El Curso NO ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}


			

		}

	}



	/*=============================================
	BORRAR USUARIO
	=============================================*/

	static public function ctrBorrarCurso(){

		if(isset($_GET["idCurso"])){

			$tabla ="cursos";
			$datos = $_GET["idCurso"];

			$respuesta = ModeloCursos::mdlBorrarCurso($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

				swal({
					  type: "success",
					  title: "El curso ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar",
					  closeOnConfirm: false
					  }).then(function(result) {
								if (result.value) {

								window.location = "cursos";

								}
							})

				</script>';

			}else{

				echo'<script>

				swal({
					  type: "success",
					  title: "El curso NO ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar",
					  closeOnConfirm: false
					  }).then(function(result) {
								if (result.value) {

								window.location = "cursos";

								}
							})

				</script>';



			}		

		}

	}


}



