<?php

$item = null;
$valor = null;
$item1 = null;
$valor1 = null;
$orden = "id";

$ciclo = $ciclo = $_SESSION["ciclo2"];

/*$ventas = ControladorVentas::ctrSumaTotalVentas($ciclo);*/

$categorias = ControladorMateria::ctrMostrarMateria($item, $valor, $orden);
$totalCategorias = count($categorias);

$clientes = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);
$totalClientes = count($clientes);

$productos = ControladorCursos::ctrMostrarCursos($item, $valor,$item1, $valor1, $orden);
$totalProductos = count($productos); 

?>


<div class="col-lg-3 col-xs-6">

  <div class="small-box bg-green">
    
    <div class="inner">
    
      <h3><?php echo number_format($totalCategorias); ?></h3>

      <p>Materias</p>
    
    </div>
    
    <div class="icon">
    
      <i class="ion ion-clipboard"></i>
    
    </div>
    
    <a href="materias" class="small-box-footer">
      
      Más info <i class="fa fa-arrow-circle-right"></i>
    
    </a>

  </div>

</div>

<div class="col-lg-3 col-xs-6">

  <div class="small-box bg-yellow">
    
    <div class="inner">
    
      <h3><?php echo number_format($totalClientes); ?></h3>

      <p>Usuarios</p>
  
    </div>
    
    <div class="icon">
    
      <i class="ion ion-person-add"></i>
    
    </div>
    
    <a href="usuarios" class="small-box-footer">

      Más info <i class="fa fa-arrow-circle-right"></i>

    </a>

  </div>

</div>

<div class="col-lg-3 col-xs-6">

  <div class="small-box bg-red">
  
    <div class="inner">
    
      <h3><?php echo number_format($totalProductos); ?></h3>

      <p>Cursos</p>
    
    </div>
    
    <div class="icon">
      
      <i class="ion ion-ios-cart"></i>
    
    </div>
    
    <a href="cursos" class="small-box-footer">
      
      Más info <i class="fa fa-arrow-circle-right"></i>
    
    </a>

  </div>

</div>