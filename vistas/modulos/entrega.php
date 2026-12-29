<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Entrega Material
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Entrega Material</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header with-border">
  
        <a href="lecturaqr">

          <button class="btn btn-primary">
            
            Lectura QR

          </button>

        </a>

        <?php

          if (isset($_GET["idCiclo"])){
             $_SESSION["ciclo2"]=$_GET["idCiclo"];
             $ciclos1=$_SESSION["ciclo2"];
          }else{
             $_SESSION["ciclo2"]=$_SESSION["ciclo1"];
             $ciclos1=$_SESSION["ciclo2"];
          }
          if ($_SESSION["usuario"]=='1707593750'){
        ?>


          <div class="box-header with-border">

               <div class="col-md-2">
                   <select  class="form-control input-lg" id="editarCiclo" name="editarCiclo" onchange="cicloEntrega(this.value)">
                      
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

 <?php  } ?>

      </div>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablaEntrega" width="100%">
         
        <thead>
         
         <tr>
           <?php  
            $perfil1="Administrador";
            ?>
           <th>Ciclo</th>
           <th>Entregado</th>
           <th>Id</th>
           <th>Estudiante</th>
           <th>Curso</th>
           <th>Fecha Pago</th>
           <th>Referencia Pago</th>
           <th>Valor</th>
           <th>Obs</th>
           <th>Estado</th>
           <th>Acciones</th>

         </tr> 

        </thead>

       </table>

       <input type="hidden" value="<?php echo $perfil1; ?>" id="perfilOculto">
       <input type="hidden" value="<?php echo $_SESSION['usuario']; ?>" id="usuarioOculto">
       <input type="hidden" value="<?php echo $_GET["fechaInicial"]; ?>" id="fechaInicial">
       <input type="hidden" value="<?php echo $_GET["fechaFinal"]; ?>" id="fechaFinal">
       <input type="hidden" value="<?php echo $_SESSION['ciclo2']; ?>" id="cicloOculto">




      </div>

    </div>

  </section>

</div>

<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarEntrega" class="modal fade" role="dialog">
  
 <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Actualizar Inscripción</h4>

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

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Actualizar Inscripción</button>

        </div>

     <?php

          $editarVenta = new ControladorUsuarios();
          $editarVenta -> ctrEditarUsuarioMateria();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

      $eliminarVenta = new ControladorVentas();
      $eliminarVenta -> ctrEliminarVenta();

?>


