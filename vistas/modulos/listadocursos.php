<?php


if(strpos($perfil, "Auxiliar") !== false ){
  $entrega=1;
  $inicio=1;
}else{
  $inicio=2;
  $entrega=12;
}
if(strpos($perfil, "Administrador") !== false ){
  $inicio=1;
  $entrega=12;
}

?>
<div class="content-wrapper">

  <section class="content-header">


          <?php $ciclo = $_SESSION['ciclo'];
                $ciclo=$_SESSION["ciclo2"];
                if ($_SESSION['usuario'] == '1234567890'){
                  $ciclo = "3er Ciclo / 2024";
                }
                if ($_SESSION['usuario'] == 'ciclo1'){
                  $ciclo = "Ciclo 1 / 2025";
                }

           ?>
    
    <h1>
      
      Listado de Estudiantes
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      <li><a href="index.php?ruta=cursos&idCiclo=<?php echo $ciclo ?>"><i ></i> Cursos</a></li>
      
      <li class="active">Listado Estudiantes</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header with-border">
  
        <?php
          $itemCiclo = "ciclo";
          $valorCiclo = $ciclo;

          

          $respuestaCiclo = ControladorCiclos::ctrMostrarCiclos($itemCiclo, $valorCiclo);

          $fechaim = $respuestaCiclo["fechami"];
          $fechaid = $respuestaCiclo["fechadi"];
          $fechavm = $respuestaCiclo["feriadom1"];
          $fechavd = $respuestaCiclo["feriadod1"];
          $fechavm1 = $respuestaCiclo["feriadom2"];
          $fechavd1 = $respuestaCiclo["feriadod2"];
          $fechavm2 = $respuestaCiclo["feriadom3"];
          $fechavd2 = $respuestaCiclo["feriadod3"];
  

        $maestro = $_GET['idMaestro'];
        $materiaHorario=$_GET['idMateria']." ".$_GET['idHorario']." ".$_GET['idParalelo'];
        echo $materiaHorario;
        $pos=strpos($_GET['idHorario'],"Domingo");
        if($pos !== false){
          //$vaca=new DateTime("2024/11/03");
          //$fech_ini=new DateTime("2024/08/25");
          $vaca=new DateTime($fechavd);
          $vaca1=new DateTime($fechavd1);
          $vaca2=new DateTime($fechavd2);
          $fech_ini=new DateTime($fechaid);
          if(strpos($perfil, "Administrador") !== false ){
            $fech_ini=$fech_ini->sub(new DateInterval('P7D'));
          }
        }else{
          //$vaca=new DateTime("2024/10/30");
          //$fech_ini=new DateTime("2024/08/28");
          $vaca=new DateTime($fechavm);
          $vaca1=new DateTime($fechavm1);
          $vaca2=new DateTime($fechavm2);
          $fech_ini=new DateTime($fechaim);
          if(strpos($perfil, "Administrador") !== false ){
            $fech_ini=$fech_ini->sub(new DateInterval('P7D'));
          }
        }

        $fech_ini=$fech_ini->sub(new DateInterval('P7D'));
        ?>

      </div>

<div class="box-body">
       <div class="card card-primary card-outline">
          <div class="card-body">
            <h4>Notas</h4>
            <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
                  <?php for ($i = $inicio; $i <= $entrega; $i++) {
                   $fech_ini=$fech_ini->add(new DateInterval('P7D'));
                   if ($fech_ini==$vaca){
                      $fech_ini=$fech_ini->add(new DateInterval('P7D'));
                   }
                   if ($fech_ini==$vaca1){
                      $fech_ini=$fech_ini->add(new DateInterval('P7D'));
                   }
                   if ($fech_ini==$vaca2){
                      $fech_ini=$fech_ini->add(new DateInterval('P7D'));
                   }
                   $dia=$fech_ini->format('d');
                   $mes=$fech_ini->format('m');
                   $anio=$fech_ini->format('y');
                   switch($mes){
                     case 1: $mes="Ene"; break;
                     case 2: $mes="Feb"; break;
                     case 3: $mes="Mar"; break;
                     case 4: $mes="Abr"; break;
                     case 5: $mes="May"; break;
                     case 6: $mes="Jun"; break;
                     case 7: $mes="Jul"; break;
                     case 8: $mes="Ago"; break;
                     case 9: $mes="Sep"; break;
                     case 10: $mes="Oct"; break;
                     case 11: $mes="Nov"; break;
                     case 12: $mes="Dic"; break;
                    }
                    $lecciones = array("Lección 6","Lección 7", "Lección 8", "Lección 9", "Lección 10");
                   if ($_GET['idMateria']=="Viviendo en Plenitud"){
                      $lecciones = array("Lección 6","Lección 7", "Lección 8", "Test D.E.", "Lección 10 - Ministración");
                   }
                   if ($_GET['idMateria']=="Discipulado1"){
                      $lecciones = array("Lección 6 & 7","Lección 8", "Lección 9", "Lección 10","Lección 11");
                   }
                          $j=$i-1;
                          switch ($i) {
                              case 1:
                                  $tt= "<h5>Entrega de Materiales</h5><h5>Intro & Instruc.</h5>";
                                  break;
                              case 12:
                                  $tt= "<h5>Evaluación y Cierre</h5>";
                                  break;
                              case 13:
                                  $tt= "<h5>Cierre y Entrega</h5><h5>de Notas </h5>";
                                  break;
                              case 7:
                                  $tt= "<h5>".$lecciones[0]."</h5>";
                                  break;
                              case 8:
                                  $tt= "<h5>".$lecciones[1]."</h5>";
                                  break;
                              case 9:
                                  $tt= "<h5>".$lecciones[2]."</h5>";
                                  break;
                              case 10:
                                  $tt= "<h5>".$lecciones[3]."</h5>";
                                  break;
                              case 11:
                                  $tt= "<h5>".$lecciones[4]."</h5>";
                                  break;
                              case 14:
                                  $tt= "<h5>Salida Evangelistica</h5>";
                                  break;
                              default:
                                  $tt= "<h5>Lección ".$j."</h5>";
                                  break;

                          }


                   $Nomtab=$dia ."-".$mes."-". $anio." ". $tt;


                   $vartab="#tab_".$i;
                   if ($i == 1){ ?>
                      <li class="nav-item"><a class="nav-link active" href="<?php echo $vartab ?>" data-toggle="tab" aria-selected="true"><?php echo $Nomtab ?></a></li>
<?php
                   }else{ ?>
                      <li class="nav-item"><a class="nav-link" href="<?php echo $vartab ?>" data-toggle="tab"><?php echo $Nomtab ?></a></li>

<?php
                   }
 ?>
                                 
                   <?php
}
                  $pos1=strpos($_GET['idMateria'],"Pasos");
                  if(strpos($perfil, "Auxiliar") !== false){

                    }else{
                      if($pos1 !== false){ 
                    ?>

                    <li class="nav-item"><a class="nav-link active" href="<?php echo "#tab_14" ?>" data-toggle="tab" aria-selected="true"><?php echo "Salida Evangelistica" ?></a></li>
                    <?php } 
                  }?>

            </ul>
              <div class="tab-content">
                  <?php for ($i = 1; $i <= 15; $i++) {
                   if ($i==12){$Tareatit="Evaluación";}else{$Tareatit="Tarea";}
                   if ($i==1){$Asistit="Entrega";}else{$Asistit="Asistencia";}
                   $Tareatab="T".$i;
                   $Asistab="A".$i;
                   $vartab="tab_".$i;
                   $idTable="sample_data".$i;
                   
                  ?>

                  <div  class="tab-pane" id="<?php echo $vartab ?>">
                      <div class="box-body" >
                        <?php
                          $j=$i-1;
                          switch ($i) {
                              case 1:
                                  echo "<h1>Entrega de Materiales - Intro & Instruc. </h1>";
                                  break;
                              case 12:
                                  echo "<h1>Evaluación</h1>";
                                  break;
                              case 13:
                                  echo "<h1>Cierre y Entrega de Notas </h1>";
                                  break;
                              case 7:
                                  echo "<h1>".$lecciones[0]."</h1>";
                                  break;
                              case 8:
                                  echo "<h1>".$lecciones[1]."</h1>";
                                  break;
                              case 9:
                                  echo "<h1>".$lecciones[2]."</h1>";
                                  break;
                              case 10:
                                  echo "<h1>".$lecciones[3]."</h1>";
                                  break;
                              case 11:
                                  echo "<h1>".$lecciones[4]."</h1>";
                                  break;
                              case 14:
                                  echo "<h1>Salida Evangelistica</h1>";
                                  break;
                              default:
                                  echo "<h1>Lección ".$j."</h1>";
                                  break;

                          }
                        ?>
                        
                       <table id="<?php echo $idTable ?>" class="table table-bordered table-striped dt-responsive" width="100%">
                         
                        <thead>
                         
                         <tr>
                           
                           <th style="width:10px">#</th>
                           <th>Estudiante</th>
                           <th><?php echo $Asistit ?></th>
                           <?php if ($i>1 and $i<13){ ?>
                           <th><?php echo $Tareatit ?></th>
                            <?php } ?>
                           <th>.</th>

                         </tr> 

                        </thead>

                        <tbody>

                        <?php

                          if(isset($materiaHorario)){

                            $item = "productos";
                            $valor = $materiaHorario;
                            $ciclo = $ciclo;

                          }else{

                            $item = null;
                            $valor = null;
                            $ciclo = $ciclo;

                          }

                          $respuestaEstudiante = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);

                          foreach ($respuestaEstudiante as $key => $value) {
                           
                           echo '<tr>

                                  <td>'.$value["id"].'</td>';

                                  $itemCliente = "RollId";
                                  $valorCliente = $value["id_cliente"];

                                  $respuestaCliente = ControladorPersonas::ctrMostrarPersonas($itemCliente, $valorCliente);

                                  echo '<td>'.$respuestaCliente["apellido"]."  ".$respuestaCliente["nombre"].'</td>';


                                  $pos=strpos($value["productos"],":",8);
                                  $pos1=strpos($value["productos"],",",35);
                                  $prod=substr($value["productos"],$pos+2,$pos1-$pos-3);
  

                                  echo '<td>'.$value["$Asistab"].'</td>';     

                                  if ($i>1 and $i<13){

                                    echo '<td>'.$value["$Tareatab"].'</td>';

                                  }
                                  
                                  echo '

                                  <td>

                                    <div class="btn-group">';

                                      if(strpos($perfil, "Administrador1") !== false ){

                                      echo '<button class="btn btn-warning btnEditarNotas" idAA="'.$Asistab.'" idTT="'.$Tareatab.'" idNota="'.$value["id"].'" data-toggle="modal" data-target="#modalEditarNotas"><i class="fa fa-pencil"></i></button>';

                                      }

                                    echo '</div>  

                                  </td>

                                </tr>';
                            }

                        ?>
                               
                        </tbody>

                       </table>
                    </div>
                  </div>
                  <?php
}
                  ?>

                  <!-- /.tab-pane -->
                </div>
            
          </div>
          <!-- /.card -->
        </div>


      

<br>

<?php if(strpos($perfil, "Administrador") !== false  || strpos($perfil, "Maestro") !== false ){ ?>

        
       <table class="table table-bordered table-striped dt-responsive tablasC" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>ID</th>
           <th>Estudiante</th>
            <?php if(strpos($perfil, "Administrador") !== false ) { ?>
              <th>Próximo Nivel</th>
            <?php } ?>
           <th>Teléfono</th>
           <th>Promedio Asistencia</th>
           <th>Promedio Tarea</th>
           <th>Evaluación</th>
           <th>Nota Final</th>
           <th>Estado</th>
           <th>Perfil Estudiante
           </th>
         </tr> 

        </thead>

        <tbody>

        <?php

          if(isset($materiaHorario)){

            $item = "productos";
            $valor = $materiaHorario;
            $ciclo = $ciclo;

          }else{

            $item = null;
            $valor = null;
            $ciclo = $ciclo;

          }

          $respuestaEstudiante = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);

          foreach ($respuestaEstudiante as $key => $value) {


            $ciclo=$value["ciclo"]; 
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
                  $horario=substr($prod,$pos,23);
                  $paralelo=substr($prod,-1);
              }
                
            } else {
                $pos=strpos($prod,"Domingo",1);
                $materia=substr($prod,0,$pos-1);
                $lenmateria=strlen($materia);
                $horario=substr($prod,$pos,$lenprod-$lenmateria-3);
                $paralelo=substr($prod,-1);
            }
            $itemMateria = "nombre";
            $valorMateria = $materia;
            $orden="Orden";

            $respuestaMateria = ControladorMateria::ctrMostrarMateria($itemMateria, $valorMateria, $orden);
            $materia1=$respuestaMateria["proximo"];



           
           echo '<tr>

                  <td>'.($key+1).'</td>
                  <td>'.$value["id_cliente"].'</td>';

                  $itemCliente = "usuario";
                  $valorCliente = $value["id_cliente"];

                  $respuestaCliente = ControladorUsuarios::ctrMostrarUsuarios($itemCliente, $valorCliente);
                  $iduser = $respuestaCliente["id"];
                  $idmateria = $respuestaCliente["materia"];

                  $item  = "RollId";
                  $valor = $value["id_cliente"];
                  $persona = ControladorPersonas::ctrMostrarPersonas($item, $valor);
                  echo '<td>'.$persona["apellido"]."  ".$persona["nombre"].'</td>';

                  if(strpos($perfil, "Administrador") !== false ) { 
                    if($value["proximo"] != 0){

                        echo '<td><button class="btn btn-success btn-xs btnActivarProx" idProx="'.$value["id"].'" idMateria="'.$materia.'" idMateria1="'.$materia1.'" idUsuario="'.$value["id_cliente"].'" estadoProx="0">'.$idmateria.'</button></td>';

                      }else{

                        echo '<td><button class="btn btn-danger btn-xs btnActivarProx" idProx="'.$value["id"].'" idMateria="'.$materia.'" idMateria1="'.$materia1.'" idUsuario="'.$value["id_cliente"].'" estadoProx="1">'.$idmateria.'</button></td>';

                      } 
                    }



                  echo '<td>'.$persona["Telefono"].'</td>';


                  $pos=strpos($value["productos"],":",8);
                  $pos1=strpos($value["productos"],",",35);
                  $prod=substr($value["productos"],$pos+2,$pos1-$pos-3);

                 
                  $Prom1=($value["A2"]+$value["A3"]+$value["A4"]+$value["A5"]+$value["A6"]+$value["A7"]+$value["A8"]+$value["A9"]+$value["A10"]+$value["A12"]);

                  if ($Prom1==0){
                    $PromA=$value["A11"];
                  }else{
                    $PromA=($value["A2"]+$value["A3"]+$value["A4"]+$value["A5"]+$value["A6"]+$value["A7"]+$value["A8"]+$value["A9"]+$value["A10"]+$value["A11"]+$value["A12"]+$value["A13"]);
                  }

                  if ($prod=="Mis Primeros Pasos"){
                    $PromA=$PromA/12;
                  }else{
                    if ($Prom1==0){
                        $PromA=$PromA;
                    }else{
                      $PromA=$PromA/11;
                    }
                  }

                  $PromA=round($PromA,0);

                  $Prom2=($value["T2"]+$value["T3"]+$value["T4"]+$value["T5"]+$value["T6"]+$value["T7"]+$value["T8"]+$value["T9"]+$value["T10"]);

                  if ($Prom2==0){
                    $PromT=$value["T11"];
                  }else{
                    $PromT=($value["T2"]+$value["T3"]+$value["T4"]+$value["T5"]+$value["T6"]+$value["T7"]+$value["T8"]+$value["T9"]+$value["T10"]+$value["T11"])/10;
                  }

                  $PromT=round($PromT,0);
                  $Eval=round($value["T12"],0);
                  $Total=round(($PromA+$PromT+$Eval)/3,0);

                  if ($Total >= 75){
                    $Estado="APROBADO";
                  }else{
                    $Estado="EN CURSO";
                  }
                  $ciclonota=$_SESSION["ciclo"];
                  
                  if ($Estado == "APROBADO" and $ciclo==$ciclonota and $materia!=$materia1){
                    $tabla = "usuarios";
                    $item1 = "materia";
                    $valor1 = $materia1;
                    $item2 = "usuario";
                    $valor2 = $value["id_cliente"];
                    $aprobado = ModeloUsuarios::mdlActualizarUsuario($tabla, $item1, $valor1, $item2, $valor2);

                    $tabla = "ventas";
                    $item1 = "proximo";
                    $valor1 = 1;
                    $item2 = "id";
                    $valor2 = $value["id"];
                    $respuesta = ModeloVentas::mdlActualizarVenta($tabla, $item1, $valor1, $item2, $valor2);
                  }

                    /*$tabla = "ventas";
                    $item1 = "maestro";
                    $valor1 = $maestro;
                    $item2 = "id";
                    $valor2 = $value["id"];
                    $respuesta = ModeloVentas::mdlActualizarVenta($tabla, $item1, $valor1, $item2, $valor2);*/

                  $calcEstado = ControladorVentas::ctrEditarEstado($value["id"],$Estado);

                  echo '

                  <td>'.$PromA.'</td>
                  <td>'.$PromT.'</td>
                  <td>'.$Eval.'</td>
                  <td>'.$Total.'</td>';
                  if ($Estado == "APROBADO"){
                    echo '<td style=" color: green" >'.$Estado.'</td>';
                  }else{
                    echo '<td style=" color: red" >'.$Estado.'</td>';
                  }

                  echo '<td>

                        <div class="btn-group">';

                        /*if($_GET[idMateria] == "Viviendo en Plenitud"){*/

                        echo '<button class="btn btn-primary btnEditarDon" idUsuario="'.$value["id_cliente"].'" data-toggle="modal" data-target="#modalEditarDon"><i class="fa fa-book"></i></button>';
                        if(strpos($perfil, "Administrador") !== false ){
                          echo '<button class="btn btn-info btnEditarUsuario1" idUsuariom="'.$value["id_cliente"].'" data-toggle="modal" data-target="#modalEditarMateria"><i class="fa fa-bars"></i></button>';
                        }
                        
                                      

                        /*}*/


                        echo '</div>  

                                  </td>

                </tr>';
            }

        ?>
               
        </tbody>

       </table>

     <?php } ?>
       

      </div>

    </div>

  </section>

</div>





<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarDon" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Editar Personas</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">

            <!-- ENTRADA PARA EL NOMBRE -->
            
            <div class="form-group">
              <div> Nombre </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="editarNombre" name="editarNombre" value=""  readonly>
                <input type="hidden" class="form-control input-lg" id="editarid1" name="editarid1" value="">

              </div>

            </div>
            <!-- ENTRADA PARA EL APELLIDO -->
            
            <div class="form-group">
              <div> Apellido</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="editarApellido" name="editarApellido" value="" readonly>

              </div>

            </div>
            <!-- ENTRADA PARA EL ID -->
            
            <div class="form-group">
              <div> ID </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-address-card-o"></i></span> 

                <input type="text" class="form-control input-lg" id="editarid" name="editarid" value="" readonly >

              </div>

            </div>

            <!-- ENTRADA PARA EL TELEFONO -->
            
            <div class="form-group">
              <div> Celular/Whatsapp </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-mobile"></i></span> 

                <input type="text" class="form-control input-lg" id="editarcel" name="editarcel" value="" readonly>

              </div>

            </div>

            <!-- ENTRADA PARA LA FECHA DE NACIMIENTO -->
          
            <div class="form-group">
              <div> Fecha de Nacimiento </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span> 

                <input type="text" class="form-control input-lg" name="editarfechanacimiento" id="editarfechanacimiento"  data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required readonly>

              </div>

            </div>

            <!-- ENTRADA EDAD -->
          
            <div class="form-group">
              <div> Edad </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span> 

                <input type="text" class="form-control input-lg" name="editaredad" id="editaredad"  required readonly>

              </div>

            </div>
            
          <!-- ENTRADA PARA SECTOR -->
            
            <div class="form-group">
              <div> Sector donde vive</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-bullseye"></i></span> 

                <input type="text" class="form-control input-lg" id="editarSector" name="editarSector" value="" readonly>

              </div>

            </div>

            <!-- ENTRADA PARA ESTADO CIVIL -->
            
            <div class="form-group">
              <div> Estado Civil</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-heart-o"></i></span> 

                <input type="text" class="form-control input-lg" id="editarestadocivil" name="editarestadocivil" value="" readonly>

              </div>

            </div>

            <!-- ENTRADA DISCIPULADO -->
            
            <div class="form-group">
              <div> Discipulado</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <input type="text" class="form-control input-lg" id="editardiscipulado" name="editardiscipulado" value="" readonly>

              </div>

            </div>

            <!-- ENTRADA BAUTIZO -->
            
            <div class="form-group">
              <div> Es usted Bautizado en una Iglesia Cristiana?</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-circle-thin"></i></span> 

                <input type="text" class="form-control input-lg" id="editarbautizo" name="editarbautizo" value="" readonly>

              </div>

            </div>

            <!-- ENTRADA PARA IGLESIA -->
            
            <div class="form-group">
              <div> Iglesia donde estuvo antes de la Iglesia Alianza Norte </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-university"></i></span> 

                <input type="text" class="form-control input-lg" id="editariglesia" name="editariglesia" value="" required readonly>

              </div>

            </div>

            <!-- ENTRADA PARA ENCUENTROS -->
            
            <div class="form-group">
              <div> Encuentros </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-university"></i></span> 

                <input type="text" class="form-control input-lg" id="editarencuentros" name="editarencuentros" value="" required readonly>

              </div>

            </div>

            <!-- ENTRADA PARA MINISTERIOS -->
            
            <div class="form-group">
              <div> Ministerio en el que Sirve </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <input type="text" class="form-control input-lg" id="editarmin" name="editarmin" value="" required readonly>

              </div>

            </div>


            <!-- ENTRADA DE DONES -->
            
            <div class="form-group">
              <div> Don Primario </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span>

                <?php if($_GET['idMateria'] == "Viviendo en Plenitud"){ ?>

                <select class="form-control input-lg " id="editarDon1" name="editarDon1">
                  
                  <option value="">Selecionar Don Primario</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $categorias = ControladorDones::ctrMostrarDones($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>
              <?php }else{ ?>
                      <input type="text" class="form-control input-lg" id="editarDon1" name="editarDon1" value="" readonly>

              <?php } ?>

              </div>

              <div> Don Secundario </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <?php if($_GET['idMateria'] == "Viviendo en Plenitud"){ ?>

                <select class="form-control input-lg " id="editarDon2" name="editarDon2">
                  
                  <option value="">Selecionar Don Secundario</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $categorias = ControladorDones::ctrMostrarDones($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>
              <?php }else{ ?>
                      <input type="text" class="form-control input-lg" id="editarDon2" name="editarDon2" value="" readonly>

              <?php } ?>

              </div>

              <div> Don Terciario </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <?php if($_GET['idMateria'] == "Viviendo en Plenitud"){ ?>

                <select class="form-control input-lg " id="editarDon3" name="editarDon3">
                  
                  <option value="">Selecionar Don Terciario</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $categorias = ControladorDones::ctrMostrarDones($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>
              <?php }else{ ?>
                      <input type="text" class="form-control input-lg" id="editarDon3" name="editarDon3" value="" readonly>

              <?php } ?>

              </div>


          </div>

          <!-- ENTRADA DE PERTENENCIA -->

            <div class="form-group">
              <div> Pertenece A </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-circle-thin"></i></span> 

                <select class="form-control input-lg" name="editarPertenencia" required>
                  
                  <option value="" id="editarPertenencia"></option>

                  <option value="IAN">IAN</option>

                  <option value="Otra Iglesia">Otra Iglesia</option>

                </select>

              </div>

            </div>

          <!-- textarea -->
                <div class="form-group">
                  <label>Observaciones</label>
                  <textarea class="form-control" rows="3" id="editarObs" name="editarObs"></textarea>
                </div>



          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Modificar usuario</button>

        </div>

     <?php

          $editarPersonas = new ControladorPersonas();
          $editarPersonas -> ctrEditarDon();

        ?> 

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR MATERIA
======================================-->

<div id="modalEditarMateria" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Editar usuario</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">

            <!-- ENTRADA PARA EL NOMBRE -->
            
            <div class="form-group">
              <h5> Nombre: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span>

                <?php if(strpos($perfil, "Administrador") !== false ){ ?>

                <input type="text" class="form-control input-lg" id="editarNombrem" name="editarNombrem" value="" required>

                <?php } else{ ?> 

                  <input type="text" class="form-control input-lg" id="editarNombrem" name="editarNombrem" value="" required readonly>

                <?php } ?>

              </div>

            </div>
            <!-- ENTRADA PARA EL APELLIDO -->
            
            <div class="form-group">
              <h5> Apellido: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <?php if(strpos($perfil, "Administrador") !== false ){ ?>

                <input type="text" class="form-control input-lg" id="editarApellidom" name="editarApellidom" value="" required>

                <?php } else{ ?>
                  <input type="text" class="form-control input-lg" id="editarApellidom" name="editarApellidom" value="" required readonly>
                <?php } ?>                  

              </div>

            </div>

            <!-- ENTRADA PARA EL USUARIO -->

             <div class="form-group">
              <h5> Identificación: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-key"></i></span> 

                <input type="text" class="form-control input-lg" id="editarUsuario" name="editarUsuario" value="" readonly>

              </div>

            </div>


            <!-- ENTRADA PARA LA CONTRASEÑA -->

             <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-lock"></i></span> 

                <input type="password" class="form-control input-lg" name="editarPassword" placeholder="Escriba la nueva contraseña">

                <input type="hidden" id="passwordActual" name="passwordActual">

              </div>

            </div>

            <!-- ENTRADA PARA SELECCIONAR SU PERFIL -->


            <?php if(strpos($perfil, "Administrador") !== false ){ ?>
            <div class="form-group">
              <h5> Perfil: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" id="editarPerfil" name="editarPerfil">
                  
                  <option value="">Seleccionar Perfil></option>

                  <option value="Administrador">Administrador</option>

                  <option value="Maestro">Maestro</option>

                  <option value="Mixto">Mixto</option>

                  <option value="Estudiante">Estudiante</option>

                  <option value="Tesorero">Tesorero</option>

                  <option value="Auxiliar">Auxiliar</option>

                </select>

              </div>

            </div>
            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarPerfil" name="editarPerfil" value="" readonly>

           <?php } ?>


        <!-- ENTRADA PARA SELECCIONAR MATERIA -->
          <?php if(strpos($perfil, "Administrador") !== false ){ ?>

            <div class="form-group">
              <h5> Materia: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-book"></i></span> 

                <select class="form-control input-lg " id="editarMateria" name="editarMateria" required>
                  
                  <option value="">Selecionar Materia</option>

                  <?php

                  $item = null;
                  $valor = null;
                  $orden = "Orden";

                  $categorias = ControladorMateria::ctrMostrarMateria($item, $valor, $orden);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

            </div>
            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarMateria" name="editarMateria" value="" readonly>

           <?php } ?>

            <!-- ENTRADA PARA SELECCIONAR Horario -->

            <?php if(strpos($perfil, "Administrador") !== false ){ ?>

            <div class="form-group">
              <h5> Horario: </h5>

              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-hourglass-start"></i></span> 

                <select class="form-control input-lg" id="editarHorario" name="editarHorario">
                  
                  <option value="">Selecionar Horario</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $categorias = ControladorHorario::ctrMostrarHorario($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

            </div>
            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarHorario" name="editarHorario" value="" readonly>

           <?php } ?>

            <!-- ENTRADA PARA SELECCIONAR Ciclo Subsidio -->

            <?php if(strpos($perfil, "Administrador") !== false ){ ?>

            <div class="form-group">
              <h5> Subsidio Ciclo: </h5>

              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span> 

                <select class="form-control input-lg" id="editarCiclo" name="editarCiclo">
                  
                  <option value="">Selecionar Ciclo</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $categorias = ControladorCiclos::ctrMostrarCiclos($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["ciclo"].'">'.$value["ciclo"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

            </div>
            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarCiclo" name="editarCiclo" value="" readonly>

           <?php } ?>

            <!-- ENTRADA PARA EL VALOR SUBSIDIO -->
            <?php if(strpos($perfil, "Administrador") !== false ){ ?>
             <div class="form-group">
              <h5> Valor Subsidio: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-money"></i></span> 

                <input type="text" class="form-control input-lg" id="editarValor" name="editarValor" value="">

              </div>

            </div>

            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarValor" name="editarValor" value="" readonly>

           <?php } ?>

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Modificar usuario</button>

        </div>

     <?php

          $editarUsuario = new ControladorUsuarios();
          $editarUsuario -> ctrEditarUsuariom();

        ?> 

      </form>

    </div>

  </div>

</div>

