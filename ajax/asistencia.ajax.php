<?php

require_once "../modelos/asistencia.modelo.php";

class AjaxAsistencia{

	/*=============================================
	ACTIVAR ENTREGA
	=============================================*/	

	public $idQr;
	public $idCiclos;
	public $idmaterial;
	public $idescaner;
	public $idcarpeta;
	public $idobs;

	public function ajaxRegistrarAsistencia(){

		$tabla = "asistencia";

		$item1 = "fecha";
		$valor1 = "";

		$item2 = "usuario";
		$valor2 = $this->idQr;
		$ciclo=	$this->idCiclos;
		$reg=	$this->idReg;
		$tipo=	$this->idTipo;
		$material=	$this->idmaterial;
		$escaner=	$this->idescaner;
		$carpeta=	$this->idcarpeta;
		$obs=	$this->idobs;


		$datos = array("idqr" => $valor2,
						"ciclo" => $ciclo,
						"reg" => $reg,
						"tipo" => $tipo,
						"material" => $material,
						"escaner" => $escaner,
						"carpeta" => $carpeta,
						"obs" => $obs);

		$respuesta = ModeloAsistencia::mdlIngresarAsistencia($tabla,$datos);

		if($respuesta == "ok"){

					echo'<script>

					swal({
						  type: "success",
						  title: "La Asistencia ha sido cambiada correctamente",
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



}





/*=============================================
REGISTAR ASISTENCIA
=============================================*/	
if(isset($_POST["idQr"])){

	$Registro = new AjaxAsistencia();
	$Registro -> idQr = $_POST["idQr"];
	$Registro -> idCiclos = $_POST["idCiclos"];
	$Registro -> idReg = $_POST["idReg"];
	$Registro -> idTipo = $_POST["idTipoRegistro"];
	$Registro -> idmaterial = $_POST["idmaterial"];
	$Registro -> idescaner = $_POST["idescaner"];
	$Registro -> idcarpeta = $_POST["idcarpeta"];
	$Registro -> idobs = $_POST["idobs"];
	$Registro -> ajaxRegistrarAsistencia();

}

