
<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Perfil
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Perfil</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">
      <?php
          if($_SESSION["perfil"] == "Administrador"){ ?>

            <div class="box-header with-border">
  
              <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarPersonas">
          
               Agregar Perfil

              </button>

            </div>
      <?php } ?>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>Nombre</th>
           <th>Apellido</th>
           <th>Iden</th>
           <th>Teléfono</th>
           <th>Foto</th>
           <th>F.Nacimiento</th>
           <th>E.Civil</th>
           <th>Bautizado</th>
           <th>Actualizado</th>
           <th>Acciones</th>

         </tr> 

        </thead>

        <tbody>





        <?php

          if($_SESSION["perfil"] == "Administrador"){
            $item  = null;
            $valor = null;
          }else{
            $item  = "RollId1";
            $valor = $_SESSION["usuario"];
          }

        $usuarios = ControladorPersonas::ctrMostrarPersonas($item, $valor);

       foreach ($usuarios as $key => $value){
         
          echo ' <tr>
                  <td>'.$value["id"].'</td>
                  <td>'.$value["nombre"].'</td>
                  <td>'.$value["apellido"].'</td>
                  <td>'.$value["RollId"].'</td>
                  <td>'.$value["Telefono"].'</td>';

                  if($value["foto"] != ""){

                    echo '<td><img src="'.$value["foto"].'" class="img-thumbnail" width="40px"></td>';

                  }else{

                    echo '<td><img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail" width="40px"></td>';

                  }

                  echo '<td>'.$value["DOB"].'</td> <td>'.$value["estadocivil"].'</td> <td>'.$value["Bautizo"].'</td> <td>'.$value["RegDate"].'</td>' ;          
                  echo 
                  '
                  <td>

                    <div class="btn-group">
                        
                      <button class="btn btn-warning btnEditarPersona" idMin="'.$value["ministerios"].'" idUsuario="'.$value["RollId"].'" data-toggle="modal" data-target="#modalEditarPersona"><i class="fa fa-pencil"></i></button>';

                    if($_SESSION["perfil"] == "Administrador"){
                      echo '<button class="btn btn-danger btnEliminarPersona" idUsuario="'.$value["id"].'" fotoUsuario="'.$value["foto"].'" usuario="'.$value["RollId"].'"><i class="fa fa-times"></i></button>';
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

  </section>

</div>

<!--=====================================
MODAL AGREGAR USUARIO
======================================-->

<div id="modalAgregarPersonas" class="modal fade" role="dialog">
  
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
              <div> Nombre </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoNombre" name="nuevoNombre" value="" required>

              </div>

            </div>

          <!-- ENTRADA PARA EL APELLIDO -->
            
            <div class="form-group">
              <div> Apellido</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoApellido" name="nuevoApellido" value="" required>

              </div>

            </div>

            <!-- ENTRADA PARA EL ID -->
            
            <div class="form-group">
              <div> ID </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoid" name="nuevoid" value=""  required>

              </div>

            </div>

            <!-- ENTRADA PARA EL CORREO -->
            
            <div class="form-group">
              <div> Email </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-at"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoemail" name="nuevoemail" value="">

              </div>

            </div>


            <!-- ENTRADA PARA EL NOMBRE -->
            
            <div class="form-group">
              <div> Celular/Whatsapp </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevocel" name="nuevocel" value="">

              </div>

            </div>


            <!-- ENTRADA PARA LA FECHA DE NACIMIENTO -->
            
            <div class="form-group">
              <div> Fecha de Nacimiento </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span> 

                <input type="text" class="form-control input-lg" name="nuevofechanacimiento" id="nuevofechanacimiento"  data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

              </div>

            </div>

            <!-- ENTRADA PARA SECTOR -->
            
            <div class="form-group">
              <div> Sector donde vive</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-bullseye"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoSector" name="nuevoSector" value="">

              </div>

            </div>


            <!-- ENTRADA PARA SELECCIONAR SU ESTADO CIVIL -->

            <div class="form-group">
              <div> Estado Civil </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" name="nuevoestadocivil">
                  
                  <option value="" id="nuevoestadocivil"></option>

                  <option value="Soltero">Soltero</option>

                  <option value="Casado">Casado</option>

                  <option value="Viudo">Viudo</option>

                  <option value="Divorciado">Divorciado</option>

                  <option value="Separado">Separado</option>

                  <option value="UnionLibre">Unión Libre</option>

                </select>

              </div>

            </div>

            <!-- ENTRADA PARA EL DISCIPULADO -->
            
            <div class="form-group">
              <div> Discipulado </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg " id="nuevodiscipulado" name="nuevodiscipulado">
                  
                  <option value="">Selecionar Discipulado</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $discipulados = ControladorDiscipulado::ctrMostrarDiscipulado($item, $valor);

                  foreach ($discipulados as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>
          </div>


            <!-- ENTRADA PARA SELECCIONAR BAUTIZO -->

            <div class="form-group">
              <div> Es usted Bautizado en una Iglesia Cristiana? </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" name="nuevobautizo">
                  
                  <option value="" id="nuevobautizo"></option>

                  <option value="SI">Si</option>

                  <option value="NO">No</option>

                </select>

              </div>

            </div>
            <!-- ENTRADA PARA IGLESIA -->
            
            <div class="form-group">
              <div> Escriba el nombre de la iglesia donde estuvo antes de la Iglesia Alianza Norte (Si no estuvo en ninguna iglesia, escriba “ninguna”) </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoiglesia" name="nuevoiglesia" value="NINGUNA" required>

              </div>

            </div>

                      <!-- CHECKBOX PARA ENCUENTRO -->

                  <div class="form-group">
                    <div> A que Encuentro ha asistido en nuestra Iglesia?:</div>
                    
                    <div class="form-group">
                      <input type="hidden" class="form-control input-lg" id="nuevoencuentros" name="nuevoencuentros" value="" >
                      <?php $Enc = $_POST['editarencuentro'];?>
                      <label for="nopcion-1">
                          <input type="checkbox" value="Sanidad" id="nopcion-1" name="Encuentros[]" <?php if(strpos($Enc,'Sanidad') !== false) echo 'checked'; ?>>
                          Sanidad
                      </label>
                      <label for="nopcion-2">
                          <input type="checkbox" value="Libertad" id="nopcion-2" name="Encuentros[]" <?php if(strpos($Enc,'Libertad') !== false) echo 'checked'; ?>>
                          Libertad
                      </label>
                      <label for="nopcion-3">
                          <input type="checkbox" value="Matrimonios" id="nopcion-3" name="Encuentros[]" <?php if(strpos($Enc,'Matrimonios') !== false) echo 'checked'; ?>>
                          Matrimonios
                      </label>
                      <label for="nopcion-4">
                          <input type="checkbox" value="Jóvenes" id="nopcion-4" name="Encuentros[]" <?php if(strpos($Enc,'Jóvenes') !== false) echo 'checked'; ?>>
                          Jóvenes
                     </label>
                      <label for="nopcion-5">
                          <input type="checkbox" value="Adolescentes" id="nopcion-5" name="Encuentros[]" <?php if(strpos($Enc,'Adolescentes') !== false) echo 'checked'; ?>>
                          Adolescentes
                      </label>
                      <label for="nopcion-6">
                          <input type="checkbox" value="Eje" id="nopcion-6" name="Encuentros[]" <?php if(strpos($Enc,'Eje') !== false) echo 'checked'; ?>>
                          Eje
                      </label>
                      <label for="nopcion-7">
                          <input type="checkbox" value="Ninguno" id="nopcion-7" name="Encuentros[]" <?php if(strpos($Enc,'Ninguno') !== false) echo 'checked'; ?>>
                          Ninguno
                    </label>

                    </div>

                  </div>


            <!-- ENTRADA DE DONES -->
            
            <div class="form-group">
              <div> Don Primario </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg " id="nuevoDon1" name="nuevoDon1">
                  
                  <option value="">Selecionar Don Primario</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $dones1 = ControladorDones::ctrMostrarDones($item, $valor);

                  foreach ($dones1 as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

              <div> Don Secundario </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg " id="nuevoDon2" name="nuevoDon2">
                  
                  <option value="">Selecionar Don Secundario</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $dones2 = ControladorDones::ctrMostrarDones($item, $valor);

                  foreach ($dones2 as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

              <div> Don Terciario </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg " id="nuevoDon3" name="nuevoDon3">
                  
                  <option value="">Selecionar Don Terciario</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $dones3 = ControladorDones::ctrMostrarDones($item, $valor);

                  foreach ($dones3 as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>

          </div>

          <!-- ENTRADA PARA EL MINISTERIO -->
            
            <div class="form-group">
              <label>Ministerio en el que Sirve</label>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select multiple class="form-control select2" id="nuevoMinisterio" name="nuevoMinisterio[]" style="width: 100%;">

                  <?php

                  $item = null;
                  $valor = null;

                  $ministerios = ControladorMinisterios::ctrMostrarMinisterios($item, $valor);

                  foreach ($ministerios as $key => $value)
                  { 
                    ?>
                    
                      <option value="<?=$value["nombre"];?>" >
                          <?=$value["nombre"];?>
                      </option>
                  <?php 
                    }

                  ?>
  
                </select>

              </div>
          </div>


          <!-- ENTRADA PARA AUTORIZACION -->

            <div class="form-group">
              <div> El USO DE SUS DATOS proporcionados en la plataforma de la Academia Bíblica de la iglesia Alianza Norte será manejado de forma confidencial y sólo para los fines relacionados con la Academia Bíblica y la Iglesia Alianza Norte.    Para enviar su autorización haga click en "Sí autorizo" y para mayor información comuníquese al 0993361662 </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-circle-thin"></i></span> 

                <select class="form-control input-lg" name="nuevoAutorizacion">
                  
                  <option value="" id="nuevoAutorizacion"></option>

                  <option value="SI">Si</option>

                  <option value="NO">No</option>

                </select>

              </div>

            </div>




            <!-- ENTRADA PARA SUBIR FOTO -->

             <div class="form-group">
              
              <div class="panel">SUBIR FOTO</div>

              <input type="file" class="nuevaFoto" name="nuevaFoto">

              <p class="help-block">Peso máximo de la foto 2MB</p>

              <img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizar" width="100px">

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

          $crearUsuario = new ControladorPersonas();
          $crearUsuario -> ctrCrearPersonas();

        ?>

      </form>

    </div>

  </div>

</div>


<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarPersona" class="modal fade" role="dialog">
  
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

                <input type="text" class="form-control input-lg" id="editarNombre" name="editarNombre" value="" required>
                <input type="hidden" class="form-control input-lg" id="editarid1" name="editarid1" value="">

              </div>

            </div>
            <!-- ENTRADA PARA EL APELLIDO -->
            
            <div class="form-group">
              <div> Apellido</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="editarApellido" name="editarApellido" value="" required>

              </div>

            </div>
            <!-- ENTRADA PARA EL ID -->
            
            <div class="form-group">
              <div> ID </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-address-card-o"></i></span>
                <?php if($_SESSION["perfil"] == "Administrador"){ ?>
                    <input type="text" class="form-control input-lg" id="editarid" name="editarid" value="" required>
                <?php } else{ ?>

                    <input type="text" class="form-control input-lg" id="editarid" name="editarid" value="" readonly required>
                 <?php } ?>

              </div>

            </div>
            <!-- ENTRADA PARA EL CORREO -->
            
            <div class="form-group">
              <div> Email </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-at"></i></span> 

                <input type="text" class="form-control input-lg" id="editaremail" name="editaremail" value="">

              </div>

            </div>


            <!-- ENTRADA PARA EL TELEFONO -->
            
            <div class="form-group">
              <div> Celular/Whatsapp </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-mobile"></i></span> 

                <input type="text" class="form-control input-lg" id="editarcel" name="editarcel" value="">

              </div>

            </div>

            <!-- ENTRADA PARA LA FECHA DE NACIMIENTO -->
          
            <div class="form-group">
              <div> Fecha de Nacimiento </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span> 

                <input type="text" class="form-control input-lg" name="editarfechanacimiento" id="editarfechanacimiento"  data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

              </div>

            </div>

          <!-- ENTRADA PARA SECTOR -->
            
            <div class="form-group">
              <div> Sector donde vive</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-bullseye"></i></span> 

                <input type="text" class="form-control input-lg" id="editarSector" name="editarSector" value="">

              </div>

            </div>

            <!-- ENTRADA PARA SELECCIONAR SU ESTADO CIVIL -->

            <div class="form-group">
              <div> Estado Civil </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-heart-o"></i></span> 

                <select class="form-control input-lg" name="editarestadocivil">
                  
                  <option value="" id="editarestadocivil"></option>

                  <option value="Soltero">Soltero</option>

                  <option value="Casado">Casado</option>

                  <option value="Viudo">Viudo</option>

                  <option value="Divorciado">Divorciado</option>
                  
                  <option value="Separado">Separado</option>

                  <option value="UnionLibre">Unión Libre</option>

                </select>

              </div>

            </div>
            <!-- ENTRADA PARA EL DISCIPULADO -->
            

            <div class="form-group">
              <div> Discipulado </div>

              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-users"></i></span> 

                <select class="form-control input-lg" id="editardiscipulado" name="editardiscipulado" required>
                  
                  <option value="">Selecionar Discipulado</option>

                  <?php

                  $item = null;
                  $valor = null;

                  $categorias = ControladorDiscipulado::ctrMostrarDiscipulado($item, $valor);
                        echo '<option value="Ninguno">Ninguno</option>';
                  foreach ($categorias as $key => $value) {
                    
                    echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                  }

                  ?>
  
                </select>

              </div>
            </div>

            

            <!-- ENTRADA PARA SELECCIONAR BAUTIZO -->

            <div class="form-group">
              <div> Es usted Bautizado en una Iglesia Cristiana Evangélica? </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-circle-thin"></i></span> 

                <select class="form-control input-lg" name="editarbautizo">
                  
                  <option value="" id="editarbautizo"></option>

                  <option value="SI">Si</option>

                  <option value="NO">No</option>

                </select>

              </div>

            </div>
            
            <!-- ENTRADA PARA IGLESIA -->
            
            <div class="form-group">
              <div> Escriba el nombre de la iglesia donde estuvo antes de la Iglesia Alianza Norte (Si no estuvo en ninguna iglesia, escriba “ninguna”) </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-university"></i></span> 

                <input type="text" class="form-control input-lg" id="editariglesia" name="editariglesia" value="" required>

              </div>

            </div>

            <!-- CHECKBOX PARA ENCUENTRO -->

                  <div class="form-group">
                    <div> A que Encuentro ha asistido en nuestra Iglesia?:</div>
                    
                    <div class="form-group">

                      <label>
                          <input type="checkbox" value="Ninguno" id="Ninguno" name="Encuentros[]" >
                          Ninguno
                    </label>
                      <label>
                          <input type="checkbox" value="Sanidad" id="Sanidad" name="Encuentros[]" >
                          Sanidad
                      </label>
                      <label>
                          <input type="checkbox" value="Matrimonios" id="Matrimonios" name="Encuentros[]" >
                          Matrimonios
                      </label>
                      <label>
                          <input type="checkbox" value="Jovenes" id="Jovenes" name="Encuentros[]" >
                          Jóvenes
                     </label>
                      <label>
                          <input type="checkbox" value="Adolescentes" id="Adolescentes" name="Encuentros[]" >
                          Adolescentes
                      </label>
                      <label>
                          <input type="checkbox" value="Eje" id="Eje" name="Encuentros[]" >
                          Eje
                      </label>
                      <label>
                          <input type="checkbox" value="Celebremos" id="Celebremos" name="Encuentros[]" >
                          Proceso Celebremos la Recuperación
                      </label>
                      

                    </div>

                  </div>


            <!-- ENTRADA DE DONES -->
            
            <div class="form-group">
              <div> Don Primario </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span>

                <?php if($_SESSION["perfil"] == "Administrador"){ ?>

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

                <?php if($_SESSION["perfil"] == "Administrador"){ ?>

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

                <?php if($_SESSION["perfil"] == "Administrador"){ ?>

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

          <!-- ENTRADA PARA EL MINISTERIO -->
            
            <div class="form-group">
              <label>Ministerio en el que Sirve</label>
                <input type="text" class="form-control " id="editarmin" name="editarmin" value="" readonly>
              
              <div class="input-group">

                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select  multiple class="select2 form-control" id="editarMinisterio" name="editarMinisterio[]"  style="width: 100%;">
                  
                  <?php

                  $item = null;
                  $valor = null;
                  $ministerios = ControladorMinisterios::ctrMostrarMinisterios($item, $valor);

                  $ii=0;
                  foreach ($ministerios as $key => $value){
                    ?>
                    
                      <option value="<?php echo $value['nombre'];?>">
                          <?php echo $value['nombre'];?>
                      </option>
                  <?php 
                    }

                  ?>
  
                </select>

              </div>
          </div>



            <!-- ENTRADA PARA AUTORIZACION -->

            <div class="form-group">
              <div> El USO DE SUS DATOS proporcionados en la plataforma de la Academia Bíblica de la iglesia Alianza Norte será manejado de forma confidencial y sólo para los fines relacionados con la Academia Bíblica y la Iglesia Alianza Norte.    Para enviar su autorización haga click en "Sí autorizo" y para mayor información comuníquese al 0993361662 </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-circle-thin"></i></span> 

                <select class="form-control input-lg" name="editarAutorizacion" required>
                  
                  <option value="" id="editarAutorizacion"></option>

                  <option value="SI">Si</option>

                  <option value="NO">No</option>

                </select>

              </div>

            </div>


            <!-- ENTRADA PARA SUBIR FOTO -->

            <div class="form-group">
              
              <div class="panel">SUBIR FOTO</div>

                <input type="file" class="nuevaFoto" name="editarFoto">
                
                <p class="help-block">Peso máximo de la foto 2MB</p>
                <p class="help-block">fotografía con luz clara y fondo claro</p>
                <p class="help-block">Fotografía con orejas descubiertas, sin lentes, sin gafas, sin gorra</p>

                <img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizarEditar" width="200px">

                <input type="hidden" name="fotoActual" id="fotoActual">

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
          $editarPersonas -> ctrEditarPersonas();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

  $borrarUsuario = new ControladorPersonas();
  $borrarUsuario -> ctrBorrarPersonas();

?> 


