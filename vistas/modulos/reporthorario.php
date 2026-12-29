<div class="content-wrapper">

  <section class="content-header">
    <h1> 
      Reporte Excel Horarios
    </h1>
    <ol class="breadcrumb">     
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      <li><a href="horarios"><i ></i> horarios</a></li>     
      <li class="active">Reporte Excel</li>    
    </ol>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-header with-border">
        <?php 
        $Horario=$_GET["idHorario"];
        echo $Horario;
        ?>
      </div>

      <div class="box-body">
        <h1> Generando el archivo Excel </h1>

        <?php

          //Agregamos la libreria para leer
          //require 'Classes/PHPExcel/IOFactory.php';

          // Creamos un objeto PHPExcel
          /*$objPHPExcel = new PHPExcel();
          $objReader = PHPExcel_IOFactory::createReader('Excel2007');
          $objPHPExcel = $objReader->load('ejemplo.xlsx');*/


          $hoja=$_SESSION['ciclo'].'.xlsx';
          $hoja = str_replace(' ', '', $hoja);
          $hoja = str_replace('/', '', $hoja);

          // Creamos un objeto PHPExcel
          $objPHPExcel = new PHPExcel();
          $objReader = PHPExcel_IOFactory::createReader('Excel2007');
          $objPHPExcel = $objReader->load($hoja);


          // Indicamos que se pare en la hoja uno del libro

          if (strpos($Horario, 'Miercoles') !== false){
              $ciclo=$_SESSION["ciclo"].' | Del '.$_SESSION["fechmi"].' al '.$_SESSION["fechmf"];
              //$ciclo='Ciclo 1 2026 | Enero 14 a Abril 1';
            }else{
              $ciclo=$_SESSION["ciclo"].' | Del '.$_SESSION["fechdi"].' al '.$_SESSION["fechdf"];
              //$ciclo='Ciclo 1 2026 | Enero 18 a Abril 5';
          }



          $objPHPExcel->setActiveSheetIndex(9);
            

          $fecha="FECHA:";
          $leccion="LECCION:";

          $objPHPExcel->getActiveSheet()->setCellValue('B4', $ciclo);
          $objPHPExcel->getActiveSheet()->setCellValue('B6', 'MAESTROS '.$Horario);
          $objPHPExcel->getActiveSheet()->setCellValue('B11', $fecha);
          $objPHPExcel->getActiveSheet()->setCellValue('F11', $leccion);

            $item1 = "horario";
            $valor1 = $Horario;
            $item = null;
            $valor = null;
            $orden = "orden";

          $profesores = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);

          $fila = 15; //Establecemos en que fila inciara a imprimir los datos
  
          foreach ($profesores as $key => $value) {

            $nom = $value['profesor'];
            $curso = $value['materia'];

            if ($fila < 31){
              if ($nom !== "Anonimo Anonimo"){
                echo $nom." ".$curso;
                echo '<br>';
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila, $nom);
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila, $curso);
                $fila++; //Sumamos 1 para pasar a la siguiente fila

              }

            }

            
            
          }


          $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

          
          //Forzar descarga

          $archivo=$Horario.".xlsx";
          $aa = str_replace(" ", "", $archivo);
          $aa = str_replace(":", "", $aa);
          $objWriter->save($aa);


          echo '<script>
            //alert("'.$aa.'");
            var nomarch="'.$aa.'";
            window.location = "vistas/modulos/descargarexcel.php?nn="+nomarch;

          </script>';

            return;

        ?>

       

      </div>

    </div>

  </section>

</div>

