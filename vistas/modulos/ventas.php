<?php

$xml = ControladorVentas::ctrDescargarXML();

if($xml){

  rename($_GET["xml"].".xml", "xml/".$_GET["xml"].".xml");

  echo '<a class="btn btn-block btn-success abrirXML" archivo="xml/'.$_GET["xml"].'.xml" href="ventas">Se ha creado correctamente el archivo XML <span class="fa fa-times pull-right"></span></a>';

}

?>
<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Récord Académico
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Administrar Inscripciones</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header with-border">

        <?php

          if (isset($_GET["idCiclo"])){
             $_SESSION["ciclo2"]=$_GET["idCiclo"];
             $ciclos1=$_SESSION["ciclo2"];
          }else{
             $_SESSION["ciclo2"]=$_SESSION["ciclo"];
             $ciclos1=$_SESSION["ciclo2"];
          }

        ?>

        <?php if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Tesorero") !== false){ ?>
  
            <a href="index.php?ruta=repor-teso&ciclo=<?php echo $ciclos1; ?>"> 

              <button class="btn btn-primary">
                
                Reporte Excel

              </button>

            </a>
        <?php } ?>

        <a href="crear-venta">

            <button class="btn btn-primary">
              
              Inscripción nuevo ciclo

            </button>

          </a>
          
        
        <?php if(strpos($perfil, "Administrador") !== false){ ?>

          <div class="box-header with-border">

               <div class="col-md-2">
                   <select  class="form-control input-lg" id="editarCiclo" name="editarCiclo" onchange="cicloVenta(this.value)">
                      
                      <option value=""><?php echo "$ciclos1"?></option>

                      <?php

                      $item = null;
                      $valor = null;

                      $categorias = ControladorCiclos::ctrMostrarCiclos($item, $valor);
                      echo '<option value="Todos"> Todos </option>';
                      foreach ($categorias as $key => $value) {
                        
                        echo '<option value="'.$value["ciclo"].'">'.$value["ciclo"].'</option>';
                      }

                      ?>
      
                    </select>

             </div>
          </div>

        <?php } ?>

         <!-- <button type="button" class="btn btn-default pull-right" id="daterange-btn">
           
            <span>
              <i class="fa fa-calendar"></i> -->

              <?php

                /* if(isset($_GET["fechaInicial"])){

                  echo $_GET["fechaInicial"]." - ".$_GET["fechaFinal"];
                
                }else{
                 
                  echo 'Rango de fecha';

                } */

              ?>
           <!-- </span>

            <i class="fa fa-caret-down"></i>

         </button> -->

      </div>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablaVenta" width="100%">
         
        <thead>
         
         <tr>
           <?php if (strpos($perfil, "Administrador") !== false || strpos($perfil, "Tesorero") !== false){ 
            $perfil1=$perfil;

            ?>


           <th style="width:10px">#</th>
           <th>Ciclo</th>
           <th>Pago</th>
           <th>Id</th>
           <th>Estudiante</th>
           <th>Telef</th>
           <th>Curso</th>
           <th>Maestro</th>
           <th>Fecha Pago</th>
           <th>Referencia Pago</th>
           <th>Valor</th>
           <th>Obs</th>
           <th>Estado</th>
           <th>Acciones</th>

         <?php }else{
            $perfil1=$perfil;
          ?>

            <th style="width:10px">#</th>
           <th>Ciclo</th>
           <th>Referencia</th>
           <th>Curso</th>
           <th>Maestro</th>
           <th>Fecha</th>
           <th>Asistencia</th>
           <th>Tareas</th>
           <th>Evaluación</th>
           <th>Nota Final</th>
           <th>Estado</th>
           <th>Acciones</th>

         <?php } ?>

         </tr> 

        </thead>

       </table>

       <input type="hidden" value="<?php echo $perfil1; ?>" id="perfilOculto">
       <input type="hidden" value="<?php echo $_SESSION['usuario']; ?>" id="usuarioOculto">
       <input type="hidden" value="<?php echo $_GET["fechaInicial"] ?? ''; ?>" id="fechaInicial">
       <input type="hidden" value="<?php echo $_GET["fechaFinal"] ?? ''; ?>" id="fechaFinal">
       <input type="hidden" value="<?php echo $_SESSION['ciclo2']; ?>" id="cicloOculto">




      </div>

    </div>

  </section>

</div>

<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarVenta" class="modal fade" role="dialog">
  
 <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Modificar Inscripción</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">

            <!-- ENTRADA PARA EL CÓDIGO -->
            
            <div class="form-group">
              
              <div class="input-group">

                <input type="hidden" class="form-control input-lg" id="editarId" name="editarId" required>

              </div>

            </div>

            <!-- ENTRADA PARA SELECCIONAR CICLO -->

            <div class="form-group">
              <h5> Ciclo: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span> 

                <select class="form-control input-lg" id="editarCiclo1" name="editarCiclo1" >
                  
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


            <!-- ENTRADA PARA SELECCIONAR MATERIA -->

            <div class="form-group">
              <h5> Materia: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span>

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

            <!-- ENTRADA PARA SELECCIONAR Horario -->

            <div class="form-group">
              <h5> Horario: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="editarHorario" name="editarHorario" required>
                  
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

            <!-- ENTRADA PARA SELECCIONAR PARALELO -->

            <div class="form-group">
              <h5> Paralelo: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="editarParalelo" name="editarParalelo" required>
                  
                  <option value="">Selecionar Paralelo</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $categorias = ControladorParalelo::ctrMostrarParalelo($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

            </div>


            <!-- ENTRADA PARA SELECCIONAR PROFESOR -->

            <div class="form-group">
              <h5> Profesor: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="editarProfesor" name="editarProfesor">
                  
                  <option value="">Selecionar Profesor</option>

                  <?php

                  $item = "perfil";
                  $valor = "Maestro";

                  $categorias = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["apellido"]." ".$value["nombre"].'">'.$value["apellido"]." ".$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

            </div>

            <!-- ENTRADA PARA EL PAGO -->
            
            <div class="form-group">
              <h5> Pago: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="text" class="form-control input-lg" id="editarPago" name="editarPago" required>

              </div>

            </div>


          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Modificar Inscripción</button>

        </div>

     <?php

          $editarVenta = new ControladorVentas();
          $editarVenta -> ctrEditarVenta();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

      $eliminarVenta = new ControladorVentas();
      $eliminarVenta -> ctrEliminarVenta();

?>


