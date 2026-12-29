<?php

class ControladorUsuarios{

	/*=============================================
	INGRESO DE USUARIO
	=============================================*/

	static public function ctrIngresoUsuario(){

		if(isset($_POST["ingUsuario"])){

			if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["ingUsuario"])){

				$tabla = "personas";
				$item = "RollId" ;
				$valor = $_POST["ingUsuario"];
				$respuesta = ModeloPersonas::MdlmostrarPersonas($tabla, $item, $valor);
				if($respuesta["RollId"] == $_POST["ingUsuario"]){
					$perfil=true;
					$nom=$respuesta["nombre"];
					$app=$respuesta["apellido"];
					$usu=$respuesta["RollId"];
					$foto=$respuesta["foto"];
					$psw= crypt($usu, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
				}else{
					$perfil=false;
				}

				$tabla = "usuarios";
				$item = "usuario";
				$valor = $_POST["ingUsuario"];
				$respuesta = ModeloUsuarios::MdlMostrarUsuarios($tabla, $item, $valor);
				if($respuesta["usuario"] !== $_POST["ingUsuario"]){
					if ($perfil){
						$tabla = "usuarios";
						$nuevoNombre = $nom;
						$nuevoApellido = $app;
						$nuevoPerfil = "Estudiante";
						$estado = 1 ;
						$ruta=$foto;
						$encriptar = crypt($_POST["nuevoUsuario"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

						$datos = array("nombre" => $nuevoNombre,
									   "apellido" => $nuevoApellido,
							           "usuario" => $usu,
							           "password" => $psw,
							           "perfil" => $nuevoPerfil,
							           "materia" => "Mis Primeros Pasos",
							           "foto"=>$ruta,
							       		"estado"=>$estado);

						$respuesta = ModeloUsuarios::mdlIngresarUsuario($tabla, $datos);
					}
				}

			   	$encriptar = crypt($_POST["ingPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

				$tabla = "usuarios";

				$item = "usuario";
				$valor = $_POST["ingUsuario"];

				$respuesta = ModeloUsuarios::MdlMostrarUsuarios($tabla, $item, $valor);

				if($respuesta["usuario"] == $_POST["ingUsuario"] && $respuesta["password"] == $encriptar){

					if($respuesta["estado"] == 1){

						$_SESSION["iniciarSesion"] = "ok";
						$_SESSION["id"] = $respuesta["id"];
						$_SESSION["nombre"] = $respuesta["apellido"]." ".$respuesta["nombre"];
						$_SESSION["usuario"] = $respuesta["usuario"];
						$_SESSION["materia"] = $respuesta["materia"];
						$_SESSION["horario"] = $respuesta["horario"];
						$_SESSION["foto"] = $foto;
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

						$ultimoLogin = ModeloUsuarios::mdlActualizarUsuario($tabla, $item1, $valor1, $item2, $valor2);

						if($ultimoLogin == "ok"){

							echo '<script>

								window.location = "inicio";

							</script>';

						}				
						
					}else{

						echo '<br>
							<div class="alert alert-danger">El usuario aún no está activado</div>';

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
	REGISTRO LOGIN DE USUARIO
	=============================================*/

	static public function ctrRegistroUsuario(){

		if(isset($_POST["nuevoUsuario"])){

			if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["nuevoUsuario"])){

			   	/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";

				$tabla = "usuarios";

				$item = "usuario";
				$valor = $_POST["nuevoUsuario"];

				$respuesta = ModeloUsuarios::MdlMostrarUsuarios($tabla, $item, $valor);

				if($respuesta["usuario"] == $_POST["nuevoUsuario"]){
					echo '<br>
							<div class="alert alert-danger">El usuario Ya está Registrado</div>';
				}else {
					
					$tabla = "personas";
					$item = "RollId" ;
					$valor = $_POST["nuevoUsuario"];
					$respuesta = ModeloPersonas::MdlverificarPersonas($tabla, $item, $valor);

					if($respuesta["RollId"] !== $_POST["nuevoUsuario"]){
						$tabla = "personas";
						$nuevoNombre = $_POST["nuevoNombre"];
						$nuevoApellido = $_POST["nuevoApellido"].' '.$_POST["nuevoApellido1"];
						$nuevoTelefono = $_POST["nuevoTelefono"];

						$datos = array("nombre" => $nuevoNombre,
									   "apellido" => $nuevoApellido,
									   "RollId" => $_POST["nuevoUsuario"],
									   "Telefono" => $nuevoTelefono,
									   "Email" => "",
									   "DOB" => date('Y-m-d'),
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
									   "estado" => "1",
									   "foto" => $ruta);


						$respuesta1 = ModeloPersonas::mdlIngresarPersonas($tabla, $datos);


					}



					$tabla = "usuarios";
					$nuevoNombre = $_POST["nuevoNombre"];
					$nuevoApellido = $_POST["nuevoApellido"].' '.$_POST["nuevoApellido1"];
					$nuevoPerfil = "Estudiante";
					$estado = 1 ;
					$encriptar = crypt($_POST["nuevoUsuario"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

					$datos = array("nombre" => $nuevoNombre,
								   "apellido" => $nuevoApellido,
						           "usuario" => $_POST["nuevoUsuario"],
						           "password" => $encriptar,
						           "perfil" => $nuevoPerfil,
						           "materia" => "Mis Primeros Pasos",
						           "foto"=>$ruta,
						       		"estado"=>$estado);

					$respuesta = ModeloUsuarios::mdlIngresarUsuario($tabla, $datos);

					if($respuesta == "ok"){

						echo '<script>

						swal({

							type: "success",
							title: "¡El usuario ha sido guardado correctamente!",
							showConfirmButton: true,
							confirmButtonText: "Cerrar"

						}).then(function(result){

							if(result.value){
							
								window.location = "usuarios";

							}

						});
					

						</script>';


					}else{
							echo '<script>

							swal({

								type: "success",
								title: "¡Error al guardar Registro!",
								showConfirmButton: true,
								confirmButtonText: "Cerrar"

							}).then(function(result){

								if(result.value){
								
									window.location = "usuarios";

								}

							});
						

							</script>';
						}	 

				}

				


			}else{

				echo '<script>

					swal({

						type: "error",
						title: "¡El usuario no puede ir vacío o llevar caracteres especiales!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "usuarios";

						}

					});
				

				</script>';

			}


		}


	}

	/*=============================================
	REGISTRO DE USUARIO
	=============================================*/

	static public function ctrCrearUsuario(){

		if(isset($_POST["nuevoUsuario"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["nuevoNombre"]) &&
			   preg_match('/^[a-zA-Z0-9]+$/', $_POST["nuevoUsuario"]) &&
			   preg_match('/^[a-zA-Z0-9]+$/', $_POST["nuevoPassword"])){

			   	/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";
				
				$tabla = "usuarios";

				$encriptar = crypt($_POST["nuevoPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

				$datos = array("nombre" => $_POST["nuevoNombre"],
							   "apellido" => $_POST["nuevoApellido"],
					           "usuario" => $_POST["nuevoUsuario"],
					           "password" => $encriptar,
					           "perfil" => $_POST["nuevoPerfil"],
					           "materia" => $_POST["nuevoCursoMateria"],
					           "horario" => $_POST["nuevoHorario"],
					           "estado" => 1,
					           "foto"=>$ruta);

				$respuesta = ModeloUsuarios::mdlIngresarUsuario($tabla, $datos);
			
				if($respuesta == "ok"){

					echo '<script>

					swal({

						type: "success",
						title: "¡El usuario ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "usuarios";

						}

					});
				

					</script>';


				}else{
					echo '<script>

					swal({

						type: "success",
						title: "¡El usuario NO ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "usuarios";

						}

					});
				

					</script>';

				}	


			}else{

				echo '<script>

					swal({

						type: "error",
						title: "¡El usuario no puede ir vacío o llevar caracteres especiales!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "usuarios";

						}

					});
				

				</script>';

			}


		}


	}

	/*=============================================
	MOSTRAR USUARIO
	=============================================*/

	static public function ctrMostrarUsuarios($item, $valor){

		$tabla = "usuarios";

		$respuesta = ModeloUsuarios::MdlMostrarUsuarios($tabla, $item, $valor);

		return $respuesta;
	}

	/*=============================================
	EDITAR USUARIO
	=============================================*/

	static public function ctrEditarUsuario(){

		if(isset($_POST["editarId"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarNombre"])){

				$ruta = "";

				$tabla = "usuarios";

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

										window.location = "usuarios";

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
							   "usuario" => $_POST["editarUsuario"],
							   "password" => $encriptar,
							   "foto" => $ruta);

				$respuesta = ModeloUsuarios::mdlEditarUsuario($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El usuario ha sido editado correctamente",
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
						  title: "El usuario NO ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									window.location = "usuarios";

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

							window.location = "usuarios";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	EDITAR USUARIO1
	=============================================*/

	static public function ctrEditarUsuario1(){

		if(isset($_POST["editarId1"])){
				$Perfil='';
				if (isset($_POST['Perfil'])){
					$Perfil = implode(' ',$_POST['Perfil']);
				}

				$tabla = "usuarios";

				$datos = array("id" => $_POST["editarId1"],
							   "perfil" => $_POST["editarPerfil"],
							   "materia" => $_POST["editarMateria"],
					           "horario" => $_POST["editarHorario"],
					       		"perfil1" => $Perfil);

				$respuesta = ModeloUsuarios::mdlEditarUsuario1($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El usuario ha sido editado correctamente",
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
						  title: "El usuario NO ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									window.location = "usuarios";

									}
								})

					</script>';

				}


		}

	}

	/*=============================================
	EDITAR USUARIO2
	=============================================*/

	static public function ctrEditarUsuario2(){

		if(isset($_POST["editarId2"])){

				$tabla = "usuarios";

				$datos = array("id" => $_POST["editarId2"],
							   "ciclo" => $_POST["editarCiclo"],
					           "valor" => $_POST["editarValor"],
					       		"motivo" => $_POST["editarObs"]);

				$respuesta = ModeloUsuarios::mdlEditarUsuario2($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El usuario ha sido editado correctamente",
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
						  title: "El usuario NO ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									window.location = "usuarios";

									}
								})

					</script>';

				}


		}

	}

	/*=============================================
	EDITAR USUARIO
	=============================================*/

	static public function ctrEditarUsuariom(){

		if(isset($_POST["editarUsuario"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarNombrem"])){

				/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";


				$tabla = "usuarios";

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

										window.location = "usuarios";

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
							   "usuario" => $_POST["editarUsuario"],
							   "password" => $encriptar,
							   "perfil" => $_POST["editarPerfil"],
							   "materia" => $_POST["editarMateria"],
					           "horario" => $_POST["editarHorario"],
					           "ciclo" => $_POST["editarCiclo"],
					           "valor" => $_POST["editarValor"],
							   "foto" => $ruta);

				$respuesta = ModeloUsuarios::mdlEditarUsuario($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El usuario ha sido editado correctamente",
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
						  title: "El usuario NO ha sido editado correctamente",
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
	EDITAR USUARIOMATERIA
	=============================================*/

	static public function ctrEditarUsuarioMateria(){

		if(isset($_POST["editarId"])){

				$tabla = "usuarios";

				$datos = array("id" => $_POST["editarId"],
							   "materia" => $_POST["editarMateria"]);

				$respuesta = ModeloUsuarios::mdlEditarUsuarioMateria($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El usuario ha sido editado correctamente",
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
						  title: "El usuario NO ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									window.location = "usuarios";

									}
								})

					</script>';

				}


		}

	}


	/*=============================================
	BORRAR USUARIO
	=============================================*/

	static public function ctrBorrarUsuario(){

		if(isset($_GET["idUsuario"])){

			$tabla ="usuarios";
			$datos = $_GET["idUsuario"];

			if($_GET["fotoUsuario"] != ""){

				unlink($_GET["fotoUsuario"]);
				rmdir('vistas/img/usuarios/'.$_GET["usuario"]);

			}

			$respuesta = ModeloUsuarios::mdlBorrarUsuario($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

				swal({
					  type: "success",
					  title: "El usuario ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar",
					  closeOnConfirm: false
					  }).then(function(result) {
								if (result.value) {

								window.location = "usuarios";

								}
							})

				</script>';

			}		

		}

	}


}
	


