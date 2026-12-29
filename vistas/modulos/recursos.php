
<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Administrar recursos
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Administrar recursos</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <?php if(strpos($perfil, "Administrador") !== false){ ?>

            <div class="box-header with-border">
        
              <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarRecurso">
                
                Agregar recurso

              </button>

            </div>

      <?php } ?>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas"  width="100%">
         
        <thead>
         
         <tr>
           
             <th style="width:10px">#</th>
             <th>Categoría</th>
             <th>Nombre</th>
             <th>Fecha</th>
             <th>Tipo</th>
             <th>Acciones</th>

          </tr> 

        </thead>

          <tbody>

        <?php

        if(strpos($perfil, "Administrador") !== false){
            $item  = null;
            $valor = null;
          }else{
            $item  = "recurso1";
            $valor = $_SESSION["recurso"];
          }

        $recursos = ControladorRecursos::ctrMostrarRecursos($item, $valor);

       foreach ($recursos as $key => $value){
         
          echo ' <tr>
                  <td>'.($key+1).'</td>
                  <td>'.$value["categoria"].'</td>
                  <td>'.$value["nombre"].'</td>
                  <td>'.$value["fecha"].'</td>';

                  $file='';
                  switch ($value["categoria"]) {
                      case 'pdf':
                          $file="<img  width='50' src='vistas/img/archivos/pdf.png'>";
                          $proceso='abrir';
                          break;
                      case 'xls':
                          $file="<img  width='50' src='vistas/img/archivos/excel.png'>";
                          $proceso='descargar';
                          break;
                      case 'xlsm':
                          $file="<img  width='50' src='vistas/img/archivos/excel.png'>";
                          $proceso='descargar';
                          break;
                      case 'doc':
                          $file="<img  width='50' src='vistas/img/archivos/word.png'>";
                          $proceso='descargar';
                          break;
                      case 'docx':
                          $file="<img  width='50' src='vistas/img/archivos/word.png'>";
                          $proceso='descargar';
                          break;
                      default:
                          $file="<img  width='50' src='vistas/img/archivos/desconocido.png'>";
                          $proceso='descargar';
                  }

                    
                  
                  echo '<td><a href="leer.php" target="_blank">'.$file.$proceso.'</a></td>';

                  echo ' <td>

                    <div class="btn-group">
                        
                      <button class="btn btn-warning btnEditarRecurso" idRecurso="'.$value["id"].'" data-toggle="modal" data-target="#modalEditarRecurso"><i class="fa fa-pencil"></i></button> ';
                      if(strpos($perfil, "Administrador") !== false){
                      echo '
                            <button class="btn btn-info btnVerPdf" idFile="'.$value["archivo"].'" data-toggle="modal" data-target="#modalVerPdf"><i class="fa fa-file-pdf-o"></i></button>
                            <button class="btn btn-danger btnEliminarRecurso" idRecurso="'.$value["id"].'" fotoRecurso="'.$value["foto"].'" recurso="'.$value["recurso"].'"><i class="fa fa-times"></i></button>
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

<div id="modalAgregarRecurso" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Agregar recurso</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">

            <!-- ENTRADA PARA EL DETALLE -->
            
            <div class="form-group">
              <div> Detalle </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-book"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoDetalle" name="nuevoDetalle" value="" required>

              </div>

            </div>

            <!-- ENTRADA PARA SUBIR FOTO -->

             <div class="form-group">
              
              <div class="panel">SUBIR RECURSO</div>

              <input type="file" class="nuevoRecurso" name="nuevoRecurso">

            </div>

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Guardar recurso</button>

        </div>

        <?php

          $crearRecurso = new ControladorRecursos();
          $crearRecurso -> ctrCrearRecurso();

        ?>

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarRecurso" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Editar recurso</h4>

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

                <input type="text" class="form-control input-lg" id="editarRecurso" name="editarRecurso" value="" >
                <?php } else{ ?>
                  <input type="text" class="form-control input-lg" id="editarRecurso" name="editarRecurso" value="" readonly>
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

          <button type="submit" class="btn btn-primary">Modificar recurso</button>

        </div>

     <?php

          $editarRecurso = new ControladorRecursos();
          $editarRecurso -> ctrEditarRecurso();

        ?> 

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL VER ARCHIVO
======================================-->

<div id="modalVerPdf" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Previsualización PDF</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">

              <embed id="verPdf" src="documento.pdf" type="application/pdf" width="500px" height="500px">

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

        </div>

        <?php

          $crearRecurso = new ControladorRecursos();
          $crearRecurso -> ctrCrearRecurso();

        ?>

      </form>

    </div>

  </div>

</div>

<?php

  $borrarRecurso = new ControladorRecursos();
  $borrarRecurso -> ctrBorrarRecurso();

?> 


