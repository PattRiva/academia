<?php

if($_SESSION["perfil"] == "Especial" || $_SESSION["perfil"] == "Vendedor"){

  echo '<script>

    window.location = "inicio";

  </script>';

  return;

}

?>
<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Configuración
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Configuración</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">


      <div class="box-body">
        
          <!-- /.box -->
          <!-- general form elements disabled -->
          <div class="box box-warning">
            <!-- /.box-header -->
            <div class="box-body">
              <form role="form">

              </form>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

      </div>

    </div>

  </section>

</div>

<!--=====================================
MODAL AGREGAR USUARIO
======================================-->

<div id="modalAgregarUsuario" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Agregar usuario</h4>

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

                <input type="text" class="form-control input-lg" name="nuevoNombre" placeholder="Ingresar nombre" required>

              </div>

            </div>
            <!-- ENTRADA PARA EL APELLIDO -->
            
            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" name="nuevoApellido" placeholder="Ingresar Apellido" required>

              </div>

            </div>

            <!-- ENTRADA PARA EL USUARIO -->

             <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-key"></i></span> 

                <input type="text" class="form-control input-lg" name="nuevoUsuario" placeholder="Ingresar Identificación" id="nuevoUsuario" required>

              </div>

            </div>

            <!-- ENTRADA PARA LA CONTRASEÑA -->

             <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-lock"></i></span> 

                <input type="password" class="form-control input-lg" name="nuevoPassword" placeholder="Ingresar contraseña" required>

              </div>

            </div>

            <!-- ENTRADA PARA SELECCIONAR SU PERFIL -->

            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" name="nuevoPerfil">
                  
                  <option value="">Selecionar perfil</option>

                  <option value="Administrador">Administrador</option>

                  <option value="Maestro">Maestro</option>

                  <option value="Mixto">Mixto</option>

                  <option value="Estudiante">Estudiante</option>

                  <option value="Tesorero">Tesorero</option>

                  <option value="Auxiliar">Auxiliar</option>
                  
                  <option value="Counter">Counter</option>

                </select>

              </div>

            </div>


            <!-- ENTRADA PARA SELECCIONAR MATERIA -->

            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg " id="nuevoCursoMateria" name="nuevoCursoMateria">
                  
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
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="nuevoHorario" name="nuevoHorario">
                  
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

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Guardar usuario</button>

        </div>

        <?php

          $crearUsuario = new ControladorUsuarios();
          $crearUsuario -> ctrCrearUsuario();

        ?>

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarUsuario" class="modal fade" role="dialog">
  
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

          <!-- ENTRADA PARA ID -->
            
            <div class="form-group">
              
              <div class="input-group">

                <input type="hidden" class="form-control input-lg" id="editarId" name="editarId" value="" >

              </div>

            </div>

            <!-- ENTRADA PARA EL NOMBRE -->
            
            <div class="form-group">
              <h5> Nombre: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span>

                <?php if($_SESSION["perfil"] == "Administrador"){ ?>

                <input type="text" class="form-control input-lg" id="editarNombre" name="editarNombre" value="" required>

                <?php } else{ ?> 

                  <input type="text" class="form-control input-lg" id="editarNombre" name="editarNombre" value="" required readonly>

                <?php } ?>

              </div>

            </div>
            <!-- ENTRADA PARA EL APELLIDO -->
            
            <div class="form-group">
              <h5> Apellido: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <?php if($_SESSION["perfil"] == "Administrador"){ ?>

                <input type="text" class="form-control input-lg" id="editarApellido" name="editarApellido" value="" required>

                <?php } else{ ?>
                  <input type="text" class="form-control input-lg" id="editarApellido" name="editarApellido" value="" required readonly>
                <?php } ?>                  

              </div>

            </div>

            <!-- ENTRADA PARA EL USUARIO -->

             <div class="form-group">
              <h5> Identificación: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-key"></i></span> 
                <?php if($_SESSION["perfil"] == "Administrador"){ ?>

                <input type="text" class="form-control input-lg" id="editarUsuario" name="editarUsuario" value="" >
                <?php } else{ ?>
                  <input type="text" class="form-control input-lg" id="editarUsuario" name="editarUsuario" value="" readonly>
                  <?php } ?>    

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


            <?php if($_SESSION["perfil"] == "Administrador"){ ?>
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

                  <option value="Counter">Counter</option>

                </select>

              </div>

            </div>
            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarPerfil" name="editarPerfil" value="" readonly>

           <?php } ?>


        <!-- ENTRADA PARA SELECCIONAR MATERIA -->
          <?php if($_SESSION["perfil"] == "Administrador"){ ?>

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

            <?php if($_SESSION["perfil"] == "Administrador"){ ?>

            <div class="form-group">
              <h5> Horario: </h5>

              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-hourglass-start"></i></span> 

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
            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarHorario" name="editarHorario" value="" readonly>

           <?php } ?>

            <!-- ENTRADA PARA SELECCIONAR Ciclo Subsidio -->

            <?php if($_SESSION["perfil"] == "Administrador"){ ?>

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
            <?php if($_SESSION["perfil"] == "Administrador"){ ?>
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
          $editarUsuario -> ctrEditarUsuario();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

  $borrarUsuario = new ControladorUsuarios();
  $borrarUsuario -> ctrBorrarUsuario();

?> 


