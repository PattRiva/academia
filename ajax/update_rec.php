
<?php

require_once "../controladores/ventas.controlador.php";
require_once "../modelos/ventas.modelo.php";

class Ajaxnota{


	/*=============================================
	ACTIVAR USUARIO
	=============================================*/	

	public $editanombre;
	public $editavalor;
	public $editapk;


	public function ajaxEditaNota(){

		$tabla = "ventas";

		$item1 = $this->editanombre;
		$valor1 = $this->editavalor;

		$item2 = "id";
		$valor2 = $this->editapk;

		$respuesta = ModeloVentas::mdlEditarNotaLinea($tabla, $item1, $valor1, $item2, $valor2);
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


}


/*=============================================
ACTIVAR USUARIO
=============================================*/	

if(isset($_POST["name"])){

	$editaNota = new Ajaxnota();
	$editaNota -> editanombre = $_POST["name"];
	$editaNota -> editavalor = $_POST["value"];
	$editaNota -> editapk = $_POST["pk"];
	$editaNota -> ajaxEditaNota();

}
