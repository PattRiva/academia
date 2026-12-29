<?php

require_once "../controladores/ventas.controlador.php";
require_once "../modelos/ventas.modelo.php";
require_once "../controladores/personas.controlador.php";
require_once "../modelos/personas.modelo.php";




class TablaEntrega{


 	/*=============================================
 	 MOSTRAR LA TABLA DE ENTREGA
  	=============================================*/ 

	public function mostrarTablaEntrega(){

          $user=$_GET["usuarioOculto"];
          if(isset($_GET["fechaInicial"])){

            $fechaInicial = $_GET["fechaInicial"];
            $fechaFinal = $_GET["fechaFinal"];

          }else{

            $fechaInicial = null;
            $fechaFinal = null;

          }


     	$ciclo = $_GET["cicloOculto"];
      if ($ciclo == 'Todos'){
      		$valor = 'Todos';
      	}else{
      		$valor = null;
      	}
        $item = null;

  		$venta = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);

  		if(count($venta) == 0){

  			echo '{"data": []}';

		  	return;
  		} 
		
  		$datosJson = '{
		  "data": [';

		  for($i = 0; $i < count($venta); $i++){ 

  				$itemCliente = "RollId";
        	$valorCliente = $venta[$i]["id_cliente"];
          $respuestaCliente = ControladorPersonas::ctrMostrarPersonas($itemCliente, $valorCliente);
          $nomcli = $respuestaCliente["nombre"]."  ".$respuestaCliente["apellido"];

          $itemUsuario = "RollId";
          $valorUsuario = $venta[$i]["id_vendedor"];
          $respuestaUsuario = ControladorPersonas::ctrMostrarPersonas($itemUsuario, $valorUsuario);
          $nomvend = $respuestaUsuario["nombre"];

          $pos=strpos($venta[$i]["productos"],":",8);
          $pos1=strpos($venta[$i]["productos"],",",35);
          $prod=substr($venta[$i]["productos"],$pos+2,$pos1-$pos-3);

          $virtual = strpos($prod, 'Virtual');

		  	/*=============================================
 	 			TRAEMOS LAS ACCIONES
  			=============================================*/
          if ($user=='1707593750'){
					   $botones = "<div class='btn-group'><button class='btn btn-success btnEditarMateriaUsuario' idUsuario='".$venta[$i]["id_cliente"]."'data-toggle='modal' data-target='#modalEditarEntrega'><i class='fa fa-pencil'></i></button></div>";
           }else{
              $botones ="";
           }
					

          				$Prom1=($venta[$i]["A2"]+$venta[$i]["A3"]+$venta[$i]["A4"]+$venta[$i]["A5"]+$venta[$i]["A6"]+$venta[$i]["A7"]+$venta[$i]["A8"]+$venta[$i]["A9"]+$venta[$i]["A10"]+$venta[$i]["A12"]);

                  if ($Prom1==0){
                    $PromA=$venta[$i]["A11"];
                    $div=1;
                  }else{
                    $PromA=($venta[$i]["A2"]+$venta[$i]["A3"]+$venta[$i]["A4"]+$venta[$i]["A5"]+$venta[$i]["A6"]+$venta[$i]["A7"]+$venta[$i]["A8"]+$venta[$i]["A9"]+$venta[$i]["A10"]+$venta[$i]["A11"]+$venta[$i]["A12"]+$venta[$i]["A13"]);
                    $div=11;
                  }

                  if ($prod=="Mis Primeros Pasos"){
                  	if ($div==1){
                  		$PromA=$PromA;
                  	}else{
                  		$PromA=$PromA/12;
                  	}
                    
                  }else{
                    if ($div==1){
                  		$PromA=$PromA;
                  	}else{
                  		$PromA=$PromA/11;
                  	}
                  }

                  $PromA=round($PromA,0);

                  $Prom2=($venta[$i]["T2"]+$venta[$i]["T3"]+$venta[$i]["T4"]+$venta[$i]["T5"]+$venta[$i]["T6"]+$venta[$i]["T7"]+$venta[$i]["T8"]+$venta[$i]["T9"]+$venta[$i]["T10"]);

                  if ($Prom2==0){
                    $PromT=$venta[$i]["T11"];
                  }else{
                    $PromT=($venta[$i]["T2"]+$venta[$i]["T3"]+$venta[$i]["T4"]+$venta[$i]["T5"]+$venta[$i]["T6"]+$venta[$i]["T7"]+$venta[$i]["T8"]+$venta[$i]["T9"]+$venta[$i]["T10"]+$venta[$i]["T11"])/10;
                  }

                  $PromT=round($PromT,0);
                  $Eval=round($venta[$i]["T12"],0);
                  $Total=round(($PromA+$PromT+$Eval)/3,0);

                  

 
          if($venta[$i]["A1"] == "ENTREGADO"){
          		$boton = "<div <button class='btn btn-success btn-xs btnActivarEntrega' idVenta='".$venta[$i]["id"]."' estadoEntrega='POR ENTREGAR'> ENTREGADO </button></div>";
          }else{
            	$boton = "<div <button class='btn btn-danger btn-xs btnActivarEntrega' idVenta='".$venta[$i]["id"]."' estadoEntrega='ENTREGADO'> POR ENTREGAR </button></div>";
					} 


		  	$datosJson .='[
			      "'.$venta[$i]["ciclo"].'",
			      "'.$boton.'",
			      "'.$venta[$i]["id_cliente"].'",
			      "'.$nomcli.'",
			      "'.$prod.'",
			      "'.$venta[$i]["fechaPago"].'",
			      "'.$venta[$i]["metodo_pago"].'",
			      "'.$venta[$i]["total"].'",      
			      "'.$venta[$i]["obsPago"].'",
			      "'.$venta[$i]["Estado"].'",
			      "'.$botones.'"
			    ],';

		  }

		  $datosJson = substr($datosJson, 0, -1);

		 $datosJson .=   '] 

		 }';
		
		echo $datosJson;


	}



}

/*=============================================
ACTIVAR TABLA DE ventaS
=============================================*/ 

$activarEntrega = new TablaEntrega();
$activarEntrega -> mostrarTablaEntrega();

