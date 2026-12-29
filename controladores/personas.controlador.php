<?php

class ControladorPersonas{

	/*=============================================
	REGISTRO DE USUARIO
	=============================================*/

	static public function ctrCrearPersonas(){

		if(isset($_POST["nuevoid"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ. ]+$/', $_POST["nuevoNombre"]) &&
			   preg_match('/^[a-zA-Z0-9]+$/', $_POST["nuevoid"])){

			   	/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";

				if(isset($_FILES["nuevaFoto"]["tmp_name"])){

					list($ancho, $alto) = getimagesize($_FILES["nuevaFoto"]["tmp_name"]);

					$nuevoAncho = 500;
					$nuevoAlto = 500;

					/*=============================================
					CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL USUARIO
					=============================================*/

					$directorio = "vistas/img/usuarios/".$_POST["nuevoid"];

					mkdir($directorio, 0755);

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["nuevaFoto"]["type"] == "image/jpeg"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$aleatorio = mt_rand(100,999);

						$ruta = "vistas/img/usuarios/".$_POST["nuevoid"]."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["nuevaFoto"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $ruta);

					}

					if($_FILES["nuevaFoto"]["type"] == "image/png"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$aleatorio = mt_rand(100,999);

						$ruta = "vistas/img/usuarios/".$_POST["nuevoid"]."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["nuevaFoto"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagepng($destino, $ruta);

					}

				}

				$encuentros='';
				if (isset($_POST['Encuentros'])){
					$encuentros = implode(' ',$_POST['Encuentros']);

				}
				if (isset($_POST['nuevoMinisterio'])){
					$ministerios = implode(', ',$_POST['nuevoMinisterio']);
				}


				$tabla = "personas";

				$datos = array("nombre" => $_POST["nuevoNombre"],
							   "apellido" => $_POST["nuevoApellido"],
							   "RollId" => $_POST["nuevoid"],
							   "Telefono" => $_POST["nuevocel"],
							   "Email" => $_POST["nuevoemail"],
							   "DOB" => $_POST["nuevofechanacimiento"],
							   "sector" => $_POST["nuevoSector"],
							   "estadocivil" => $_POST["nuevoestadocivil"],
							   "Discipulado" => $_POST["nuevodiscipulado"],
							   "Don1" => $_POST["nuevoDon1"],
							   "Don2" => $_POST["nuevoDon2"],
							   "Don3" => $_POST["nuevoDon3"],
							   "Bautizo" => $_POST["nuevobautizo"],
							   "Autoriza" => $_POST["nuevoAutorizacion"],
							   "Iglesia" => $_POST["nuevoiglesia"],
							   "Encuentros" => $encuentros,
							   "ministerios" => $ministerios,
							   "estado" => "1",
							   "foto" => $ruta);

				$respuesta = ModeloPersonas::mdlIngresarPersonas($tabla, $datos);
			
				if($respuesta == "ok"){

					echo '<script>

					swal({

						type: "success",
						title: "¡El usuario ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "perfil";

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
						
							window.location = "perfil";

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
						
							window.location = "perfil";

						}

					});
				

				</script>';

			}


		}


	}

	/*=============================================
	MOSTRAR PERSONAS
	=============================================*/

	static public function ctrMostrarPersonas($item, $valor){

		$tabla = "personas";

		$respuesta = ModeloPersonas::MdlMostrarPersonas($tabla, $item, $valor);
	

		return $respuesta;
	}

	/*=============================================
	EDITAR PERSONAS
	=============================================*/

	static public function ctrEditarPersonas(){

		if(isset($_POST["editarid"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ. ]+$/', $_POST["editarNombre"])){

				/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = $_POST["fotoActual"];

				if(isset($_FILES["editarFoto"]["tmp_name"]) && !empty($_FILES["editarFoto"]["tmp_name"])){

					list($ancho, $alto) = getimagesize($_FILES["editarFoto"]["tmp_name"]);

					$nuevoAncho = 500;
					$nuevoAlto = 500;

					/*=============================================
					CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL USUARIO
					=============================================*/

					$directorio = "vistas/img/usuarios/".$_POST["editarid"];

					/*=============================================
					PRIMERO PREGUNTAMOS SI EXISTE OTRA IMAGEN EN LA BD
					=============================================*/

					if(!empty($_POST["fotoActual"])){

						unlink($_POST["fotoActual"]);

					}else{

						mkdir($directorio, 0755);

					}	

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["editarFoto"]["type"] == "image/jpeg"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$aleatorio = mt_rand(100,999);

						$ruta = "vistas/img/usuarios/".$_POST["editarid"]."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["editarFoto"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $ruta);

					}

					if($_FILES["editarFoto"]["type"] == "image/png"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$aleatorio = mt_rand(100,999);

						$ruta = "vistas/img/usuarios/".$_POST["editarid"]."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["editarFoto"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagepng($destino, $ruta);

					}

				}
				$encuentros='';
				if (isset($_POST['Encuentros'])){
					$encuentros = implode(', ',$_POST['Encuentros']);

				}
				if (isset($_POST['editarMinisterio'])){
					$ministerios = implode(', ',$_POST['editarMinisterio']);
				}

				$tabla = "personas";

				$datos = array("id" => $_POST["editarid1"],
							   "nombre" => $_POST["editarNombre"],
							   "apellido" => $_POST["editarApellido"],
							   "RollId" => $_POST["editarid"],
							   "Telefono" => $_POST["editarcel"],
							   "Email" => $_POST["editaremail"],
							   "DOB" => $_POST["editarfechanacimiento"],
							   "sector" => $_POST["editarSector"],
							   "estadocivil" => $_POST["editarestadocivil"],
							   "Discipulado" => $_POST["editardiscipulado"],
							   "Don1" => $_POST["editarDon1"],
							   "Don2" => $_POST["editarDon2"],
							   "Don3" => $_POST["editarDon3"],
							   "Bautizo" => $_POST["editarbautizo"],
							   "Autoriza" => $_POST["editarAutorizacion"],
							   "Iglesia" => $_POST["editariglesia"],
							   "Encuentros" => $encuentros,
							   "ministerios" => $ministerios,
							   "foto" => $ruta);

				$respuesta = ModeloPersonas::mdlEditarPersonas($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "El usuario ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

									window.location = "perfil";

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

									window.location = "perfil";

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

							window.location = "perfil";

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	EDITAR DONES
	=============================================*/

	static public function ctrEditarDon(){

		if(isset($_POST["editarid"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarNombre"])){

				$tabla = "personas";

				$datos = array("id" => $_POST["editarid1"],
							   "nombre" => $_POST["editarNombre"],
							   "apellido" => $_POST["editarApellido"],
							   "RollId" => $_POST["editarid"],
							   
							   "Don1" => $_POST["editarDon1"],
							   "Don2" => $_POST["editarDon2"],
							   "Don3" => $_POST["editarDon3"],

								"Pertenencia" => $_POST["editarPertenencia"],
								"Obs" => $_POST["editarObs"]);

				$respuesta = ModeloPersonas::mdlEditarDon($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "Datos del usuario han sido editado correctamente",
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
						  title: "Datos del usuario NO ha sido editado correctamente",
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
	EDITAR DONES
	=============================================*/

	static public function ctrEditarDon1(){

		if(isset($_POST["editarid"])){

			if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editarNombre"])){

				$tabla = "personas";

				$datos = array("id" => $_POST["editarid1"],
							   "nombre" => $_POST["editarNombre"],
							   "apellido" => $_POST["editarApellido"],
							   "RollId" => $_POST["editarid"],
							   
							   "Don1" => $_POST["editarDon1"],
							   "Don2" => $_POST["editarDon2"],
							   "Don3" => $_POST["editarDon3"],

								"Pertenencia" => $_POST["editarPertenencia"],
								"Obs" => $_POST["editarObs"]);

				$respuesta = ModeloPersonas::mdlEditarDon($tabla, $datos);

				if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "Datos del usuario han sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
									if (result.value) {

										window.location = "dones";

									}
								})

					</script>';

				}else{

					echo'<script>

					swal({
						  type: "success",
						  title: "Datos del usuario NO ha sido editado correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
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
						  title: "¡El nombre no puede ir vacío o llevar caracteres especiales!",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result) {
							if (result.value) {
								window.location = "dones";
							

							}
						})

			  	</script>';

			}

		}

	}

	/*=============================================
	BORRAR USUARIO
	=============================================*/

	static public function ctrBorrarPersonas(){

		if(isset($_GET["idUsuario"])){

			$tabla = "personas";
			$datos = $_GET["idUsuario"];

			if($_GET["fotoUsuario"] != ""){

				unlink($_GET["fotoUsuario"]);
				rmdir('vistas/img/usuarios/'.$_GET["usuario"]);

			}

			$respuesta = ModeloPersonas::mdlBorrarPersonas($tabla, $datos);

			if($respuesta == "ok"){

				echo'<script>

				swal({
					  type: "success",
					  title: "La Persona ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar",
					  closeOnConfirm: false
					  }).then(function(result) {
								if (result.value) {

								window.location = "perfil";

								}
							})

				</script>';

			}else{

				echo'<script>

				swal({
					  type: "success",
					  title: "La Persona NO ha sido borrado correctamente",
					  showConfirmButton: true,
					  confirmButtonText: "Cerrar",
					  closeOnConfirm: false
					  }).then(function(result) {
								if (result.value) {

								window.location = "perfil";

								}
							})

				</script>';

			}		

		}

	}

	/*=============================================
	REGISTRO LOGIN DE USUARIO
	=============================================*/

	static public function ctrRegistroPersonas(){

		if(isset($_POST["nuevoUsuario"])){

			if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["nuevoUsuario"])){

			   	/*=============================================
				VALIDAR IMAGEN
				=============================================*/

				$ruta = "";

				if(isset($_FILES["nuevaFoto"]["tmp_name"])){

					list($ancho, $alto) = getimagesize($_FILES["nuevaFoto"]["tmp_name"]);

					$nuevoAncho = 500;
					$nuevoAlto = 500;

					/*=============================================
					CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL USUARIO
					=============================================*/

					$directorio = "vistas/img/usuarios/".$_POST["nuevoUsuario"];

					mkdir($directorio, 0755);

					/*=============================================
					DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
					=============================================*/

					if($_FILES["nuevaFoto"]["type"] == "image/jpeg"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$aleatorio = mt_rand(100,999);

						$ruta = "vistas/img/usuarios/".$_POST["nuevoUsuario"]."/".$aleatorio.".jpg";

						$origen = imagecreatefromjpeg($_FILES["nuevaFoto"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagejpeg($destino, $ruta);

					}

					if($_FILES["nuevaFoto"]["type"] == "image/png"){

						/*=============================================
						GUARDAMOS LA IMAGEN EN EL DIRECTORIO
						=============================================*/

						$aleatorio = mt_rand(100,999);

						$ruta = "vistas/img/usuarios/".$_POST["nuevoUsuario"]."/".$aleatorio.".png";

						$origen = imagecreatefrompng($_FILES["nuevaFoto"]["tmp_name"]);						

						$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

						imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

						imagepng($destino, $ruta);

					}

				}
					
				$tabla = "personas";
				$nuevoNombre = $_POST["nuevoUsuario"];
				$estado = 1 ;

				$datos = array("usuario" => $_POST["nuevoUsuario"],
					           "foto"=>$ruta,
					       	   "estado"=>$estado);

				$respuesta = ModeloPersonas::mdlIngresarPersonas($tabla, $datos);

				if($respuesta == "ok"){

					echo '<script>

					swal({

						type: "success",
						title: "¡La Persona ha sido guardado correctamente!",
						showConfirmButton: true,
						confirmButtonText: "Cerrar"

					}).then(function(result){

						if(result.value){
						
							window.location = "usuarios";

						}

					});
				

					</script>';


				}	else
				{
					echo '<script>

					swal({

						type: "success",
						title: "¡Error al guardar Registro de Personas!",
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
						title: "¡La Persona no puede ir vacío o llevar caracteres especiales!",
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


}