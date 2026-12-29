<?php

class ControladorImagen{



	/*=============================================
	SUBIR CALENDARIO ESTUDIANTE
	=============================================*/

	static public function ctrSubirCalendarioE(){

			   	/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";
				if(isset($_FILES["editarFoto"]["tmp_name"]) && !empty($_FILES["editarFoto"]["tmp_name"])){

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["editarFoto"]["type"] == "image/jpeg" or $_FILES["editarFoto"]["type"] == "image/png"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$ruta = "vistas/img/plantilla/inicio.png";

						if (move_uploaded_file($_FILES['editarFoto']['tmp_name'], $ruta)) {
							echo '<script>

									swal({

										type: "success",
										title: "¡La Imagen ha sido guardado correctamente!",
										showConfirmButton: true,
										confirmButtonText: "Cerrar"

									}).then(function(result){

										if(result.value){
										
											window.location = "imagen";

										}

									});
							

								</script>';
					} else {
						echo '<script>

									swal({

										type: "success",
										title: "ERROR!! La Imagen NO ha sido guardado correctamente!",
										showConfirmButton: true,
										confirmButtonText: "Cerrar"

									}).then(function(result){

										if(result.value){
										
											window.location = "imagen";

										}

									});
				

								</script>';
				}
						

					}



					


				}
					

					


				



	}

	/*=============================================
	SUBIR CALENDARIO MAESTRO
	=============================================*/

	static public function ctrSubirCalendarioM(){

			   	/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";
				if(isset($_FILES["editarFoto1"]["tmp_name"]) && !empty($_FILES["editarFoto1"]["tmp_name"])){

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["editarFoto1"]["type"] == "image/jpeg" or $_FILES["editarFoto1"]["type"] == "image/png"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$ruta = "vistas/img/plantilla/inicio1.png";

						if (move_uploaded_file($_FILES['editarFoto1']['tmp_name'], $ruta)) {
							echo '<script>

									swal({

										type: "success",
										title: "¡La Imagen ha sido guardado correctamente!",
										showConfirmButton: true,
										confirmButtonText: "Cerrar"

									}).then(function(result){

										if(result.value){
										
											window.location = "imagen";

										}

									});
							

								</script>';
					} else {
						echo '<script>

									swal({

										type: "success",
										title: "ERROR!! La Imagen NO ha sido guardado correctamente!",
										showConfirmButton: true,
										confirmButtonText: "Cerrar"

									}).then(function(result){

										if(result.value){
										
											window.location = "imagen";

										}

									});
				

								</script>';
				}
						

					}



					


				}
					

					


				



	}


}