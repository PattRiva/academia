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
      
      Discipulado
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Discipulado</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header with-border">
        <?php $discipulador=$_SESSION["usuario"]?>
        <button class="btn btn-primary btnNuevoDisc" idDisc="<?php echo $discipulador?>" data-toggle="modal" data-target="#modalAgregarDisc">
          
          Agregar Discipulo

        </button>

      </div>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>Lider</th>
           <th>Discipulo</th>
           <th>Acciones</th>

         </tr> 

        </thead>

        <tbody>

        <?php
        if(strpos($perfil, "Administrador") !== false){
          $item = null;
          $valor = null;
        }else{
          $item = "discipulado";
          $valor = $_SESSION["usuario"];
        }
        

        $GrupoDisc = ControladorGrupoDisc::ctrMostrarGrupoDisc($item, $valor);

       foreach ($GrupoDisc as $key => $value){

          $item  = "RollId";
          $valor = $value["discipulado"];
          $usuarios = ControladorPersonas::ctrMostrarPersonas($item, $valor);
          $lider = $usuarios["nombre"]." ".$usuarios["apellido"];
          $item  = "RollId";
          $valor = $value["discipulo"];
          $usuarios = ControladorPersonas::ctrMostrarPersonas($item, $valor);
          $disc = $usuarios["nombre"]." ".$usuarios["apellido"];
         
          echo ' <tr>
                  <td>'.($key+1).'</td>
                  <td>'.$lider.'</td>
                  <td>'.$disc.'</td>

                  <td>


                    <div class="btn-group">

                      <button class="btn btn-danger btnEliminarDisc" idDisc="'.$value["id"].'"><i class="fa fa-times"></i></button>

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

<div id="modalAgregarDisc" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Agregar Discipulo</h4>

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

                <input type="text" class="form-control input-lg" id="nuevoDisc" name="nuevoDisc"  readonly required>

              </div>

            </div>

            <!-- ENTRADA PARA EL USUARIO -->

             <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-key"></i></span> 

                <input type="text" class="form-control input-lg" name="nuevoCodigo" placeholder="Ingresar Cédula Discipulo" required>

              </div>

            </div>

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Guardar Horario</button>

        </div>

        <?php

          $crearUsuario = new ControladorGrupoDisc();
          $crearUsuario -> ctrCrearDisc();

        ?>

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarHorario" class="modal fade" role="dialog">
  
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
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="editarNombre" name="editarNombre" value="" required>
                <input type="hidden" class="form-control input-lg" id="editarId" name="editarId" value="" required>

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

          <button type="submit" class="btn btn-primary">Modificar usuario</button>

        </div>

     <?php

          $editarUsuario = new ControladorHorario();
          $editarUsuario -> ctrEditarHorario();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

  $borrarUsuario = new ControladorGrupoDisc();
  $borrarUsuario -> ctrBorrarDisc();

?> 


