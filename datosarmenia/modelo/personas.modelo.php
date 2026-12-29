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
	
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  RollId = :RollId ,nombre = :nombre, apellido = :apellido, Telefono = :Telefono,  DOB = :DOB, Email = :email, sector = :sector, autoriza = :autoriza, sede = :sede, part = :part, comunicar = :comunicar, servir = :servicio, REgDate = now() WHERE id = :id");

		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_STR);
		$stmt -> bindParam(":RollId", $datos["ced"], PDO::PARAM_STR);
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt -> bindParam(":Telefono", $datos["phone"], PDO::PARAM_STR);
		$stmt -> bindParam(":DOB", $datos["fn"], PDO::PARAM_STR);
		$stmt -> bindParam(":autoriza", $datos["aut"], PDO::PARAM_STR);
		$stmt -> bindParam(":email", $datos["email"], PDO::PARAM_STR);
		$stmt -> bindParam(":sector", $datos["dir"], PDO::PARAM_STR);
		$stmt -> bindParam(":part", $datos["part"], PDO::PARAM_STR);
		$stmt -> bindParam(":comunicar", $datos["comunicar"], PDO::PARAM_STR);
		$stmt -> bindParam(":servicio", $datos["servicio"], PDO::PARAM_STR);
		$stmt -> bindParam(":sede", $datos["sede"], PDO::PARAM_STR);
 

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

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, apellido, RollId, estado, Telefono, Email, DOB, sector, autoriza, sede, part, comunicar, servir, RegDate) VALUES (:nombre, :apellido, :RollId, :estado, :Telefono, :Email, :DOB,:sector, :autoriza, :sede, :part, :comunicar, :servicio, now())");

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt->bindParam(":RollId", $datos["ced"], PDO::PARAM_STR);
		$stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
		$stmt -> bindParam(":Telefono", $datos["phone"], PDO::PARAM_STR);
		$stmt -> bindParam(":Email", $datos["email"], PDO::PARAM_STR);
		$stmt -> bindParam(":DOB", $datos["fn"], PDO::PARAM_STR);
		$stmt -> bindParam(":sector", $datos["dir"], PDO::PARAM_STR);
		$stmt -> bindParam(":autoriza", $datos["aut"], PDO::PARAM_STR);
		$stmt -> bindParam(":part", $datos["part"], PDO::PARAM_STR);
		$stmt -> bindParam(":comunicar", $datos["comunicar"], PDO::PARAM_STR);
		$stmt -> bindParam(":servicio", $datos["servicio"], PDO::PARAM_STR);
		$stmt -> bindParam(":sede", $datos["sede"], PDO::PARAM_STR);



		if($stmt->execute()){

			return "ok";	

		}else{

			return "error";
		
		}

		$stmt->close();
		
		$stmt = null;

	}

}


