<?php

require_once "conexion.php";

class ModeloCursos{

	/*=============================================
	MOSTRAR USUARIOS
	=============================================*/

	static public function mdlMostrarCursos($tabla, $item, $valor, $item1, $valor1, $orden){

		if($item != null){

			if($item == "materia"){

				if ($valor1 != null){

					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item and $item1 = :$item1 ORDER BY $orden ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt -> bindParam(":".$item1, $valor1, PDO::PARAM_STR);

				} else{
					
					switch ($valor) {
					    case "Viviendo en Plenitud":
					        $num=1;
					        break;
					    case "Doctrina 1":
					        $num=2;
					        break;
					    case "Doctrina 2":
					        $num=2;
					        break;
					    case "Discipulado":
					        $num=2;
					        break;
					    case "Etica Cristiana":
					        $num=2;
					        break;
					    case "FLET 1":
					        $num=3;
					        break;
					    case "FLET 2":
					        $num=3;
					        break;
					    case "FLET 3":
					        $num=3;
					        break;
					    case "FLET 4":
					        $num=3;
					        break;
					    case "FLET 5":
					        $num=3;
					        break;
					    case "FLET 6":
					        $num=4;
					        break;
					    case "Graduado":
					        $num=4;
					        break;
					    default:
					       $num=0;
					}

					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE ($item = :$item or (optativos <= :$num and optativos <> 0)) and estado=1 ORDER BY $orden ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt -> bindParam(":".$num, $num, PDO::PARAM_INT);


				}


				$stmt -> execute();
				if ($item1 == 1){
					return $stmt -> fetch();
				}else{
					return $stmt -> fetchAll();
				}
				

			}else{

			if($item == 'grupo'){
				$stmt = Conexion::conectar()->prepare("Select DISTINCT materia, sum(if(horario='Domingo 07:50 a 09:00',inscritos,null)) as Dom8,sum(if(horario='Domingo 09:20 a 10:30',inscritos,null)) as Dom9, sum(if(horario='Domingo 11:00 a 12:10',inscritos,null)) as Dom11 ,sum(if(horario='Domingo 11:00 a 12:10 (Sólo Jóvenes)',inscritos,null)) as Dom11j,
					sum(if(horario='Domingo 12:40 a 13:50',inscritos,null)) as Dom12, sum(if(horario='Miercoles 10:00 a 11:20',inscritos,null)) as Mie10,sum(if(horario='Miercoles 19:00 a 20:20',inscritos,null)) as Mie19,sum(if(horario='Jueves 19:00 a 20:20',inscritos,null)) as Juev19 from cursos GROUP by materia;");
				$stmt -> execute();
				return $stmt -> fetchall();

			}else{

				if($item == 'grupows'){

					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE CONCAT(materia,' ', horario,' ', paralelo) = :$item ;");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();

				}else{

					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item  ORDER BY $orden ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();

				}


			}

		}

		}else{
			if($item1 != null){
				$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item1 = :$item1 ORDER BY $orden ASC");
				$stmt -> bindParam(":".$item1, $valor1, PDO::PARAM_STR);
			}else{
				$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY $orden ASC");
			}

			$stmt -> execute();

			return $stmt -> fetchAll();

		}
		

		$stmt -> close();

		$stmt = null;

	}

	/*=============================================
	REGISTRO DE USUARIO
	=============================================*/

	static public function mdlIngresarCurso($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(materia, horario, paralelo, profesor, coordinador, grupows, valor, orden, estado) VALUES (:materia, :horario, :paralelo, :profesor,:coordinador, :grupows, :valor, :orden, :estado)");

		$stmt->bindParam(":materia", $datos["materia"], PDO::PARAM_STR);
		$stmt->bindParam(":horario", $datos["horario"], PDO::PARAM_STR);
		$stmt->bindParam(":paralelo", $datos["paralelo"], PDO::PARAM_STR);
		$stmt->bindParam(":grupows", $datos["grupows"], PDO::PARAM_STR);
		$stmt->bindParam(":profesor", $datos["profesor"], PDO::PARAM_STR);
		$stmt->bindParam(":coordinador", $datos["coordinador"], PDO::PARAM_STR);
		$stmt->bindParam(":valor", $datos["valor"], PDO::PARAM_INT);
		$stmt->bindParam(":orden", $datos["orden"], PDO::PARAM_STR);
		$stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);


		if($stmt->execute()){

			return "ok";	

		}else{

			return "error";
		
		}

		$stmt->close();
		
		$stmt = null;

	}

	/*=============================================
	EDITAR USUARIO
	=============================================*/

	static public function mdlEditarCurso($tabla, $datos){
	
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET materia = :materia, horario= :horario, profesor = :profesor, coordinador = :coordinador, grupows=:grupows, valor= :valor, orden = :orden, optativos = :optativos WHERE id = :id");

		$stmt->bindParam(":materia", $datos["materia"], PDO::PARAM_STR);
		$stmt->bindParam(":horario", $datos["horario"], PDO::PARAM_STR);
		$stmt->bindParam(":profesor", $datos["profesor"], PDO::PARAM_STR);
		$stmt->bindParam(":coordinador", $datos["coordinador"], PDO::PARAM_STR);
		$stmt->bindParam(":grupows", $datos["grupows"], PDO::PARAM_STR);
		$stmt->bindParam(":valor", $datos["valor"], PDO::PARAM_INT);
		$stmt->bindParam(":orden", $datos["orden"], PDO::PARAM_STR);
		$stmt->bindParam(":optativos", $datos["optativos"], PDO::PARAM_INT);
		$stmt->bindParam(":id", $datos["id"], PDO::PARAM_STR);

		if($stmt -> execute()){

			return "ok";
		
		}else{

			return "error";	

		}

		$stmt -> close();

		$stmt = null;

	}

	/*=============================================
	ACTUALIZAR USUARIO
	=============================================*/

	static public function mdlActualizarCurso($tabla, $item1, $valor1, $item2, $valor2){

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
	BORRAR USUARIO
	=============================================*/

	static public function mdlBorrarCurso($tabla, $datos){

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