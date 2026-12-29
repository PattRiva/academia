<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Consulta
      
      <small>Panel Administrativo</small>
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Consulta</li>
    
    </ol>

  </section>

  <section class="content">


     <div class="col-lg-12">

      <?php
      if($_SESSION["perfil"] =="Estudiant" || $_SESSION["perfil"] == "Mixt"){
         echo '<div class="box box-success">

                   <div class="box-header">

                      <li><a href="https://linktr.ee/academiabiblicaian" target="_blank" > Información para  el Estudiantes</a></li>
                   </div>

                </div>

                ';
        }

        if($_SESSION["perfil"] =="Estudiante" || $_SESSION["perfil"] == "Mixto"){
         echo '<div class="box box-success">

                <div class="login-logo">

                  <img src="vistas/img/plantilla/inicio2.png" class="img-responsive" style="padding:30px 100px 0px 100px">

                </div>

              </div>';
        }

      ?>
     </div>

    <div class="col-lg-12">

      <?php
      if($_SESSION["perfil"] =="Maestr" || $_SESSION["perfil"] == "Mixt"){
         echo '<div class="box box-success">

                   <div class="box-header">

                      <li><a href="https://linktr.ee/MaestrosABIAN" target="_blank" > Información para  el Maestro</a></li>
                   </div>

                </div>';
        }
      ?>
     </div>


    <div class="row">
      
    <?php

      if (isset($_GET["idCiclo"])){
         $_SESSION["ciclo2"]=$_GET["idCiclo"];
         $ciclos1=$_SESSION["ciclo2"];
      }else{
         $_SESSION["ciclo2"]=$_SESSION["ciclo"];
         $ciclos1=$_SESSION["ciclo2"];
      }

    if($_SESSION["perfil"] =="Administrador"){

      include "inicio/cajas-superiores.php";

    }

    ?>

    </div> 

        <?php if($_SESSION["perfil"] =="Administrador"){ ?>

          <div class="box-header with-border">

               <div class="col-md-2">
                   <select  class="form-control input-lg" id="editarCiclo" name="editarCiclo" onchange="ciclo(this.value)">
                      
                      <option value=""><?php echo "$ciclos1"?></option>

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

        <?php } ?>

<div class="box">

<div class="box-body">
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
        <thead>
         <tr>
           <th>Materia</th>
           <th>Dom 07:50</th>
           <th>Dom 09:20</th>
           <th>Dom 11:00</th>
           <th>Dom 11:00 jóv</th>
           <th>Dom 12:40</th>
           <th>Mie 10:00</th>
           <th>Mie 19:00</th>
           <th>Jue 19:00</th>
         </tr> 
        </thead>
        <tbody>
          <?php

              $item = null;
              $item1 = null;
              $valor = null;
              $valor1 = null;
              $orden = "orden";

              $cursos = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);

             foreach ($cursos as $key => $value){
                  $tot=0;
                  $totaprobado=0;
                  $prod=$value["materia"]." ".$value["horario"]." ".$value["paralelo"];
                  $valor=$prod;
                  $item="productos";
                  $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclos1);
                  $conteo=count($productos);
                  $tot=$tot+$conteo;

                  $valor=$prod;
                  $item="productos1";
                  $productos = ControladorVentas::ctrMostrarVentas($item, $valor,$ciclos1);
                  $conteo1=count($productos);
                  $totaprobado=$totaprobado+$conteo1;

                  $tabla="cursos";
                  $item1="inscritos";
                  $valor1=$tot;
                  $item2="id";
                  $valor2=$value["id"];
                  
                  $suma = ModeloCursos::mdlActualizarCurso($tabla, $item1, $valor1, $item2, $valor2);

                  $tabla="cursos";
                  $item1="aprobados";
                  $valor1=$totaprobado;
                  $item2="id";
                  $valor2=$value["id"];
                  
                  $suma = ModeloCursos::mdlActualizarCurso($tabla, $item1, $valor1, $item2, $valor2);

              }

              $item  = 'grupo';
              $valor = null;
              $item1  = null;
              $valor1 = null;
              $orden = null;

              $informe = ControladorCursos::ctrMostrarCursos($item, $valor, $item1, $valor1, $orden);

               foreach ($informe as $key => $value){
                  echo ' <tr>
                                <td>'.$value["materia"].'</td>       
                                <td>'.$value["Dom8"].'</td> 
                                <td>'.$value["Dom9"].'</td>
                                <td>'.$value["Dom11"].'</td>
                                <td>'.$value["Dom11j"].'</td> 
                                <td>'.$value["Dom12"].'</td> 
                                <td>'.$value["Mie10"].'</td>
                                <td>'.$value["Mie19"].'</td>
                                <td>'.$value["Juev19"].'</td>' ;         
                    echo '</tr>';
                }   
          ?> 
        </tbody>
       </table>
      </div>   
      </div>     


     <div class="row">
       


        <div class="col-lg-6">

          <?php

          if($_SESSION["perfil"] =="Administrador"){
          
           include "reportes/productos-mas-vendidos.php";

         }

          ?>

        </div>

         <div class="col-lg-6">

          <?php

          if($_SESSION["perfil"] =="Administrador1"){
          
           include "inicio/productos-recientes.php";

         }

          ?>

        </div>

  

     </div>

  </section>
 
</div>
