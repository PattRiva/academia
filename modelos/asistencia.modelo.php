<?php

require_once "conexion.php";

class ModeloAsistencia{

	/*=============================================
	REGISTRO DE VENTA
	=============================================*/

	static public function mdlIngresarAsistencia($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario,fecha, hora, ciclo, material, escaner, carpeta, obs, registro, tipo) VALUES (:usuario,now(), now(), :ciclo, :material, :escaner, :carpeta, :obs, :reg, :tipo)");

		$stmt->bindParam(":usuario", $datos["idqr"], PDO::PARAM_STR);
		$stmt->bindParam(":ciclo", $datos["ciclo"], PDO::PARAM_STR);
		$stmt->bindParam(":reg", $datos["reg"], PDO::PARAM_STR);
		$stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
		$stmt->bindParam(":material", $datos["material"], PDO::PARAM_STR);
		$stmt->bindParam(":escaner", $datos["escaner"], PDO::PARAM_STR);
		$stmt->bindParam(":carpeta", $datos["carpeta"], PDO::PARAM_STR);
		$stmt->bindParam(":obs", $datos["obs"], PDO::PARAM_STR);
		


		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		
		}

		$stmt->close();
		$stmt = null;

	}

	/*=============================================
	MOSTRAR ASISTENCIA
	=============================================*/

	static public function mdlMostrarAsistencia($tabla, $item, $valor){

		if($item != null){

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");

			$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

			$stmt -> execute();

			return $stmt -> fetch();

		}else{

			$stmt = Conexion::conectar()->prepare("SELECT asistencia.* , p1.nombre as nombre, p1.apellido as apellido,
																		p2.nombre as nombre1, p2.apellido as apellido1
													FROM asistencia
													INNER JOIN personas p1 ON asistencia.usuario=p1.RollId 
													INNER JOIN personas p2 ON asistencia.registro=p2.RollId 
													where asistencia.usuario !=''   order by asistencia.hora desc ");

			$stmt -> execute();

			return $stmt -> fetchAll();

		}

		$stmt -> close();

		$stmt = null;

	}

}