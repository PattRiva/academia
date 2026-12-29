<?php

$item = null;
$valor = null;
$item1 = null;
$valor1 = null;
$orden = "ventas";
$orden1 = "orden";
$ciclo = $_SESSION["ciclo2"];

$materia = ControladorMateria::ctrMostrarMateria($item, $valor,$orden1);
$cursos = ControladorCursos::ctrMostrarCursos($item, $valor,$item1, $valor1,$orden1);

$productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);

$colores = array("red","green","yellow","aqua","purple","blue","cyan","magenta","orange","gold");


?>



<!--=====================================
PRODUCTOS MÁS VENDIDOS POR MATERIA Y HORARIO
======================================-->

<div class="box box-default">
	
	<div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Y Horario</h3>

    </div>

    <div class="box-footer no-padding">
    	
		<ul class="nav nav-pills nav-stacked">
			
			 <?php
        $tot=0;
        $totaprobado=0;
      	for($i = 0; $i < count($cursos); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $prod=$cursos[$i]["materia"]." ".$cursos[$i]["horario"]." ".$cursos[$i]["paralelo"];
            $valor=$prod;
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
	          $tot=$tot+$conteo;

            $valor=$prod;
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;


      		  echo '<li>
    						    <a>
      						    '.$prod.'

      						    <span class="pull-right text-'.$colores[$i].'">   
      						      Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
      						    </span>
    						    </a>
  				        </li>';
			   }
		  ?>

		</ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>

</div>

<!--=====================================
PRODUCTOS MÁS VENDIDOS POR MATERIA
======================================-->

<div class="box box-default">
    
    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Domingo</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Dom';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Dom';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>

    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Miercoles</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Mie';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Mie';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>


    

    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Domingo 8:00</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Domingo 08:00';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Domingo 08:00';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>

    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Domingo 09:45:00</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Domingo 09:45';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Domingo 09:45';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>

    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Domingo 11:45</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Domingo 11:45';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Domingo 11:45';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>

    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Miercoles 10:00</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Miercoles 10:00';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Miercoles 10:00';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>


    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Miercoles 19:00</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Miercoles 19:00';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Miercoles 19:00';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>

    <div class="box-header with-border">
  
      <h3 class="box-title">Estudiantes Por Materia Jueves 19:00</h3>

    </div>

    <div class="box-footer no-padding">
        
        <ul class="nav nav-pills nav-stacked">
            
             <?php
        $tot=0;
        $totaprobado=0;
        for($i = 0; $i < count($materia); $i++){

            /* $pos=strpos($productos[$i]["productos"],":",8);
            $pos1=strpos($productos[$i]["productos"],",",35);
            $prod=substr($productos[$i]["productos"],$pos+2,$pos1-$pos-3); */

            $prod=$materia[$i]["nombre"];
            $valor=$prod.' Jueves 19:00';
            $item="productos";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo=count($productos);
            $tot=$tot+$conteo;

            $valor=$prod.' Jueves 19:00';
            $item="productos1";
            $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclo);
            $conteo1=count($productos);
            $totaprobado=$totaprobado+$conteo1;
            if ($conteo!==0){
                echo '<li>
                                <a>
                                '.$prod.'

                                <span class="pull-right text-'.$colores[$i].'">   
                                  Inscritos: '.$conteo.' - Aprobados: '.$conteo1.'
                                </span>
                                </a>
                        </li>';
            }
              
               }
          ?>

        </ul>
      <p> Total Inscritos: <?php echo $tot ?> - Total Aprobados: <?php echo $totaprobado ?> </p>
    </div>



</div>

