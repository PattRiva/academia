
<div class="content-wrapper">

  <section class="content-header">
    <h1> 
      Reporte Excel  
    </h1>
    <ol class="breadcrumb">     
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      <li><a href="cursos"><i ></i> Cursos</a></li>     
      <li class="active">Reporte Excel</li>    
    </ol>
  </section>

  <section class="content">
    <div class="box">

      <div class="box-body">
        <h1> Generando el archivo Excel </h1>

        <?php
          // Creamos un objeto PHPExcel
          $objPHPExcel = new PHPExcel();
          $objReader = PHPExcel_IOFactory::createReader('Excel2007');
          $objPHPExcel = $objReader->load('Tesoreria.xlsx');
          // Indicamos que se pare en la hoja uno del libro
          $libro=0;
          $objPHPExcel->setActiveSheetIndex(0);

            $item = null;
            $valor = null;
            $ciclo = $_GET["ciclo"];
           
          $objPHPExcel->getActiveSheet()->setCellValue('B9', $ciclo);
          $respuestaEstudiante = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);
          $fila = 17;
          $fila1=14;
          $fila2=14;
          $fila3=14;
          $objPHPExcel->setActiveSheetIndex(0);
          foreach ($respuestaEstudiante as $key => $value) {

              $valor = $value["total"];
              $subsidio = $value["impuesto"];
              $fechapago=$value['fechaPago'];
              $metodopago=$value['metodo_pago'];
              $tipopago=substr($metodopago,0,2);
              $posbco=$pos=strpos($metodopago,"-",3);
              $bco=substr($metodopago,$posbco+1);
              $metodopago=intval(substr($metodopago,3));
              
              $obs=$value['obsPago'];

              $dato=$value["productos"]; 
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

            $itemPersona = "RollId";
            $valorPersona = $value["id_cliente"];

            $respuestaPersona = ControladorPersonas::ctrMostrarPersonas($itemPersona, $valorPersona);

            $nom = $respuestaPersona['nombre'];
            $app = $respuestaPersona['apellido'];
            $cel = $respuestaPersona['Telefono'];

            echo $nom." ".$app." ";
            echo '<br>';
              
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila3, $fila3-13);
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila3, $nom);
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila3, $app);
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila3, $materia." ".$horario." ".$paralelo);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila3, $valor);
              $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila3, $subsidio);
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila3, $metodopago);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila3, $fechapago);
              $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila3, $tipopago);
              $objPHPExcel->getActiveSheet()->setCellValue('J'.$fila3, $bco);
              $objPHPExcel->getActiveSheet()->setCellValue('K'.$fila3, $obs);
              $fila3++; //Sumamos 1 para pasar a la siguiente fila

          }


          $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

          
          //Forzar descarga

          $archivo="reporteso.xlsx";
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

