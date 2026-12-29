<?php

require_once "conexion.php";

class ModeloVentas{

	/*=============================================
	MOSTRAR VENTAS
	=============================================*/

	static public function mdlMostrarVentas($tabla, $item, $valor,$ciclo){ 

		if($item != null){

			switch ($item) {

			    case 'productos':
			        $valor='%'.$valor.'%';
					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item like :$item and ciclo = :ciclo   ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetchAll();
			        break;
			    case 'id_cliente':
			        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item and ciclo = :ciclo ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();
			        break;
			    case 'id_cliente2':
			    	$item='id_cliente';
			        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item and ciclo = :ciclo ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetchall();
			        break;
			    case 'id_cliente1':
			    	$item='id_cliente';
			        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetchall();
			        break;

			    case 'repite':
					$item='id_cliente';
					$prod='productos';
			        $materia='%'.$ciclo.'%';

					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = $valor and $prod like '$materia'   ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt-> bindParam(":materia", $materia, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetchAll();
			        break;

			    case 'productos1':
			        $item='productos';
					$valor='%'.$valor.'%';
					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item like :$item and ciclo = :ciclo   and (Estado='APROBADO' or proximo=1 )ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetchAll();
			        break;
			    default:
			    	$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();
			}

			/* if($item == 'productos'){
				
				$valor='%'.$valor.'%';
				$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item like :$item and ciclo = :ciclo   ORDER BY id ASC");

				$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
				$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

				$stmt -> execute();

				return $stmt -> fetchAll();

			}else{
				if($item == 'id_cliente'){

					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item and ciclo = :ciclo ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();


				}else{
					if($item == 'productos1'){
						$item='productos';
						$valor='%'.$valor.'%';
						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item like :$item and ciclo = :ciclo   and (Estado='APROBADO' or proximo=1 )ORDER BY id ASC");

						$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
						$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

						$stmt -> execute();

				return $stmt -> fetchAll();


					}else{
						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item ORDER BY id ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();
					}


				}

				

			} */


		}else{

			if ($valor == 'Todos'){
				$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY codigo DESC");
				$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);
			}else{
				$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE ciclo = :ciclo ORDER BY codigo DESC");
				$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);
			}

			$stmt -> execute();

			return $stmt -> fetchAll();

		}
		
		$stmt -> close();

		$stmt = null;

	}

	/*=============================================
	REGISTRO DE VENTA
	=============================================*/

	static public function mdlIngresarVenta($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(ciclo,codigo, id_cliente, id_vendedor, productos, impuesto, neto, total, metodo_pago, obsPago, fechaPago) VALUES (:ciclo,:codigo, :id_cliente, :id_vendedor, :productos, :impuesto, :neto, :total, :metodo_pago, :obsPago, :fechaPago)");

		$stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
		$stmt->bindParam(":id_cliente", $datos["id_cliente"], PDO::PARAM_STR);
		$stmt->bindParam(":id_vendedor", $datos["id_vendedor"], PDO::PARAM_STR);
		$stmt->bindParam(":productos", $datos["productos"], PDO::PARAM_STR);
		$stmt->bindParam(":impuesto", $datos["impuesto"], PDO::PARAM_STR);
		$stmt->bindParam(":neto", $datos["neto"], PDO::PARAM_STR);
		$stmt->bindParam(":total", $datos["total"], PDO::PARAM_STR);
		$stmt->bindParam(":metodo_pago", $datos["metodo_pago"], PDO::PARAM_STR);
		$stmt->bindParam(":ciclo", $datos["ciclo"], PDO::PARAM_STR);
		$stmt->bindParam(":obsPago", $datos["obsPago"], PDO::PARAM_STR);
		$stmt->bindParam(":fechaPago", $datos["fechaPago"], PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		
		}

		$stmt->close();
		$stmt = null;

	}

	/*=============================================
	EDITAR VENTA
	=============================================*/

	static public function mdlEditarVenta($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  ciclo = :ciclo, metodo_pago = :pago, productos = :productos, maestro = :maestro WHERE id = :id");

		$stmt->bindParam(":ciclo", $datos["ciclo"], PDO::PARAM_STR);
		$stmt->bindParam(":pago", $datos["pago"], PDO::PARAM_STR);
		$stmt->bindParam(":id", $datos["id_venta"], PDO::PARAM_INT);
		$stmt->bindParam(":productos", $datos["productos"], PDO::PARAM_STR);
		$stmt->bindParam(":maestro", $datos["maestro"], PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		
		}

		$stmt->close();
		$stmt = null;

	}


	/*=============================================
	EDITAR ESTADO
	=============================================*/

	static public function mdlEditarEstado($tabla, $datos){


        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  Estado = :EE WHERE id = :codigo");

		$stmt->bindParam(":codigo", $datos["id"], PDO::PARAM_INT);
		$stmt->bindParam(":EE", $datos["Estado"], PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		
		}

		$stmt->close();
		$stmt = null;

	}



	/*=============================================
	EDITAR NOTA
	=============================================*/

	static public function mdlEditarNota($tabla, $datos){
		$ii=$datos["AA"];
		switch ($ii) {
    case "A1":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A1 = :A1, T1 = :T1 WHERE id = :codigo");
        break;
    case "A2":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A2 = :A1, T2 = :T1 WHERE id = :codigo");
        break;
    case "A3":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A3 = :A1, T3 = :T1 WHERE id = :codigo");
        break;
    case "A4":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A4 = :A1, T4 = :T1 WHERE id = :codigo");
        break;
    case "A5":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A5 = :A1, T5 = :T1 WHERE id = :codigo");
        break;
    case "A6":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A6 = :A1, T6 = :T1 WHERE id = :codigo");
        break;
    case "A7":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A7 = :A1, T7 = :T1 WHERE id = :codigo");
        break;
    case "A8":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A8 = :A1, T8 = :T1 WHERE id = :codigo");
        break;
    case "A9":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A9 = :A1, T9 = :T1 WHERE id = :codigo");
        break;
    case "A10":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A10 = :A1, T10 = :T1 WHERE id = :codigo");
        break;
    case "A11":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A11 = :A1, T11 = :T1 WHERE id = :codigo");
        break;
    case "A12":
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  A12 = :A1, T12 = :T1 WHERE id = :codigo");
        break;

			}


		$stmt->bindParam(":codigo", $datos["id"], PDO::PARAM_INT);
		$stmt->bindParam(":A1", $datos["A1"], PDO::PARAM_INT);
		$stmt->bindParam(":T1", $datos["T1"], PDO::PARAM_INT);

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		
		}

		$stmt->close();
		$stmt = null;

	}

	/*=============================================
	ELIMINAR VENTA
	=============================================*/

	static public function mdlEliminarVenta($tabla, $datos){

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

	/*=============================================
	RANGO FECHAS
	=============================================*/	

	static public function mdlRangoFechasVentas($tabla, $fechaInicial, $fechaFinal,$item,$valor){

		if ($item != null){

			if($fechaInicial == null){

						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla where $item = :valor ORDER BY id ASC");
						$stmt -> bindParam(":valor", $valor, PDO::PARAM_STR);
						$stmt -> execute();

						return $stmt -> fetchAll();	


					}else if($fechaInicial == $fechaFinal){

						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :valor and fecha like '%$fechaFinal%'");

						$stmt -> bindParam(":fecha", $fechaFinal, PDO::PARAM_STR);
						$stmt -> bindParam(":valor", $valor, PDO::PARAM_STR);

						$stmt -> execute();

						return $stmt -> fetchAll();

					}else{

						$fechaActual = new DateTime();
						$fechaActual ->add(new DateInterval("P1D"));
						$fechaActualMasUno = $fechaActual->format("Y-m-d");

						$fechaFinal2 = new DateTime($fechaFinal);
						$fechaFinal2 ->add(new DateInterval("P1D"));
						$fechaFinalMasUno = $fechaFinal2->format("Y-m-d");

						if($fechaFinalMasUno == $fechaActualMasUno){

							$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :valor and fecha BETWEEN '$fechaInicial' AND '$fechaFinalMasUno'");

						}else{


							$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :valor and fecha BETWEEN '$fechaInicial' AND '$fechaFinal'");

						}
						$stmt -> bindParam(":valor", $valor, PDO::PARAM_STR);
						$stmt -> execute();

						return $stmt -> fetchAll();

					}

		}else{

			if($fechaInicial == null){

						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY id ASC");

						$stmt -> execute();

						return $stmt -> fetchAll();	


					}else if($fechaInicial == $fechaFinal){

						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE fecha like '%$fechaFinal%'");

						$stmt -> bindParam(":fecha", $fechaFinal, PDO::PARAM_STR);

						$stmt -> execute();

						return $stmt -> fetchAll();

					}else{

						$fechaActual = new DateTime();
						$fechaActual ->add(new DateInterval("P1D"));
						$fechaActualMasUno = $fechaActual->format("Y-m-d");

						$fechaFinal2 = new DateTime($fechaFinal);
						$fechaFinal2 ->add(new DateInterval("P1D"));
						$fechaFinalMasUno = $fechaFinal2->format("Y-m-d");

						if($fechaFinalMasUno == $fechaActualMasUno){

							$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE fecha BETWEEN '$fechaInicial' AND '$fechaFinalMasUno'");

						}else{


							$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE fecha BETWEEN '$fechaInicial' AND '$fechaFinal'");

						}
					
						$stmt -> execute();

						return $stmt -> fetchAll();

					}


		}

					

	}

	/*=============================================
	SUMAR EL TOTAL DE VENTAS
	=============================================*/

	static public function mdlSumaTotalVentas($tabla,$ciclo){	

		$stmt = Conexion::conectar()->prepare("SELECT SUM(neto) as total FROM $tabla WHERE ciclo = :ciclo");
		$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);
		$stmt -> execute();

		return $stmt -> fetch();

		$stmt -> close();

		$stmt = null;

	}


	/*=============================================
	ACTUALIZAR USUARIO
	=============================================*/

	static public function mdlActualizarVenta($tabla, $item1, $valor1, $item2, $valor2){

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
	ACTUALIZAR ENTREGA
	=============================================*/

	static public function mdlActualizarEntrega($tabla, $item1, $valor1, $item2, $valor2, $ciclo){
		
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET $item1 = :$item1 WHERE $item2 = :$item2 and ciclo = :ciclo");

		$stmt -> bindParam(":".$item1, $valor1, PDO::PARAM_STR);
		$stmt -> bindParam(":".$item2, $valor2, PDO::PARAM_STR);
		$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

		if($stmt -> execute()){

			return "ok";
		
		}else{

			return "error";	

		}

		$stmt -> close();

		$stmt = null;

	}

	
	/*=============================================
	MOSTRAR SUMA VENTAS
	=============================================*/	

	static public function mdlMostrarSumaVentas($tabla){

		$stmt = Conexion::conectar()->prepare("SELECT SUM(total) as total FROM $tabla");

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt -> close();

		$stmt = null;
	}

	/*=============================================
	EDITAR NOTA EN LINEA
	=============================================*/

	static public function mdlEditarNotaLinea($tabla, $item1, $valor1, $item2, $valor2){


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
	MOSTRAR VENTAS1
	=============================================*/


	static public function mdlMostrarVentas1($tabla, $item, $valor,$ciclo){

		if($item != null){

			if($item == 'productos'){
				
				$valor='%'.$valor.'%';
				$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla a left join personas p on a.id_cliente = p.RollId WHERE a.$item like :$item and a.ciclo = :ciclo   ORDER BY p.apellido ASC"); 

				$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
				$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

				$stmt -> execute();

				return $stmt -> fetchAll();

			}else{
				if($item == 'id_cliente'){

					$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla a left join personas p on a.id_cliente = p.RollId WHERE a.$item = :$item and a.ciclo = :ciclo ORDER BY p.apellido ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
					$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();


				}else{
					if($item == 'productos1'){
						$item='productos';
						$valor='%'.$valor.'%';
						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla $tabla a left join personas p on a.id_cliente = p.RollId WHERE a.$item like :$item and a.ciclo = :ciclo   and (a.Estado='APROBADO' or a.proximo=1 )ORDER BY p.apellido ASC");

						$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);
						$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

						$stmt -> execute();

				return $stmt -> fetchAll();


					}else{
						$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla $tabla a left join personas p on a.id_cliente = p.RollId WHERE a.$item = :$item ORDER BY p.apellido ASC");

					$stmt -> bindParam(":".$item, $valor, PDO::PARAM_STR);

					$stmt -> execute();

					return $stmt -> fetch();
					}


				}

				

			}


		}else{

			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla $tabla a left join personas p on a.id_cliente = p.RollId WHERE a.ciclo = :ciclo ORDER BY a.id DESC");
			$stmt->bindParam(":ciclo", $ciclo, PDO::PARAM_STR);

			$stmt -> execute();

			return $stmt -> fetchAll();

		}
		
		$stmt -> close();

		$stmt = null;

	}

}