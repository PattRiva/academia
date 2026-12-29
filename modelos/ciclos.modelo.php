<?php

require_once "conexion.php";

class ModeloCiclos{

	/*=============================================
	MOSTRAR Ciclos
	=============================================*/

	static public function mdlMostrarCiclos($tabla, $item, $valor){

		if($item != null){

			
			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");

			$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

			$stmt -> execute();

				return $stmt -> fetch();

		}else{

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");

			$stmt -> execute();

			return $stmt -> fetchAll();

		}
		

		$stmt -> close();

		$stmt = null;

	}

	/*=============================================
	REGISTRO DE CICLO
	=============================================*/

	static public function mdlIngresarCiclo($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(ciclo, fechami, fechamf, fechadi, fechadf, feriadod1, feriadod2, feriadod3, feriadom1, feriadom2, feriadom3, estado, inscripcion) VALUES (:ciclo, :fechami, :fechamf, :fechadi, :fechadf, :feriadod1, :feriadod2, :feriadod3, :feriadom1, :feriadom2, :feriadom3, :estado, :inscripcion)");

		$stmt->bindParam(":ciclo", 	 $datos["ciclo"], PDO::PARAM_STR);
		$stmt->bindParam(":fechami", $datos["fechami"], PDO::PARAM_STR);
		$stmt->bindParam(":fechamf", $datos["fechamf"], PDO::PARAM_STR);
		$stmt->bindParam(":fechadi", $datos["fechadi"], PDO::PARAM_STR);
		$stmt->bindParam(":fechadf", $datos["fechadf"], PDO::PARAM_STR);
		$stmt->bindParam(":estado",  $datos["estado"], PDO::PARAM_STR);
		$stmt->bindParam(":inscripcion",  $datos["inscripcion"], PDO::PARAM_STR);

		$stmt->bindParam(":feriadod1", $datos["feriadod1"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadod2", $datos["feriadod2"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadod3", $datos["feriadod3"], PDO::PARAM_STR);

		$stmt->bindParam(":feriadom1", $datos["feriadom1"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadom2", $datos["feriadom2"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadom3", $datos["feriadom3"], PDO::PARAM_STR);


		if($stmt->execute()){

			return "ok";	

		}else{

			return "error";
		
		}

		$stmt->close();
		
		$stmt = null;

	}

	/*=============================================
	EDITAR CICLO
	=============================================*/

	static public function mdlEditarCiclo($tabla, $datos){
	
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET ciclo = :ciclo, fechami = :fechami, fechamf = :fechamf, fechadi = :fechadi, fechadf = :fechadf, feriadod1 = :feriadod1, feriadod2 = :feriadod2, feriadod3 = :feriadod3, feriadom1 = :feriadom1, feriadom2 = :feriadom2, feriadom3 = :feriadom3 WHERE id = :id");

		$stmt->bindParam(":ciclo", 	 $datos["ciclo"], PDO::PARAM_STR);
		$stmt->bindParam(":fechami", $datos["fechami"], PDO::PARAM_STR);
		$stmt->bindParam(":fechamf", $datos["fechamf"], PDO::PARAM_STR);
		$stmt->bindParam(":fechadi", $datos["fechadi"], PDO::PARAM_STR);
		$stmt->bindParam(":fechadf", $datos["fechadf"], PDO::PARAM_STR);

		$stmt->bindParam(":feriadod1", $datos["feriadod1"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadod2", $datos["feriadod2"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadod3", $datos["feriadod3"], PDO::PARAM_STR);

		$stmt->bindParam(":feriadom1", $datos["feriadom1"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadom2", $datos["feriadom2"], PDO::PARAM_STR);
		$stmt->bindParam(":feriadom3", $datos["feriadom3"], PDO::PARAM_STR);

		$stmt->bindParam(":id", 	 $datos["id"], PDO::PARAM_INT);

		if($stmt -> execute()){

			return "ok";
		
		}else{

			return "error";	

		}

		$stmt -> close();

		$stmt = null;

	}

	/*=============================================
	ACTUALIZAR CICLO
	=============================================*/

	static public function mdlActualizarCiclo($tabla, $item1, $valor1, $item2, $valor2){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET $item1 = :$item1 WHERE $item2 = :$item2");

		$stmt -> bindParam(":".$item1, $valor1, PDO::PARAM_STR);
		$stmt -> bindParam(":".$item2, $valor2, PDO::PARAM_STR);

		if($stmt -> execute()){

			return "ok";
		
		}else{

			return "error";	

		}

		$stmt -> close();

		$stmt = null;

	}

	/*=============================================
	BORRAR CICLO
	=============================================*/

	static public function mdlBorrarCiclo($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id = :id");

		$stmt -> bindParam(":id", $datos, PDO::PARAM_INT);

		if($stmt -> execute()){

			return "ok";
		
		}else{

			return "error";	

		}

		$stmt -> close();

		$stmt = null;


	}

}