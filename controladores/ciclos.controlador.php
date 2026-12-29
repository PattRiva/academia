<?php

class ControladorCiclos{

	/*=============================================
	REGISTRO DE CICLO
	=============================================*/

	static public function ctrCrearCiclo(){

		if(isset($_POST["nuevoCiclo"])){

			$tabla = "ciclos";

			$datos = array("ciclo" => $_POST["nuevoCiclo"],
					 "fechami" => $_POST["nuevoFechmi"],
					 "fechamf" => $_POST["nuevoFechmf"],
					 "fechadi" => $_POST["nuevoFechdi"],
					 "fechadf" => $_POST["nuevoFechdf"],

					 "feriadod1" => $_POST["nuevoFechfd1"],
					 "feriadod2" => $_POST["nuevoFechfd2"],
					 "feriadod3" => $_POST["nuevoFechfd3"],

					 "feriadom1" => $_POST["nuevoFechfm1"],
					 "feriadom2" => $_POST["nuevoFechfm2"],
					 "feriadom3" => $_POST["nuevoFechfm3"],
					 "estado" => 1,
					 "inscripcion" => 1);

			$respuesta = ModeloCiclos::mdlIngresarCiclo($tabla, $datos);
			
			if($respuesta == "ok"){

					echo '<script>

					swal({

						type: "success",
						title: "¡El ciclo ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "ciclos";

						}

					});
				

					</script>';


			}else{
					echo '<script>

					swal({

						type: "success",
						title: "¡El ciclo NO ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "ciclos";

						}

					});
				

					</script>';

			}	

		}
			


	}



	/*=============================================
	MOSTRAR CICLO
	=============================================*/

	static public function ctrMostrarCiclos($item, $valor){

		$tabla = "ciclos";

		$respuesta = ModeloCiclos::MdlMostrarCiclos($tabla, $item, $valor);

		return $respuesta;
	}

	/*=============================================
	EDITAR CICLO
	=============================================*/

	static public function ctrEditarCiclo(){

		if(isset($_POST["editarCiclo"])){

				$tabla = "ciclos";

				$datos = array("id" => $_POST["editarId"],
							   "ciclo" => $_POST["editarCiclo"],
							   "anio" => $_POST["editarAnio"],
					           "fechami" => $_POST["editarFechmi"],
					           "fechamf" => $_POST["editarFechmf"],
					           "fechadi" => $_POST["editarFechdi"],
					           "fechadf" => $_POST["editarFechdf"],

					       		"feriadod1" => $_POST["editarFechfd1"],
					       		"feriadod2" => $_POST["editarFechfd2"],
					       		"feriadod3" => $_POST["editarFechfd3"],

					   			"feriadom1" => $_POST["editarFechfm1"],
								"feriadom2" => $_POST["editarFechfm2"],
								"feriadom3" => $_POST["editarFechfm3"]);

				$respuesta = ModeloCiclos::mdlEditarCiclo($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El ciclo ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									window.location = "ciclos";

									}
								})

					</script>';

				}

		}

	}

	/*=============================================
	BORRAR CICLO
	=============================================*/
	static public function ctrBorrarCiclo(){

		if(isset($_GET["idCiclo"])){
			$tabla ="ciclos";
			$datos = $_GET["idCiclo"];

			$respuesta = ModeloCiclos::mdlBorrarCiclo($tabla, $datos);
			if($respuesta == "ok"){
				echo'<script>
						swal({
					  type: "success",
					  title: "El ciclo ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar",
					  closeOnConfirm: false
					  }).then(function(result) {
								if (result.value) {

								window.location = "ciclos";

								}
							})
					</script>';
			}
		}
	}

}
	


