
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
      <div class="box-header with-border">
        <?php 
        $materiaHorario=$_GET["idMateria"]." ".$_GET["idHorario"]." ".$_GET["idParalelo"];
        echo $materiaHorario;
        ?>
      </div>

      <div class="box-body">
        <h1> Generando el archivo Excel </h1>

        <?php
          $dia=$_GET["idHorario"];
          $materia=$_GET["idMateria"];

          //Agregamos la libreria para leer
          //require 'Classes/PHPExcel/IOFactory.php';




          $hoja=$_SESSION['ciclo'].'.xlsx';
          $hoja = str_replace(' ', '', $hoja);
          $hoja = str_replace('/', '', $hoja);

          // Creamos un objeto PHPExcel
          $objPHPExcel = new PHPExcel();
          $objReader = PHPExcel_IOFactory::createReader('Excel2007');
          $objPHPExcel = $objReader->load($hoja);
          // Indicamos que se pare en la hoja uno del libro
          $num=11;
          $num1=10;
          if (strpos($_GET["idHorario"], 'Miercoles') !== false){
              $ciclo=$_SESSION["ciclo"].' | Del '.$_SESSION["fechmi"].' al '.$_SESSION["fechmf"];
            }else{
              $ciclo=$_SESSION["ciclo"].' | Del '.$_SESSION["fechdi"].' al '.$_SESSION["fechdf"];
          }

          if (strpos($materia, 'Primeros') !== false){
            $num=12;
            if (strpos($dia, 'Miercoles') !== false){
              $libro=5;
              $objPHPExcel->setActiveSheetIndex(5);
            }else{
              $libro=4;
              $objPHPExcel->setActiveSheetIndex(4);
            }
          }else{
            if (strpos($materia, 'Viviendo') !== false){
              if (strpos($dia, 'Miercoles') !== false){
                $libro=3;
                $objPHPExcel->setActiveSheetIndex(3);
              }else{
                $libro=2;
                $objPHPExcel->setActiveSheetIndex(2);
              }
            }else{
              if (strpos($materia, 'Explore') !== false){
                if (strpos($dia, 'Miercoles') !== false){
                  $libro=7;
                  $objPHPExcel->setActiveSheetIndex(7);
                }else{
                  $libro=6;
                 $objPHPExcel->setActiveSheetIndex(6);
                }
            }else{
              if (strpos($materia, 'Explores') !== false){
                  $libro=13;
                 $objPHPExcel->setActiveSheetIndex(13);
                }else{
                  if (strpos($dia, 'Miercoles') !== false){
                  $libro=1;
                  $objPHPExcel->setActiveSheetIndex(1);     
                }else{
                  $libro=0;
                  $objPHPExcel->setActiveSheetIndex(0);
                }
              }
              
            }
          }
        }

          $objPHPExcel->setActiveSheetIndex(10);
          /*$objPHPExcel->getActiveSheet()->setCellValue('C4', $ciclo);*/
          $objPHPExcel->getActiveSheet()->setCellValue('D4', 'ESTUDIANTES '.$_GET["idHorario"]);
          $objPHPExcel->getActiveSheet()->setCellValue('C6', $_GET["idMateria"]);
          $objPHPExcel->getActiveSheet()->setCellValue('G6', $_GET["idProf"]);

          $objPHPExcel->setActiveSheetIndex(12);
          /*$objPHPExcel->getActiveSheet()->setCellValue('C4', $ciclo);*/
          $objPHPExcel->getActiveSheet()->setCellValue('D4', 'HOJA DE DONES '.$_GET["idHorario"]);
          $objPHPExcel->getActiveSheet()->setCellValue('C6', $_GET["idMateria"]);
          $objPHPExcel->getActiveSheet()->setCellValue('G6', $_GET["idProf"]);

          $objPHPExcel->setActiveSheetIndex($libro);
          /*$objPHPExcel->getActiveSheet()->setCellValue('F4', $ciclo);*/
          $objPHPExcel->getActiveSheet()->setCellValue('F5', 'NOMINA '.$_GET["idHorario"]);
          $objPHPExcel->getActiveSheet()->setCellValue('C8', $_GET["idMateria"]);
          $objPHPExcel->getActiveSheet()->setCellValue('Q8', $_GET["idProf"]);


          if(isset($materiaHorario)){

            $item = "productos";
            $valor = $materiaHorario;
            $ciclo = $_SESSION['ciclo'];
          }else{

            $item = null;
            $valor = null;
            $ciclo = $_SESSION['ciclo'];
          }

          $respuestaEstudiante = ControladorVentas::ctrMostrarVentas1($item, $valor, $ciclo);

          /*Consulta
          $sql = "SELECT id_cliente FROM Ventas WHERE $item like :$item  ORDER BY id ASC ";
          $resultado = $mysqli->query($sql);*/

          $fila = 15; //Establecemos en que fila inciara a imprimir los datos

          //Recorremos los resultados de la consulta y los imprimimos

          /* while($rows = $resultado->fetch_assoc()){ */
  
          foreach ($respuestaEstudiante as $key => $value) {
            if ($fila == 35){
              $fila=49;
            }

            $numA=$num;
            $numT=10;

            $a2=$value["A2"];
            $a3=$value["A3"];
            $a4=$value["A4"];
            $a5=$value["A5"];
            $a6=$value["A6"];
            $a7=$value["A7"];
            $a8=$value["A8"];
            $a9=$value["A9"];
            $a10=$value["A10"];
            $a11=$value["A11"];
            $a12=$value["A12"];
            $a14=$value["A14"];

            $totA1=$a2+$a3+$a4+$a5+$a6+$a7+$a8+$a9+$a10+$a12;
            if ($totA1==0){
              $numA=1;
            }
            $totA=$a2+$a3+$a4+$a5+$a6+$a7+$a8+$a9+$a10+$a11+$a12;
            $totA=$totA/$numA;

            if ($a2==0){
              $a2="";
            }
            if ($a3==0){
              $a3="";
            }
            if ($a4==0){
              $a4="";
            }
            if ($a5==0){
              $a5="";
            }
            if ($a6==0){
              $a6="";
            }
            if ($a7==0){
              $a7="";
            }
            if ($a8==0){
              $a8="";
            }
            if ($a9==0){
              $a9="";
            }
            if ($a10==0){
              $a10="";
            }
            if ($a11==0){
              $a11="";
            }
            if ($a12==0){
              $a12="";
            }
            if ($a14==0){
              $a14="";
            }



            $t2=$value["T2"];
            $t3=$value["T3"];
            $t4=$value["T4"];
            $t5=$value["T5"];
            $t6=$value["T6"];
            $t7=$value["T7"];
            $t8=$value["T8"];
            $t9=$value["T9"];
            $t10=$value["T10"];
            $t11=$value["T11"];
            $t12=$value["T12"];
            
            if ($totT1==0){
              $numT=1;
            }
            
            $totT1=$t2+$t3+$t4+$t5+$t6+$t7+$t8+$t9+$t10;
            $totT=$t2+$t3+$t4+$t5+$t6+$t7+$t8+$t9+$t10+$t11;
            $totT=$totT/$numT;

            $notaFinal=($totA+$totT+$t12)/3;

            if ($t2==0){
              $t2="";
            }
            if ($t3==0){
              $t3="";
            }
            if ($t4==0){
              $t4="";
            }
            if ($t5==0){
              $t5="";
            }
            if ($t6==0){
              $t6="";
            }
            if ($t7==0){
              $t7="";
            }
            if ($t8==0){
              $t8="";
            }
            if ($t9==0){
              $t9="";
            }
            if ($t10==0){
              $t10="";
            }
            if ($t11==0){
              $t11="";
            }
            if ($t12==0){
              $t12="";
            }

            
            
            /*$id_cli = $value['id_cliente'];
            /*$sql1 = "SELECT nombre,apellido FROM usuarios where usuario = $id_cli";*/

            /*$itemCliente = "usuario";
            $valorCliente = $value["id_cliente"];

            $respuestaCliente = ControladorUsuarios::ctrMostrarUsuarios($itemCliente, $valorCliente); */

            $itemPersona = "RollId";
            $valorPersona = $value["id_cliente"];

            $respuestaPersona = ControladorPersonas::ctrMostrarPersonas($itemPersona, $valorPersona);


            /*$resultado1 = $mysqli->query($sql1);
            $rows1 = $resultado1->fetch_assoc(); */

            $nom = $respuestaPersona['nombre'];
            $app = $respuestaPersona['apellido'];
            $cel = $respuestaPersona['Telefono'];
            $fnac = $respuestaPersona['DOB'];
            $ecivil = $respuestaPersona['estadocivil'];
            $msirve = $respuestaPersona['ministerios'];
            $Baut = $respuestaPersona['Bautizo'];
            $Disc = $respuestaPersona['Discipulado'];
            $Igle = $respuestaPersona['Iglesia'];
            $Encuen = $respuestaPersona['encuentros'];
            $Minis = $respuestaPersona['ministerios'];
            $Don1 = $respuestaPersona['don1'];
            $Don2 = $respuestaPersona['don2'];
            $Don3 = $respuestaPersona['don3'];


            if ($fila < 69){
              echo $app." ".$nom;
              echo '<br>';

              $objPHPExcel->setActiveSheetIndex(10);
              $fila1=$fila-5;
              if ($fila >= 35){
                $fila1=$fila-10;
              }
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila1, $nom);
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila1, $app);
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila1, $cel);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila1, $fnac);
              $objPHPExcel->getActiveSheet()->setCellValue('F'.$fila1, $Baut);
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila1, $Disc);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila1, $Igle);
              $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila1, $Encuen);
              $objPHPExcel->getActiveSheet()->setCellValue('k'.$fila1, $Minis);


              $objPHPExcel->setActiveSheetIndex(12);
              $fila1=$fila-5;
              if ($fila >= 35){
                $fila1=$fila-10;
              }
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila1, $nom);
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila1, $app);
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$fila1, $cel);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$fila1, $fnac);
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila1, $ecivil);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila1, $msirve);
              $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila1, $Baut);
              $objPHPExcel->getActiveSheet()->setCellValue('J'.$fila1, $Disc);
              $objPHPExcel->getActiveSheet()->setCellValue('L'.$fila1, $Don1);
              $objPHPExcel->getActiveSheet()->setCellValue('M'.$fila1, $Don2);
              $objPHPExcel->getActiveSheet()->setCellValue('N'.$fila1, $Don3);

              $objPHPExcel->setActiveSheetIndex($libro);
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$fila, $nom);
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$fila, $app);

              if (true){
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$fila, $a2);
              $objPHPExcel->getActiveSheet()->setCellValue('I'.$fila, $a3);
              $objPHPExcel->getActiveSheet()->setCellValue('K'.$fila, $a4);
              $objPHPExcel->getActiveSheet()->setCellValue('M'.$fila, $a5);
              $objPHPExcel->getActiveSheet()->setCellValue('O'.$fila, $a6);
              $objPHPExcel->getActiveSheet()->setCellValue('Q'.$fila, $a7);
              $objPHPExcel->getActiveSheet()->setCellValue('S'.$fila, $a8);
              $objPHPExcel->getActiveSheet()->setCellValue('V'.$fila, $a9);
              $objPHPExcel->getActiveSheet()->setCellValue('X'.$fila, $a10);
              $objPHPExcel->getActiveSheet()->setCellValue('Z'.$fila, $a14);
              $objPHPExcel->getActiveSheet()->setCellValue('AA'.$fila, $a11);
              $objPHPExcel->getActiveSheet()->setCellValue('AC'.$fila, $a12);
              $objPHPExcel->getActiveSheet()->setCellValue('AD'.$fila, $totA);
              $objPHPExcel->getActiveSheet()->setCellValue('AE'.$fila, $totT);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$fila, $t2);
              $objPHPExcel->getActiveSheet()->setCellValue('J'.$fila, $t3);
              $objPHPExcel->getActiveSheet()->setCellValue('L'.$fila, $t4);
              $objPHPExcel->getActiveSheet()->setCellValue('N'.$fila, $t5);
              $objPHPExcel->getActiveSheet()->setCellValue('P'.$fila, $t6);
              $objPHPExcel->getActiveSheet()->setCellValue('R'.$fila, $t7);
              $objPHPExcel->getActiveSheet()->setCellValue('T'.$fila, $t8);
              $objPHPExcel->getActiveSheet()->setCellValue('W'.$fila, $t9);
              $objPHPExcel->getActiveSheet()->setCellValue('Y'.$fila, $t10);
              $objPHPExcel->getActiveSheet()->setCellValue('AB'.$fila, $t11);
              $objPHPExcel->getActiveSheet()->setCellValue('AD'.$fila, $t12);
              $objPHPExcel->getActiveSheet()->setCellValue('AF'.$fila, $t12);
              $objPHPExcel->getActiveSheet()->setCellValue('AG'.$fila, $notaFinal);
              }
            }

            
            $fila++; //Sumamos 1 para pasar a la siguiente fila

          }


          $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

          
          //Forzar descarga

          $archivo=$materiaHorario.".xlsx";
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

