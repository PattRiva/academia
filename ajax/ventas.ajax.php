<?php

require_once "../controladores/ventas.controlador.php";
require_once "../modelos/ventas.modelo.php";
require_once "../controladores/usuarios.controlador.php";
require_once "../modelos/usuarios.modelo.php";

class AjaxPago{


	


	/*=============================================
	EDITAR USUARIO
	=============================================*/	


	public $idVenta;

	public function ajaxEditarVenta(){

		$item = "id";
		$valor = $this->idVenta;
		$ciclo = null; 

		$respuesta = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);

		$dato=$respuesta["productos"]; 
		$pos=strpos($dato,":",8);
		$pos1=strpos($dato,",",35);
		$prod=substr($dato,$pos+2,$pos1-$pos-3);
		$lenprod=strlen($prod);

		$pos=strpos($prod,"Domingo",1);
		if ($pos === false) {
			$pos=strpos($prod,"Mi",1);
			if ($pos === false) {
				$materia=substr($prod,0);
		    	$horario="";
		    	$paralelo="";
			}else{
				$materia=substr($prod,0,$pos-1);
		    	$horario=substr($prod,$pos,23);
		    	$paralelo=substr($prod,-1);
			}
		    
		} else {
		    $pos=strpos($prod,"Domingo",1);
		    $materia=substr($prod,0,$pos-1);
		    $lenmateria=strlen($materia);
		    $horario=substr($prod,$pos,$lenprod-$lenmateria-3);
		    $paralelo=substr($prod,-1);
		}

				$respuesta["productos"]=$materia;
				$respuesta["id_cliente"]=$horario;
				$respuesta["id_vendedor"]=$paralelo;

				echo json_encode($respuesta);

			

	}

	/*=============================================
	ACTIVAR PAGO
	=============================================*/	

	public $activarUsuario;
	public $activarId;


	public function ajaxActivarPago(){

		$tabla = "ventas";

		$item1 = "confirmado";
		$valor1 = $this->activarUsuario;

		$item2 = "id";
		$valor2 = $this->activarId;

		$respuesta = ModeloVentas::mdlActualizarVenta($tabla, $item1, $valor1, $item2, $valor2);
		if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago NO ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}

	}

/*=============================================
	ACTIVAR ENTREGA
=============================================*/	

	public $activarEntrega;
	public $activarIdVenta;


	public function ajaxActivarBtnEntrega(){

		$tabla = "ventas";

		$item1 = "A1";
		$valor1 = $this->activarEntrega;

		$item2 = "id";
		$valor2 = $this->activarIdVenta;

		$respuesta = ModeloVentas::mdlActualizarVenta($tabla, $item1, $valor1, $item2, $valor2);
		if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago NO ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}

	}


	/*=============================================
	ACTIVAR PROX
	=============================================*/	

	public $activarUsuarioProx;
	public $activarIdProx;
	public $materia;
	public $usuario;


	public function ajaxActivarProx(){

		$tabla = "ventas";

		$item1 = "proximo";
		$valor1 = $this->activarUsuarioProx;

		$item2 = "id";
		$valor2 = $this->activarIdProx;

		$respuesta = ModeloVentas::mdlActualizarVenta($tabla, $item1, $valor1, $item2, $valor2);
		if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago NO ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}


		$tabla = "usuarios";

		$item1 = "materia";
		$valor1 = $this->materia;

		$item2 = "usuario";
		$valor2 = $this->usuario;

		$respuesta = ModeloVentas::mdlActualizarVenta($tabla, $item1, $valor1, $item2, $valor2);


	}


	/*=============================================
	ACTIVAR ENTREGA
	=============================================*/	

	public $idQr;
	public $idCiclos;

	public function ajaxActivarEntrega(){

		$tabla = "ventas";

		$item1 = "A1";
		$valor1 = "ENTREGADO";

		$item2 = "id_cliente";
		$valor2 = $this->idQr;
		$ciclo=	$this->idCiclos;

		$respuesta = ModeloVentas::mdlActualizarEntrega($tabla, $item1, $valor1, $item2, $valor2, $ciclo);

		if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}else{
					echo'<script>

					swal({
						  type: "success",
						  title: "EL Pago NO ha sido cambiada correctamente",
						  showConfirmButton: true,
						  confirmButtonText: "Cerrar"
						  }).then(function(result){
									if (result.value) {

									window.location = "cursos";

									}
								})

					</script>';


				}

	}

	/*=============================================
	MOSTRAR VENTAS
	=============================================*/	


	public $idVentas;
	public $idCiclo;

	public function ajaxMostrarVenta(){

		$itemCliente = "usuario";
        $valorCliente = $this->idVentas;
        $respuestaCliente = ControladorUsuarios::ctrMostrarUsuarios($itemCliente, $valorCliente);
        $nomcli = $respuestaCliente["nombre"]."  ".$respuestaCliente["apellido"];

		$item = "id_cliente";
		$valor = $this->idVentas;
		$ciclo = $this->idCiclo;
		$respuesta = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);

		$ciclo=$respuesta["ciclo"];
		$dato=$respuesta["productos"]; 
		$pos=strpos($dato,":",8);
		$pos1=strpos($dato,",",35);
		$prod=substr($dato,$pos+2,$pos1-$pos-3);
		$lenprod=strlen($prod);

		$pos=strpos($prod,"Domingo",1);
		if ($pos === false) {
			$pos=strpos($prod,"Mi",1);
			if ($pos === false) {
				$materia=substr($prod,0);
		    	$horario="";
		    	$paralelo="";
			}else{
				$materia=substr($prod,0,$pos-1);
		    	$horario=substr($prod,$pos,24);
		    	$paralelo=substr($prod,-1);
			}
		    
		} else {
		    $pos=strpos($prod,"Domingo",1);
		    $materia=substr($prod,0,$pos-1);
		    $lenmateria=strlen($materia);
		    $horario=substr($prod,$pos,$lenprod-$lenmateria-2);
		    $paralelo=substr($prod,-1);
		}

		$respuesta["productos"]=$materia." ".$horario." ".$paralelo." ".$ciclo;
		$respuesta["id_cliente"]=$horario;
		$respuesta["id_vendedor"]=$paralelo;
		$respuesta["maestro"]=$nomcli;

		echo json_encode($respuesta);

			

	}

		/*=============================================
	MOSTRAR RECORD
	=============================================*/	


	public $idUsuario;
	

	public function ajaxMostrarRecord(){

		$item = "id_cliente1";
		$valor = $this->idUsuario;
		$ciclo = null;
		$respuesta = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);

		 for($i = 0; $i < count($respuesta); $i++){ 
		 	$dato=$respuesta[$i]["productos"]; 
			$pos=strpos($dato,":",8);
			$pos1=strpos($dato,",",35);
			$prod=substr($dato,$pos+2,$pos1-$pos-3);

			$respuesta[$i]["productos"]=$prod;
		 }
		

		echo json_encode($respuesta);

			

	}

}

/*=============================================
ACTIVAR ENTREGA
=============================================*/	

if(isset($_POST["activarEntrega"])){

	$activarEntrega = new AjaxPago();
	$activarEntrega -> activarEntrega = $_POST["activarEntrega"];
	$activarEntrega -> activarIdVenta = $_POST["activarIdVenta"];
	$activarEntrega -> ajaxActivarBtnEntrega();

}


/*=============================================
ACTIVAR USUARIO
=============================================*/	

if(isset($_POST["activarUsuario"])){

	$activarUsuario = new AjaxPago();
	$activarUsuario -> activarUsuario = $_POST["activarUsuario"];
	$activarUsuario -> activarId = $_POST["activarId"];
	$activarUsuario -> ajaxActivarPago();

}

/*=============================================
ACTIVAR PROX
=============================================*/	

if(isset($_POST["activarUsuarioProx"])){

	$activarUsuario = new AjaxPago();
	$activarUsuario -> activarUsuarioProx = $_POST["activarUsuarioProx"];
	$activarUsuario -> activarIdProx = $_POST["activarIdProx"];
	$activarUsuario -> materia = $_POST["materia"];
	$activarUsuario -> usuario = $_POST["usuario"];
	$activarUsuario -> ajaxActivarProx();

}


/*=============================================
EDITAR Venta
=============================================*/	
if(isset($_POST["idVenta"])){

	$idVenta = new AjaxPago();
	$idVenta -> idVenta = $_POST["idVenta"];
	$idVenta -> ajaxEditarVenta();
}
/*=============================================
ACTIVAR ENTREGA
=============================================*/	
if(isset($_POST["idQr"])){

	$activarEntrega = new AjaxPago();
	$activarEntrega -> idQr = $_POST["idQr"];
	$activarEntrega -> idCiclos = $_POST["idCiclos"];
	$activarEntrega -> ajaxActivarEntrega();

}

/*=============================================
EDITAR Venta
=============================================*/	
if(isset($_POST["idVentas"])){

	$idVentas = new AjaxPago();
	$idVentas -> idVentas = $_POST["idVentas"];
	$idVentas -> idCiclo = $_POST["idCiclo"];
	$idVentas -> ajaxMostrarVenta();
}

/*=============================================
EDITAR RECORD
=============================================*/	
if(isset($_POST["idUsuario"])){

	$idRecord = new AjaxPago();
	$idRecord -> idUsuario = $_POST["idUsuario"];
	$idRecord -> ajaxMostrarRecord();
}
