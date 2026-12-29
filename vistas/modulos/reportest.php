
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
          $objPHPExcel = $objReader->load('reporte.xlsx');
          // Indicamos que se pare en la hoja uno del libro
          $libro=0;
          $objPHPExcel->setActiveSheetIndex(0);

            $item = null;
            $valor = null;
            $ciclo = $_SESSION['ciclo'];

          $respuestaEstudiante = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);
          $fila = 17;
          $fila1=14;
          $fila2=14;
          $fila3=14;
          foreach ($respuestaEstudiante as $key => $value) {

            $ciclo = $value["ciclo"];
            $pos=strpos($value["productos"],":",8);
            $pos1=strpos($value["productos"],",",35);
            $prod=substr($value["productos"],$pos+2,$pos1-$pos-3);

            $itemPersona = "RollId";
            $valorPersona = $value["id_cliente"];
            $respuestaPersona = ControladorPersonas::ctrMostrarPersonas($itemPersona, $valorPersona);

            $nom = $respuestaPersona['nombre'];
            $app = $respuestaPersona['apellido'];
            $cel = $respuestaPersona['Telefono'];
            $fnac = $respuestaPersona['DOB'];
            $ecivil = $respuestaPersona['estadocivil'];
            $msirve = $respuestaPersona['ministerios'];
            $Baut = $respuestaPersona['Bautizo'];
            $Disc = $respuestaPersona['Discipulado'];
            $sector = $respuestaPersona['sector'];
            $Igle = $respuestaPersona['Iglesia'];
            $Encuen = $respuestaPersona['encuentros'];
            $Minis = $respuestaPersona['ministerios'];
            $Don1 = $respuestaPersona['don1'];
            $Don2 = $respuestaPersona['don2'];
            $Don3 = $respuestaPersona['don3'];


            // Obtener la fecha de nacimiento
$fechaNacimiento = $fnac; // Ejemplo
$fechaNacimientoArray = date_parse($fechaNacimiento);

// Obtener la fecha actual
$fechaActual = date('Y-m-d');
$fechaActualArray = date_parse($fechaActual);

// Calcular la edad
$edad = $fechaActualArray['year'] - $fechaNacimientoArray['year'];

// Ajustar la edad si no ha cumplido el cumpleaños en el año actual
if ($fechaActualArray['month'] < $fechaNacimientoArray['month'] ||
    ($fechaActualArray['month'] == $fechaNacimientoArray['month'] && $fechaActualArray['day'] < $fechaNacimientoArray['day'])) {
    $edad--;
}






              echo $nom." ".$app." ";
              echo '<br>';
            if($Baut == 'NO'){
              $objPHPExcel->setActiveSheetIndex(0);
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila1, $fila1-13);
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila1, $nom);
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila1, $app);
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila1, $cel);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila1, $fnac);
              $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila1, $edad);
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila1, $Baut);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila1, $Igle);
              $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila1, $ciclo);
              $objPHPExcel->getActiveSheet()->setCellValue('J'.$fila1, $prod);

              $fila1++; //Sumamos 1 para pasar a la siguiente fila
            }
              
            if(strpos($Disc, 'NINGUNO') !==false){
              $objPHPExcel->setActiveSheetIndex(1);
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila2, $fila2-13);
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila2, $nom);
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila2, $app);
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila2, $cel);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila2, $fnac);
              $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila2, $edad);
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila2, $ecivil);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila2, $sector);
              $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila2, $Disc);

              $fila2++; //Sumamos 1 para pasar a la siguiente fila
            }
              
            if(is_null($Minis)){
              $objPHPExcel->setActiveSheetIndex(2);
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$fila3, $fila3-13);
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila3, $nom);
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila3, $app);
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila3, $cel);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila3, $fnac);
              $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila3, $edad);
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila3, $Don1);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila3, $Don2);
              $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila3, $Don3);
              $objPHPExcel->getActiveSheet()->setCellValue('J'.$fila3, $Minis);
              $fila3++; //Sumamos 1 para pasar a la siguiente fila
            }
            
            

          }


          $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

          
          //Forzar descarga

          $archivo="reporte1.xlsx";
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

