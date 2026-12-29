
<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      DONES
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Dones</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>Nombre</th>
           <th>Iden</th>
           <th>Teléfono</th>
           <th>Foto</th>
           <th>Bautizado</th>
           <th>Discipulado</th>
           <th>Don 1</th>
           <th>Don 2</th>
           <th>Don 3</th>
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
                  <td>'.$value["apellido"]." ".$value["nombre"].'</td>
                  <td>'.$value["RollId"].'</td>
                  <td>'.$value["Telefono"].'</td>';

                  if($value["foto"] != ""){

                    echo '<td><img src="'.$value["foto"].'" class="img-thumbnail" width="40px"></td>';

                  }else{

                    echo '<td><img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail" width="40px"></td>';

                  }

                  echo '<td>'.$value["Bautizo"].'</td>';
                  echo '<td>'.$value["Discipulado"].'</td>';

                  echo ' <td>'.$value["don1"].'</td> <td>'.$value["don2"].'</td> <td>'.$value["don3"].'</td>' ;          
                  echo 
                  '
                  <td>

                    <div class="btn-group">
                        
                      <button class="btn btn-warning btnEditarPersona" idMin="'.$value["ministerios"].'" idUsuario="'.$value["RollId"].'" data-toggle="modal" data-target="#modalEditarPersona"><i class="fa fa-pencil"></i></button>
                      <button class="btn btn-info btnAcademia" idMin="'.$value["ministerios"].'" idUsuario="'.$value["RollId"].'" data-toggle="modal" data-target="#modalAcademia"><i class="fa fa-book"></i></button>';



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
MODAL ACADEMIA
======================================-->

<div id="modalAcademia" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

      <div class="modal-body">

        <div class="box-body">



        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">ACADEMIA</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <!-- ENTRADA PARA EL NOMBRE -->
          
      <div class="modal-body">
        <!-- Tabla dentro del modal -->

        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Ciclo</th>
              <th>Curso</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
            <tbody id="tbody">
          </tbody>
        </table>
      </div>

    </div>
  </div>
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

                <input type="text" class="form-control input-lg" id="editarNombre" name="editarNombre" value="" required readonly>
                <input type="hidden" class="form-control input-lg" id="editarid1" name="editarid1" value="">

              </div>

            </div>
            <!-- ENTRADA PARA EL APELLIDO -->
            
            <div class="form-group">
              <div> Apellido</div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                <input type="text" class="form-control input-lg" id="editarApellido" name="editarApellido" value="" required readonly>

              </div>

            </div>
            <!-- ENTRADA PARA EL ID -->
            
            <div class="form-group">
              <div> ID </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-address-card-o"></i></span>
                <?php if($_SESSION["perfil"] == "Administrador"){ ?>
                    <input type="text" class="form-control input-lg" id="editarid" name="editarid" value="" required readonly>
                <?php } else{ ?>

                    <input type="text" class="form-control input-lg" id="editarid" name="editarid" value="" readonly required>
                 <?php } ?>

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
          $editarPersonas -> ctrEditarDon1();

        ?> 

      </form>

    </div>

  </div>

</div>



