<?php

require_once "controlador/personas.controlador.php";
require_once "modelo/personas.modelo.php";

	/*=============================================
				VALIDAR IMAGEN
	=============================================*/

	$servicio='';
	if (isset($_POST['servicio_obra'])){
		$servicio = implode(' ',$_POST['servicio_obra']);
	}
	$tabla = "personas";
	$datos = array(	"id" => $_POST['id'],
					"nombre" => strtoupper($_POST['nombres']),
					"apellido" => strtoupper($_POST['apellidos']),
					"ced" => $_POST['numCed'],
					"fn" => $_POST['fechaNac'],
					"phone" => $_POST['phone'],
					"email" => $_POST['email'],
					"dir" => $_POST['dir'],
					"part" => $_POST['participar'],
					"comunicar" => $_POST['comunicar'],
					"aut" => 'Si',
					"sede" => 'A',
					"servicio" => $servicio,
					"estado" => 1);


if ($_POST['id'] != ''){

	$respuesta=ModeloPersonas::mdlEditarPersonas($tabla, $datos);

	if($respuesta == "ok"){
		echo'<script>
			alert("Su Perfil ha sido Actualizado correctamente");
			window.location = "index.php";
		</script>';
	}else{
		echo'<script>
				alert("Su Perfil NO ha sido Actualizado");
				window.location = "index.php";
			</script>';
		}

}else{

	$respuesta=ModeloPersonas::mdlIngresarPersonas($tabla, $datos);

	if($respuesta == "ok"){
		echo'<script>
			alert("Su Perfil ha sido Ingresado correctamente");
			window.location = "index.php";
		</script>';
	}else{
		echo'<script>
				alert("Su Perfil NO ha sido Ingresado");
				window.location = "index.php";
			</script>';
		}


}

?>