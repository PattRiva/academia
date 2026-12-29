<?php

require_once "controlador/personas.controlador.php";
require_once "modelo/personas.modelo.php";


	/*=============================================
				VALIDAR IMAGEN
	=============================================*/

	$ruta =$_POST["fotoActual"];
	if(isset($_FILES["editarFoto"]["tmp_name"]) && !empty($_FILES["editarFoto"]["tmp_name"])){
		list($ancho, $alto) = getimagesize($_FILES["editarFoto"]["tmp_name"]);
		$nuevoAncho = 500;
		$nuevoAlto = 500;
		/*=============================================
		CREAMOS EL DIRECTORIO DONDE VAMOS A GUARDAR LA FOTO DEL USUARIO
		=============================================*/
		$directorio = "../vistas/img/usuarios/".$_POST["numCed"];

			mkdir($directorio, 0755);

		/*=============================================
		DE ACUERDO AL TIPO DE IMAGEN APLICAMOS LAS FUNCIONES POR DEFECTO DE PHP
		=============================================*/
		if($_FILES["editarFoto"]["type"] == "image/jpeg"){
			/*=============================================
			GUARDAMOS LA IMAGEN EN EL DIRECTORIO
			=============================================*/
			$aleatorio = mt_rand(100,999);
			$ruta = "../vistas/img/usuarios/".$_POST["numCed"]."/".$aleatorio.".jpg";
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
			$ruta = "../vistas/img/usuarios/".$_POST["numCed"]."/".$aleatorio.".png";
			$origen = imagecreatefrompng($_FILES["editarFoto"]["tmp_name"]);						
			$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
			imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
			imagepng($destino, $ruta);
		}
	}

	$ruta=substr($ruta,3);
	$encuentros='';
	if (isset($_POST['encuentros'])){
		$encuentros = implode(' ',$_POST['encuentros']);
	}

	$minis='';
	if (isset($_POST['minis'])){
		$minis = implode(', ',$_POST['minis']);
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
					"ecivil" => $_POST['ecivil'],
					"aut" => 'Si',
					"estado" => 1,
					"iglesia" => $_POST['iglesia'],
					"disc" => $_POST['disc'],
					"minis" => $minis,
					"foto" => $ruta,
					"encuentros" => $encuentros,
					"bautizo" => $_POST['bautizo']);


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