<?php

class ControladorRecursos{

	/*=============================================
	INGRESO DE RECURSO
	=============================================*/

	static public function ctrIngresoRecurso(){

		if(isset($_POST["ingRecurso"])){

			if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["ingRecurso"])){

			   	$encriptar = crypt($_POST["ingPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

				$tabla = "recursos";

				$item = "recurso";
				$valor = $_POST["ingRecurso"];

				$respuesta = ModeloRecursos::MdlMostrarRecursos($tabla, $item, $valor);

				if($respuesta["recurso"] == $_POST["ingRecurso"] && $respuesta["password"] == $encriptar){

					if($respuesta["estado"] == 1){

						$_SESSION["iniciarSesion"] = "ok";
						$_SESSION["id"] = $respuesta["id"];
						$_SESSION["nombre"] = $respuesta["apellido"]." ".$respuesta["nombre"];
						$_SESSION["recurso"] = $respuesta["recurso"];
						$_SESSION["materia"] = $respuesta["materia"];
						$_SESSION["horario"] = $respuesta["horario"];
						$_SESSION["foto"] = $respuesta["foto"];
						$_SESSION["perfil"] = $respuesta["perfil"];
						$_SESSION["lang"] = $respuesta["lenguaje"];


						$tablaciclo="ciclos";
						$itemciclo="estado";
						$valorciclo=1;
						$config=ModeloCiclos::MdlMostrarCiclos($tablaciclo, $itemciclo, $valorciclo);
						$_SESSION["ciclo"] = $config["ciclo"];
						$_SESSION["fechmi"] = $config["fechami"];
						$_SESSION["fechmf"] = $config["fechamf"];
						$_SESSION["fechdi"] = $config["fechadi"];
						$_SESSION["fechdf"] = $config["fechadf"];

						$tablaciclo="ciclos";
						$itemciclo="inscripcion";
						$valorciclo=1;
						$config=ModeloCiclos::MdlMostrarCiclos($tablaciclo, $itemciclo, $valorciclo);
						$_SESSION["ciclo1"] = $config["ciclo"];


						/*=============================================
						REGISTRAR FECHA PARA SABER EL ÚLTIMO LOGIN
						=============================================*/

						date_default_timezone_set('America/Bogota');

						$fecha = date('Y-m-d');
						$hora = date('H:i:s');

						$fechaActual = $fecha.' '.$hora;

						$item1 = "ultimo_login";
						$valor1 = $fechaActual;

						$item2 = "id";
						$valor2 = $respuesta["id"];

						$ultimoLogin = ModeloRecursos::mdlActualizarRecurso($tabla, $item1, $valor1, $item2, $valor2);

						if($ultimoLogin == "ok"){

							echo '<script>

								window.location = "inicio";

							</script>';

						}				
						
					}else{

						echo '<br>
							<div class="alert alert-danger">El recurso aún no está activado</div>';

					}		

				}else{

					echo '<br><div class="alert alert-danger">Datos Incorrectos, vuelve a intentarlo</div>';
					echo '<div class="alert alert-danger">ó procede a Registrarse</div>';
					echo '<div class="alert alert-danger">ó comunicate al 0993361662</div>';

				}

			}	

		}

	}

	/*=============================================
	REGISTRO LOGIN DE RECURSO
	=============================================*/

	static public function ctrRegistroRecurso(){

		if(isset($_POST["nuevoRecurso"])){

			if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["nuevoRecurso"])){

			   	/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";

				$tabla = "recursos";

				$item = "recurso";
				$valor = $_POST["nuevoRecurso"];

				$respuesta = ModeloRecursos::MdlMostrarRecursos($tabla, $item, $valor);

				if($respuesta["recurso"] == $_POST["nuevoRecurso"]){
					echo '<br>
							<div class="alert alert-danger">El recurso Ya está Registrado</div>';
				}else {
					
				$tabla = "personas";
				$item = "RollId" ;
				$valor = $_POST["nuevoRecurso"];
				$respuesta = ModeloPersonas::MdlverificarPersonas($tabla, $item, $valor); 
				if($respuesta["RollId"] !== $_POST["nuevoRecurso"]){

				$tabla = "personas";
				$nuevoNombre = $_POST["nuevoNombre"];
				$nuevoApellido = $_POST["nuevoApellido"];
				$nuevoTelefono = $_POST["nuevoTelefono"];
				$estado = 1 ;

				$datos = array("nombre" => $nuevoNombre,
							   "apellido" => $nuevoApellido,
							   "RollId" => $_POST["nuevoRecurso"],
							   "Telefono" => $nuevoTelefono,
							   "Email" => "",
							   "DOB" => date(),
							   "sector" => "",
							   "estadocivil" => "",
							   "Discipulado" => "",
							   "Don1" => "",
							   "Don2" => "",
							   "Don3" => "",
							   "Bautizo" => "",
							   "Autoriza" => "",
							   "Iglesia" => "",
							   "Encuentros" => "",
							   "ministerios" => "",
							   "estado" => $estado,
							   "foto" => $ruta);


				$respuesta1 = ModeloPersonas::mdlIngresarPersonas($tabla, $datos);

				}



				$tabla = "recursos";
				$nuevoNombre = $_POST["nuevoNombre"];
				$nuevoApellido = $_POST["nuevoApellido"];
				$nuevoPerfil = "Estudiante";
				$estado = 1 ;
				$encriptar = crypt($_POST["nuevoRecurso"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

				$datos = array("nombre" => $nuevoNombre,
							   "apellido" => $nuevoApellido,
					           "recurso" => $_POST["nuevoRecurso"],
					           "password" => $encriptar,
					           "perfil" => $nuevoPerfil,
					           "materia" => "Mis Primeros Pasos",
					           "foto"=>$ruta,
					       		"estado"=>$estado);

				$respuesta = ModeloRecursos::mdlIngresarRecurso($tabla, $datos);

				if($respuesta == "ok"){

					echo '<script>

					swal({

						type: "success",
						title: "¡El recurso ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "recursos";

						}

					});
				

					</script>';


				}	else
				{
					echo '<script>

					swal({

						type: "success",
						title: "¡Error al guardar Registro!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "recursos";

						}

					});
				

					</script>';
				} 

				}

				


			}else{

				echo '<script>

					swal({

						type: "error",
						title: "¡El recurso no puede ir vacío o llevar caracteres especiales!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "recursos";

						}

					});
				

				</script>';

			}


		}


	}

	/*=============================================
	REGISTRO DE RECURSO
	=============================================*/

	static public function ctrCrearRecurso(){

		if(isset($_POST["nuevoDetalle"])){

			if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["nuevoDetalle"])){


				$nombre = $_POST["nuevoDetalle"];
				$archivo = basename($_FILES["nuevoRecurso"]["name"]);
				$extension = strtolower(pathinfo($archivo,PATHINFO_EXTENSION));
				$carpeta_destino = "vistas/img/archivos/";

				if ($extension == "pdf" || $extension == "doc" || $extension == "docx") {
					if (move_uploaded_file($_FILES["nuevoRecurso"]["tmp_name"], $carpeta_destino . $archivo)) {

						$tabla = "recursos";

						$datos = array("categoria" => $extension,
								"nombre" => $nombre,
					           "archivo" => $archivo);

						$respuesta = ModeloRecursos::mdlIngresarRecurso($tabla, $datos);

						if($respuesta == "ok"){

							echo '<script>

							swal({

								type: "success",
								title: "¡El recurso ha sido guardado correctamente!",
								showConfirmButton: true,
								confirmButtonText: "Cerrar"

							}).then(function(result){

								if(result.value){
								
									window.location = "recursos";

								}

							});
						

							</script>';


						}else{
							echo '<script>

							swal({

								type: "success",
								title: "¡El recurso NO ha sido guardado correctamente!",
								showConfirmButton: true,
								confirmButtonText: "Cerrar"

							}).then(function(result){

								if(result.value){
								
									window.location = "recursos";

								}

							});
						

							</script>';

						}
					}
				}else {
			        echo "<script language='JavaScript'>
			        alert('Solo se permiten archivos PDF, DOC y DOCX.');
			        location.assign('../views/index.php');
			        </script>";
    			}



				
			
					


			}else{

				echo '<script>

					swal({

						type: "error",
						title: "¡El recurso no puede ir vacío o llevar caracteres especiales!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "recursos";

						}

					});
				

				</script>';

			}


		}


	}

	/*=============================================
	MOSTRAR RECURSO
	=============================================*/

	static public function ctrMostrarRecursos($item, $valor){

		$tabla = "recursos";

		$respuesta = ModeloRecursos::MdlMostrarRecursos($tabla, $item, $valor);

		return $respuesta;
	}

	/*=============================================
	EDITAR RECURSO
	=============================================*/

	static public function ctrEditarRecurso(){

		if(isset($_POST["editarRecurso"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarNombre"])){

				/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";


				$tabla = "recursos";

				if($_POST["editarPassword"] != ""){

					if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["editarPassword"])){

						$encriptar = crypt($_POST["editarPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

					}else{

						echo'<script>

								swal({
									  type: "error",
									  title: "¡La contraseña no puede ir vacía o llevar caracteres especiales!",
									  showConfirmButton: true,
									  confirmButtonText: "Cerrar"
									  }).then(function(result) {
										if (result.value) {

										window.location = "recursos";

										}
									})

						  	</script>';

						  	return;

					}

				}else{

					$encriptar = $_POST["passwordActual"];

				}

				$datos = array("nombre" => $_POST["editarNombre"],
							   "apellido" => $_POST["editarApellido"],
							   "id" => $_POST["editarId"],
							   "recurso" => $_POST["editarRecurso"],
							   "password" => $encriptar,
							   "perfil" => $_POST["editarPerfil"],
							   "materia" => $_POST["editarMateria"],
					           "horario" => $_POST["editarHorario"],
					           "ciclo" => $_POST["editarCiclo"],
					           "valor" => $_POST["editarValor"],
							   "foto" => $ruta);

				$respuesta = ModeloRecursos::mdlEditarRecurso($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El recurso ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									

									}
								})

					</script>';

				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "El recurso NO ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									window.location = "recursos";

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡El nombre no puede ir vacío o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
							if (result.value) {

							window.location = "recursos";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	EDITAR RECURSO
	=============================================*/

	static public function ctrEditarRecursom(){

		if(isset($_POST["editarRecurso"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarNombrem"])){

				/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";


				$tabla = "recursos";

				if($_POST["editarPassword"] != ""){

					if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["editarPassword"])){

						$encriptar = crypt($_POST["editarPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

					}else{

						echo'<script>

								swal({
									  type: "error",
									  title: "¡La contraseña no puede ir vacía o llevar caracteres especiales!",
									  showConfirmButton: true,
									  confirmButtonText: "Cerrar"
									  }).then(function(result) {
										if (result.value) {

										window.location = "recursos";

										}
									})

						  	</script>';

						  	return;

					}

				}else{

					$encriptar = $_POST["passwordActual"];

				}

				$datos = array("nombre" => $_POST["editarNombrem"],
							   "apellido" => $_POST["editarApellidom"],
							   "recurso" => $_POST["editarRecurso"],
							   "password" => $encriptar,
							   "perfil" => $_POST["editarPerfil"],
							   "materia" => $_POST["editarMateria"],
					           "horario" => $_POST["editarHorario"],
					           "ciclo" => $_POST["editarCiclo"],
					           "valor" => $_POST["editarValor"],
							   "foto" => $ruta);

				$respuesta = ModeloRecursos::mdlEditarRecurso($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El recurso ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									

									}
								})

					</script>';

				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "El recurso NO ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									}
								})

					</script>';

				}


			}else{

				echo'<script>

					swal({
						  type: "error",
						  title: "¡El nombre no puede ir vacío o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
							if (result.value) {

							}
						})

			  	</script>';

			}

		}

	}


	/*=============================================
	BORRAR RECURSO
	=============================================*/

	static public function ctrBorrarRecurso(){


		if(isset($_GET["idRecurso"])){

			$tabla ="recursos";
			$datos = $_GET["idRecurso"];

			if($_GET["fotoRecurso"] != ""){

				unlink($_GET["fotoRecurso"]);
				rmdir('vistas/img/recursos/'.$_GET["recurso"]);

			}

			$respuesta = ModeloRecursos::mdlBorrarRecurso($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

				swal({
					  type: "success",
					  title: "El recurso ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar",
					  closeOnConfirm: false
					  }).then(function(result) {
								if (result.value) {

								window.location = "recursos";

								}
							})

				</script>';

			}		

		}

	}


}
	


