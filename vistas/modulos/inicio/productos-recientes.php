<?php

$item = null;
$valor = null;
$orden = "id";
$ciclo = $ciclo = $_SESSION["ciclo2"];


$productos = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);

 ?>


<div class="box box-primary">

  <div class="box-header with-border">

    <h3 class="box-title">Ultimas Inscripciones</h3>

    <div class="box-tools pull-right">

      <button type="button" class="btn btn-box-tool" data-widget="collapse">

        <i class="fa fa-minus"></i>

      </button>

      <button type="button" class="btn btn-box-tool" data-widget="remove">

        <i class="fa fa-times"></i>

      </button>

    </div>

  </div>
  
  <div class="box-body">

    <ul class="products-list product-list-in-box">

    <?php

    for($i = 0; $i < 10; $i++){

      $pos=strpos($productos[$i]["productos"],":",8);
      $pos1=strpos($productos[$i]["productos"],",",35);
      $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3);

      echo '<li class="item">

        <div class="product-info">

          <a href="" class="product-title">

            '.$productos[$i]["fechaPago"].' '.$productos[$i]["id_cliente"].' - '.$prod.'

            <span class="label label-warning pull-right">'.$productos[$i]["metodo_pago"].'</span>

          </a>
    
       </div>

      </li>';

    }

    ?>

    </ul>

  </div>

  <div class="box-footer text-center">

    <a href="ventas" class="uppercase">Ver todos los productos</a>
  
  </div>

</div>
