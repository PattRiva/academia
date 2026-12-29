
<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Administrar cursos
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Administrar cursos</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">


      <?php

        if (isset($_GET["idCiclo"])){
               $_SESSION["ciclo2"]=$_GET["idCiclo"];
               $ciclos1=$_SESSION["ciclo2"];
            }else{
               $_SESSION["ciclo2"]=$_SESSION["ciclo"];
               $ciclos1=$_SESSION["ciclo2"];
            }

        if(strpos($perfil, "Administrador") !== false ){ ?>

          <div class="box-header with-border">
  
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarCurso">
          
              Agregar Curso

            </button>

            <button class="btn btn-success btnreportexcel" ><i class="fa fa-file-excel-o"></i></button>

            </button>

          </div>

          <div class="box-header with-border">

               <div class="col-md-2">
                   <select  class="form-control input-lg" id="editarCiclo" name="editarCiclo" onchange="cicloCurso(this.value)">
                      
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

      

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:5px">Orden</th>
           <th>Materia</th>
           <th>Horario</th>
           <th>Paralelo</th>
           <th>Maestro</th>
           <th>Coordinador</th>
           <?php if(strpos($perfil, "Administrador") !== false ){ ?>
           <th>estado</th> <?php } ?>
           <th>Insc/Aprob</th>
           <th style="width:10px">grupoWS</th>
           <th>Acciones</th>

         </tr> 

        </thead>

        <tbody>

        <?php

        $item = null;
        $item1 = null;
        $valor = null;
        $valor1 = null;
        $orden = "orden";

        if (strpos($perfil, "Administrador") !== false ){
          $item1 = null;
          $valor1 = null;
        }else{
            if (strpos($perfil, "Coordinador") !== false ){
            $item1 = "coordinador";
            $valor1 = $_SESSION["nombre"];
          }
        }
        if ($_SESSION["usuario"] == "1234567890" ){
          $item1 = null;
          $valor1 = null;
        }
        if ($_SESSION["usuario"] == "ciclo1" ){
          $item1 = null;
          $valor1 = null;
        }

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

         
          echo ' <tr>
                  <td>'.$value["orden"].'</td>
                  <td>'.$value["materia"].'</td>
                  <td>'.$value["horario"].'</td>
                  <td>'.$value["paralelo"].'</td>
                  <td>'.$value["profesor"].'</td>
                  <td>'.$value["coordinador"].'</td>';


                if(strpos($perfil, "Administrador") !== false ){

                  if($value["estado"] != 0){

                    echo '<td><button class="btn btn-success btn-xs btnActivarCurso" idCurso="'.$value["id"].'" estadoCurso="0">Activado</button></td>';

                  }else{

                    echo '<td><button class="btn btn-danger btn-xs btnActivarCurso" idCurso="'.$value["id"].'" estadoCurso="1">Desactivado</button></td>';

                  }
                }    

                $gws=substr($value["grupows"],26,22) ;                 
                  echo '<td>'.$tot.'/'.$totaprobado.'</td>';
                  echo '<td>'.$gws.'</td>';
                  echo 
                  '
                    <td>

                    <div class="btn-group"> ';
                  if(strpos($perfil, "Administrador") !== false ){
                        
                   echo '
                    <button class="btn btn-warning btnEditarCurso" idCurso="'.$value["id"].'" data-toggle="modal" data-target="#modalEditarCurso"><i class="fa fa-pencil"></i></button>
                    <button class="btn btn-danger btnEliminarCurso" idCurso="'.$value["id"].'"><i class="fa fa-times"></i></button> 
                    <button class="btn btn-success btnreportexcel" idProf="'.$value["profesor"].'" idHorario="'.$value["horario"].'" idMateria="'.$value["materia"].'" idParalelo="'.$value["paralelo"].'"><i class="fa fa-file-excel-o"></i></button>';}

                     echo ' <button class="btn btn-info btnFiltroCurso" idMaestro="'.$value["profesor"].'" idHorario="'.$value["horario"].'" idMateria="'.$value["materia"].'" idParalelo="'.$value["paralelo"].'"><i class="fa fa-address-card"></i></button>
                      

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
MODAL AGREGAR PRODUCTO
======================================-->

<div id="modalAgregarCurso" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Agregar Curso</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">


            <!-- ENTRADA PARA SELECCIONAR MATERIA -->

            <div class="form-group">
              <label class="form-label">Materia</label>
              <div class="input-group">

              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg " id="nuevoCursoMateria" name="nuevoCursoMateria" required>
                  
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
              <label class="form-label">Horario</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="nuevoHorario" name="nuevoHorario" required>
                  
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
              <label class="form-label">Paralelo</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="nuevoParalelo" name="nuevoParalelo" required>
                  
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
              <label class="form-label">Profesor</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="nuevoProfesor" name="nuevoProfesor" required>
                  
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

            <!-- ENTRADA PARA SELECCIONAR COORDINADOR -->

            <div class="form-group">
              <label class="form-label">Coordinador</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="nuevoCoordinador" name="nuevoCoordinador" required>
                  
                  <option value="">Selecionar Coordinador</option>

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

            <!-- ENTRADA PARA EL LINK -->
            
            <div class="form-group">
              <label class="form-label">Link WS</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoGw" name="nuevoGw" placeholder="Ingresar Link WS" >

              </div>

            </div>

            <!-- ENTRADA PARA EL VALOR -->
            
            <div class="form-group">
              <label class="form-label">Valor</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="number" class="form-control input-lg" id="nuevoValor" name="nuevoValor" placeholder="Ingresar Valor" step="any" min="0" required>

              </div>

            </div>


            <!-- ENTRADA PARA EL ORDEN -->
            
            <div class="form-group">
              <label class="form-label">Orden</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoOrden" name="nuevoOrden" placeholder="Ingresar Orden" required>

              </div>

            </div>

            <!-- ENTRADA NUMERO OPTATIVA -->
            
            <div class="form-group">
              <label class="form-label"># Optativa</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="text" class="form-control input-lg" id="nuevoOpt" name="nuevoOpt" value=0 required>

              </div>

            </div>

          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Guardar Curso</button>

        </div>

      </form>

        <?php

          $crearCursos = new ControladorCursos();
          $crearCursos -> ctrCrearCurso();

        ?>  

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR USUARIO
======================================-->

<div id="modalEditarCurso" class="modal fade" role="dialog">
  
 <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Modificar Curso</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">


            <!-- ENTRADA PARA SELECCIONAR MATERIA -->

            <div class="form-group">
              <label class="form-label">Materia</label>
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
              <label class="form-label">Horario</label>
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
              <label class="form-label">Paralelo</label>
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
              <label class="form-label">Profesor</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="editarProfesor" name="editarProfesor" required>
                  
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

            <!-- ENTRADA PARA SELECCIONAR COORDINADOR -->

            <div class="form-group">
              <label class="form-label">Coordinador</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-th"></i></span> 

                <select class="form-control input-lg" id="editarCoordinador" name="editarCoordinador" required>
                  
                  <option value="">Selecionar Coordinador</option>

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

            <!-- ENTRADA PARA EL LINK -->
            
            <div class="form-group">
              <label class="form-label">link WS</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="text" class="form-control input-lg" id="editarGw" name="editarGw" placeholder="Ingresar Link WS" >

              </div>

            </div>

            <!-- ENTRADA PARA EL VALOR -->
            
            <div class="form-group">
              <label class="form-label">Valor</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="number" class="form-control input-lg" id="editarValor" name="editarValor" placeholder="Ingresar Valor" step="any" min="0" required>

              </div>

            </div>


            <!-- ENTRADA PARA EL ORDEN -->
            
            <div class="form-group">
              <label class="form-label">Orden</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="text" class="form-control input-lg" id="editarOrden" name="editarOrden" placeholder="Ingresar Orden" required>
                <input type="hidden" class="form-control input-lg" id="editarId" name="editarId" required>

              </div>

            </div>

            <!-- ENTRADA NUMERO OPTATIVA -->
            
            <div class="form-group">
              <label class="form-label"># Optativa</label>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-code"></i></span> 

                <input type="text" class="form-control input-lg" id="editarOpt" name="editarOpt" >

              </div>

            </div>


          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Modificar Curso</button>

        </div>

     <?php

          $editarCurso = new ControladorCursos();
          $editarCurso -> ctrEditarCurso();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

  $borrarCurso = new ControladorCursos();
  $borrarCurso -> ctrBorrarCurso();

?> 


