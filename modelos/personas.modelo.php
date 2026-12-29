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
	Verificar Personas
	=============================================*/

	static public function MdlverificarPersonas($tabla, $item, $valor){


			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");

			$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

			$stmt -> execute();

			return $stmt -> fetch();

			$stmt -> close();

			$stmt = null;

	}

	/*=============================================
	EDITAR PERSONAS
	=============================================*/


	static public function mdlEditarPersonas($tabla, $datos){
	
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET id = :id, RollId = :RollId ,nombre = :nombre, apellido = :apellido, Telefono = :Telefono, Email = :Email, DOB = :DOB, sector = :sector, estadocivil = :estadocivil, Discipulado = :Discipulado, Bautizo = :Bautizo, autoriza = :autoriza, don1 = :don1, don2 = :don2, don3 = :don3 ,Iglesia = :Iglesia,encuentros = :encuentros, foto = :foto, REgDate = now(), ministerios = :ministerios WHERE id = :id");

		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_STR);
		$stmt -> bindParam(":RollId", $datos["RollId"], PDO::PARAM_STR);
		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt -> bindParam(":foto", $datos["foto"], PDO::PARAM_STR);
		$stmt -> bindParam(":RollId", $datos["RollId"], PDO::PARAM_STR);
		$stmt -> bindParam(":Telefono", $datos["Telefono"], PDO::PARAM_STR);
		$stmt -> bindParam(":Email", $datos["Email"], PDO::PARAM_STR);
		$stmt -> bindParam(":DOB", $datos["DOB"], PDO::PARAM_STR);
		$stmt -> bindParam(":sector", $datos["sector"], PDO::PARAM_STR);
		$stmt -> bindParam(":estadocivil", $datos["estadocivil"], PDO::PARAM_STR);
		$stmt -> bindParam(":Discipulado", $datos["Discipulado"], PDO::PARAM_STR);
		$stmt -> bindParam(":don1", $datos["Don1"], PDO::PARAM_STR);
		$stmt -> bindParam(":don2", $datos["Don2"], PDO::PARAM_STR);
		$stmt -> bindParam(":don3", $datos["Don3"], PDO::PARAM_STR);
		$stmt -> bindParam(":Bautizo", $datos["Bautizo"], PDO::PARAM_STR);
		$stmt -> bindParam(":autoriza", $datos["Autoriza"], PDO::PARAM_STR);
		$stmt -> bindParam(":Iglesia", $datos["Iglesia"], PDO::PARAM_STR);
		$stmt -> bindParam(":encuentros", $datos["Encuentros"], PDO::PARAM_STR); 
		$stmt -> bindParam(":ministerios", $datos["ministerios"], PDO::PARAM_STR); 

		if($stmt -> execute()){

			return "ok";
		
		}else{

			return "error";	

		}

		$stmt -> close();

		$stmt = null;

	}

/*=============================================
	EDITAR PERSONAS
	=============================================*/


	static public function mdlEditarDon($tabla, $datos){
	
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET don1 = :don1, don2 = :don2, don3 = :don3, miembro = :miembro, obs = :obs WHERE id = :id");

		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_STR);
		$stmt -> bindParam(":don1", $datos["Don1"], PDO::PARAM_STR);
		$stmt -> bindParam(":don2", $datos["Don2"], PDO::PARAM_STR);
		$stmt -> bindParam(":don3", $datos["Don3"], PDO::PARAM_STR);
		$stmt -> bindParam(":miembro", $datos["Pertenencia"], PDO::PARAM_STR);
		$stmt -> bindParam(":obs", $datos["Obs"], PDO::PARAM_STR);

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

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, apellido, RollId, Telefono, Email, DOB, sector, estadocivil, Discipulado, don1, don2,don3, Bautizo, autoriza, Iglesia, encuentros, ministerios, estado,foto,  RegDate) VALUES (:nombre, :apellido, :RollId, :Telefono, :Email, :DOB,:sector, :estadocivil, :Discipulado, :don1, :don2, :don3, :Bautizo,:autoriza, :Iglesia, :encuentros, :ministerios, :estado, :foto,  now())");

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt->bindParam(":RollId", $datos["RollId"], PDO::PARAM_STR);
		$stmt -> bindParam(":Telefono", $datos["Telefono"], PDO::PARAM_STR);
		$stmt -> bindParam(":Email", $datos["Email"], PDO::PARAM_STR);
		$stmt -> bindParam(":DOB", $datos["DOB"], PDO::PARAM_STR);
		$stmt -> bindParam(":sector", $datos["sector"], PDO::PARAM_STR);
		$stmt -> bindParam(":estadocivil", $datos["estadocivil"], PDO::PARAM_STR);
		$stmt -> bindParam(":Discipulado", $datos["Discipulado"], PDO::PARAM_STR);
		$stmt -> bindParam(":don1", $datos["Don1"], PDO::PARAM_STR);
		$stmt -> bindParam(":don2", $datos["Don2"], PDO::PARAM_STR);
		$stmt -> bindParam(":don3", $datos["Don3"], PDO::PARAM_STR);
		$stmt -> bindParam(":Bautizo", $datos["Bautizo"], PDO::PARAM_STR);
		$stmt -> bindParam(":autoriza", $datos["Autoriza"], PDO::PARAM_STR);
		$stmt -> bindParam(":Iglesia", $datos["Iglesia"], PDO::PARAM_STR);
		$stmt -> bindParam(":encuentros", $datos["Encuentros"], PDO::PARAM_STR);
		$stmt -> bindParam(":ministerios", $datos["ministerios"], PDO::PARAM_STR);
		$stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
		$stmt->bindParam(":foto", $datos["foto"], PDO::PARAM_STR);



		if($stmt->execute()){

			return "ok";	

		}else{

			return "error";
		
		}

		$stmt->close();
		
		$stmt = null;

	}

	/*=============================================
	BORRAR USUARIO
	=============================================*/

	static public function mdlBorrarPersonas($tabla, $datos){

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


