<?php

if($_SESSION["perfil"] == "Estudiante" || $_SESSION["perfil"] == "Mixto"){

  echo '<script>

    window.location = "inicio";

  </script>';

  return;

}

?>
<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Administrar Maestros
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Administrar Maestros</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header with-border">
  
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarProfesor">
          
          Agregar Maestro

        </button>

      </div>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>Nombre</th>
           <th>Perfil</th>
           <th>Codigo</th>
           <th>Acciones</th>

         </tr> 

        </thead>

        <tbody>

        <?php

        $item = null;
        $valor = null;

        $Profesor = ControladorProfesor::ctrMostrarProfesor($item, $valor);

       foreach ($Profesor as $key => $value){
         
          echo ' <tr>
                  <td>'.($key+1).'</td>
                  <td>'.$value["nombre"].'</td>
                  <td>'.$value["perfil"].'</td>
                  <td>'.$value["codigo"].'</td>
  
                  <td>

                    <div class="btn-group">
                        
                      <button class="btn btn-warning btnEditarProfesor" idProfesor="'.$value["id"].'" data-toggle="modal" data-target="#modalEditarProfesor"><i class="fa fa-pencil"></i></button>

                      <button class="btn btn-danger btnEliminarProfesor" idProfesor="'.$value["id"].'" fotoUsuario="'.$value["foto"].'" usuario="'.$value["usuario"].'"><i class="fa fa-times"></i></button>

                    </div>  

                  </td>

                </tr>';
        }


        ?> 

        </tbody>

       </table>

      </div>

    </div>

  </section>

</div>

<!--=====================================
MODAL AGREGAR HORARIO
======================================-->

<div id="modalAgregarProfesor" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Agregar Maestro</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">




            <!-- ENTRADA PARA EL NOMBRE -->


            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <select class="form-control input-lg " id="nuevoNombre" name="nuevoNombre">
                  
                  <option value="">Selecionar Maestro</option>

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





            <!-- ENTRADA PARA SELECCIONAR SU PERFIL -->

            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" name="nuevoPerfil">
                  
                  <option value="">Selecionar perfil</option>

                  <option value="Maestro">Maestro</option>

                  <option value="Auxiliar">Auxiliar</option>

                  <option value="Apoyo Logistico">Apoyo Logistico</option>

                </select>

              </div>

            </div>

            <!-- ENTRADA PARA EL USUARIO -->

             <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-key"></i></span> 

                <input type="text" class="form-control input-lg" name="nuevoCodigo" placeholder="Ingresar Codigo" required>

              </div>

            </div>

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Guardar Maestro</button>

        </div>

        <?php

          $crearUsuario = new ControladorProfesor();
          $crearUsuario -> ctrCrearProfesor();

        ?>

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarProfesor" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Editar Maestro</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">

            <!-- ENTRADA PARA EL NOMBRE -->
            
    


            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <select class="form-control input-lg " id="editarNombre" name="editarNombre">
                  
                  <option value="">Selecionar Maestro</option>

                  <?php

                  $item = "perfil";
                  $valor = "Maestro";

                  $categorias = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);

                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["apellido"]." ".$value["nombre"].'">'.$value["apellido"]." ".$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>
                <input type="hidden" class="form-control input-lg" id="editarId" name="editarId" value="" required>

              </div>

            </div>




              <!-- ENTRADA PARA SELECCIONAR SU PERFIL -->

            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" name="editarPerfil">
                  
                  <option value="" id="editarPerfil"></option>

                  <option value="Maestro">Maestro</option>

                  <option value="Auxiliar">Auxiliar</option>

                  <option value="Apoyo Logistico">Apoyo Logistico</option>

                </select>

              </div>

            </div>

            <!-- ENTRADA PARA EL CODIGO -->

             <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-key"></i></span> 

                <input type="text" class="form-control input-lg" id="editarCodigo" name="editarCodigo" value="" >

              </div>

            </div>

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Modificar Maestro</button>

        </div>

     <?php

          $editarUsuario = new ControladorProfesor();
          $editarUsuario -> ctrEditarProfesor();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

  $borrarUsuario = new ControladorProfesor();
  $borrarUsuario -> ctrBorrarProfesor();

?> 


