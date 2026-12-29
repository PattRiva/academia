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
      
      Administrar usuarios
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Administrar usuarios</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <?php if(strpos($perfil, "Administrador1") !== false ){ ?>

            <div class="box-header with-border">
        
              <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarUsuario">
                
                Agregar usuario

              </button>

            </div>

      <?php } ?>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas"  width="100%">
         
        <thead>
         
         <tr>
           
             <th style="width:10px">#</th>
             <th>Nombre</th>
             <th>Usuario</th>
           
           <?php if(strpos($perfil, "Administrador") !== false ){ ?>
             <th>Perfil</th>
             <th>Materia</th>
             <th>Ciclo Subsidio</th>
             <th>Val.Subs</th>
             <th>Fech.Subs</th>
             <th>Estado</th> 
           <?php } ?>
             <th>Último login</th>
             <th>Acciones</th>

          </tr> 

        </thead>

          <tbody>

        <?php

        if(strpos($perfil, "Administrador") !== false ){
            $item  = null;
            $valor = null;
          }else{
            $item  = "usuario1";
            $valor = $_SESSION["usuario"];
          }

        $usuarios = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);

       foreach ($usuarios as $key => $value){
         
          echo ' <tr>
                  <td>'.($key+1).'</td>
                  <td>'.$value["apellido"].' '.$value["nombre"].'</td>
                  <td>'.$value["usuario"].'</td>';

                  if(strpos($perfil, "Administrador") !== false ){
                    echo '<td>'.$value["perfil"].'</td>';
                    echo '<td>'.$value["materia"].'</td>';
                    echo '<td>'.$value["ciclo"].'</td>';
                    echo '<td>'.$value["valor"].'</td>';
                    echo '<td>'.$value["subsidio"].'</td>';

                    if($value["estado"] != 0){

                      echo '<td><button class="btn btn-success btn-xs btnActivarUsuario" idUsuario="'.$value["id"].'" estadoUsuario="0">Activado</button></td>';

                    }else{

                      echo '<td><button class="btn btn-danger btn-xs btnActivarUsuario" idUsuario="'.$value["id"].'" estadoUsuario="1">Desactivado</button></td>';

                    }  
                  }       
                  
                  echo '<td>'.$value["ultimo_login"].'</td> <td>';
                  
                  echo '

                    <div class="btn-group">
                        
                      <button class="btn btn-warning btnEditarUsuario" idUsuario="'.$value["id"].'" data-toggle="modal" data-target="#modalEditarUsuario"><i class="fa fa-pencil"></i></button> ';
                      if(strpos($perfil, "Administrador") !== false ){
                      echo '<button class="btn btn-info btnEditarUsuario" idUsuario="'.$value["id"].'" data-toggle="modal" data-target="#modalInfoUsuario"><i class="fa fa-cogs"></i></button>
                          <button class="btn btn-secundary btnEditarUsuario" idUsuario="'.$value["id"].'" data-toggle="modal" data-target="#modalSubUsuario"><i class="fa fa-mortar-board"></i></button>
                          <button class="btn btn-danger btnEliminarUsuario" idUsuario="'.$value["id"].'" fotoUsuario="'.$value["foto"].'" usuario="'.$value["usuario"].'"><i class="fa fa-times"></i></button>

                    </div>  

                  </td>

                </tr>';}
        }


        ?> 

        </tbody>

       </table>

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

                  <option value="Coordinador">Coordinador</option>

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

                <?php if(strpos($perfil, "Administrador") !== false ){ ?>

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

                <?php if(strpos($perfil, "Administrador") !== false ){ ?>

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
                <?php if(strpos($perfil, "Administrador") !== false ){ ?>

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

<!--=====================================
MODAL INFO USUARIO
======================================-->

<div id="modalInfoUsuario" class="modal fade" role="dialog">
  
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

                <input type="hidden" class="form-control input-lg" id="editarId1" name="editarId1" value="" >

              </div>

            </div>

            <!-- CHECKBOX PARA PERFIL -->

                  <div class="form-group">
                    <div> Perfil</div>
                    
                    <div class="form-group">
                      <input type="hidden" class="form-control input-lg" id="editarPerfil" name="editarPerfil" value="" readonly>

                      <label for="opcion-1">
                          <input type="checkbox" value="Administrador" id="opcion-1" name="Perfil[]" >
                          Administrador
                      </label>
                      <label for="opcion-2">
                          <input type="checkbox" value="Maestro" id="opcion-2" name="Perfil[]" >
                          Maestro
                      </label>
                      <label for="opcion-3">
                          <input type="checkbox" value="Discipulador" id="opcion-3" name="Perfil[]" >
                          Discipulador
                      </label>
                      <label for="opcion-4">
                          <input type="checkbox" value="Estudiante" id="opcion-4" name="Perfil[]" >
                          Estudiante
                     </label>
                      <label for="opcion-5">
                          <input type="checkbox" value="Tesorero" id="opcion-5" name="Perfil[]" >
                          Tesorero
                      </label>
                      <label for="opcion-6">
                          <input type="checkbox" value="Auxiliar" id="opcion-6" name="Perfil[]" >
                          Auxiliar
                      </label>
                      <label for="opcion-7">
                          <input type="checkbox" value="Counter" id="opcion-7" name="Perfil[]" >
                          Counter
                      </label>
                      <label for="opcion-8">
                          <input type="checkbox" value="Coordinador" id="opcion-8" name="Perfil[]" >
                          Coordinador
                      </label>

                    </div>

                  </div>
            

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

            <?php if(strpos($perfil, "Administrador1") !== false ){ ?>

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
          $editarUsuario -> ctrEditarUsuario1();

        ?> 

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL SUBSIDIO USUARIO
======================================-->

<div id="modalSubUsuario" class="modal fade" role="dialog">
  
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

                <input type="hidden" class="form-control input-lg" id="editarId2" name="editarId2" value="" >

              </div>

            </div>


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

          <!-- ENTRADA OBSERVACION SUBSIDIO -->


            <?php if(strpos($perfil, "Administrador") !== false ){ ?>
            <div class="form-group">
              <h5> Obs: </h5>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" id="editarObs" name="editarObs">
                  
                  <option value="">Seleccionar Motivo</option>

                  <option value="Por bajos recursos económicos">Por bajos recursos económicos</option>

                  <option value="Por cirugía o enfermedad">Por cirugía o enfermedad</option>

                  <option value="Por desempleo">Por desempleo</option>

                  <option value="Por descuento familiar">Por descuento familiar</option>
                  
                  <option value="Por ser servidores de la iglesia">Por ser servidores de la iglesia</option>

                </select>

              </div>

            </div>
            <?php }else{ ?>

                <input type="hidden" class="form-control input-lg" id="editarObs" name="editarObs" value="" readonly>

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
          $editarUsuario -> ctrEditarUsuario2();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

  $borrarUsuario = new ControladorUsuarios();
  $borrarUsuario -> ctrBorrarUsuario();

?> 


