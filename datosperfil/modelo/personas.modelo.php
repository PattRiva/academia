<?php

require_once "conexion.php";

class ModeloPersonas{

	/*=============================================
	MOSTRAR Personas
	=============================================*/

	static public function MdlMostrarPersonas($tabla, $item, $valor){

		if($item != null){

			if($item == "RollId1"){
				$item = "RollId";
				$item1 = "all";
			}else{
				$item1= "fetch";
			}
			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");

			$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

			$stmt -> execute();

			if($item1 == "all"){
				return $stmt -> fetchall();
			}else{
				return $stmt -> fetch();
			}


		}else{

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");

			$stmt -> execute();

			return $stmt -> fetchAll();

		}
		

		$stmt -> close();

		$stmt = null;

	}


	/*=============================================
	EDITAR PERSONAS
	=============================================*/


	static public function mdlEditarPersonas($tabla, $datos){
	
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  RollId = :RollId ,nombre = :nombre, apellido = :apellido, Telefono = :Telefono,  DOB = :DOB, Email = :email, foto=:foto, estadocivil=:ecivil, encuentros=:encuentros, Discipulado=:disc, ministerios=:minis, Iglesia=:iglesia, sector = :sector, bautizo = :bautizo, autoriza = :autoriza, REgDate = now() WHERE id = :id");

		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_STR);
		$stmt -> bindParam(":RollId", $datos["ced"], PDO::PARAM_STR);
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt -> bindParam(":Telefono", $datos["phone"], PDO::PARAM_STR);
		$stmt -> bindParam(":DOB", $datos["fn"], PDO::PARAM_STR);
		$stmt -> bindParam(":autoriza", $datos["aut"], PDO::PARAM_STR);
		$stmt -> bindParam(":bautizo", $datos["bautizo"], PDO::PARAM_STR);
		$stmt -> bindParam(":email", $datos["email"], PDO::PARAM_STR);
		$stmt -> bindParam(":foto", $datos["foto"], PDO::PARAM_STR);
		$stmt -> bindParam(":sector", $datos["dir"], PDO::PARAM_STR);
		$stmt -> bindParam(":ecivil", $datos["ecivil"], PDO::PARAM_STR);
		$stmt -> bindParam(":disc", $datos["disc"], PDO::PARAM_STR);
		$stmt -> bindParam(":minis", $datos["minis"], PDO::PARAM_STR);
		$stmt -> bindParam(":encuentros", $datos["encuentros"], PDO::PARAM_STR);
		$stmt -> bindParam(":iglesia", $datos["iglesia"], PDO::PARAM_STR);
 

		if($stmt -> execute()){

			return "ok";
		
		}else{

			return "error";	

		}

		$stmt -> close();

		$stmt = null;

	}


	/*=============================================
	REGISTRO DE USUARIO
	=============================================*/

	static public function mdlIngresarPersonas($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, apellido, RollId, estado,Telefono,Email,DOB,sector,estadocivil,Discipulado,Bautizo, foto, autoriza,Iglesia,encuentros,RegDate,ministerios) VALUES (:nombre, :apellido, :RollId, :estado, :Telefono, :Email, :DOB,:sector, :estadocivil, :Discipulado, :Bautizo, :foto, :autoriza, :Iglesia, :encuentros, now(),:ministerios)");

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt->bindParam(":RollId", $datos["ced"], PDO::PARAM_STR);
		$stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
		$stmt -> bindParam(":Telefono", $datos["phone"], PDO::PARAM_STR);
		$stmt -> bindParam(":Email", $datos["email"], PDO::PARAM_STR);
		$stmt -> bindParam(":foto", $datos["foto"], PDO::PARAM_STR);
		$stmt -> bindParam(":DOB", $datos["fn"], PDO::PARAM_STR);
		$stmt -> bindParam(":sector", $datos["dir"], PDO::PARAM_STR);
		$stmt -> bindParam(":estadocivil", $datos["ecivil"], PDO::PARAM_STR);
		$stmt -> bindParam(":Discipulado", $datos["disc"], PDO::PARAM_STR);
		$stmt -> bindParam(":Bautizo", $datos["bautizo"], PDO::PARAM_STR);
		$stmt -> bindParam(":autoriza", $datos["aut"], PDO::PARAM_STR);
		$stmt -> bindParam(":Iglesia", $datos["iglesia"], PDO::PARAM_STR);
		$stmt -> bindParam(":encuentros", $datos["encuentros"], PDO::PARAM_STR);
		$stmt -> bindParam(":ministerios", $datos["minis"], PDO::PARAM_STR);



		if($stmt->execute()){

			return "ok";	

		}else{

			return "error";
		
		}

		$stmt->close();
		
		$stmt = null;

	}

}


