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
      
      Administrar Ciclos
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Administrar Ciclos</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header with-border">
  
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarCiclo">
          
          Agregar Ciclo

        </button>

      </div>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>Ciclo</th>
           <th>Fecha Inicial(M)</th>
           <th>Fecha Finall(M)</th>
           <th>Fecha Inicial(D)</th>
           <th>Fecha Finall(D)</th>
           <th>Inscripcion</th>
           <th>Notas</th>
           <th>Acciones</th>

         </tr> 

        </thead>

        <tbody>

        <?php

        $item = null;
        $valor = null;

        $ciclos = ControladorCiclos::ctrMostrarCiclos($item, $valor);

       foreach ($ciclos as $key => $value){
         
          echo ' <tr>
                  <td>'.($key+1).'</td>
                  <td>'.$value["ciclo"].'</td>
                  <td>'.$value["fechami"].'</td>
                  <td>'.$value["fechamf"].'</td>
                  <td>'.$value["fechadi"].'</td>
                  <td>'.$value["fechadf"].'</td>';

                  if($value["inscripcion"] != 0){

                    echo '<td><button class="btn btn-success btn-xs btnInscribe" idInsc="'.$value["id"].'" estadoInsc="0">Activado</button></td>';

                  }else{

                    echo '<td><button class="btn btn-danger btn-xs btnInscribe" idInsc="'.$value["id"].'" estadoInsc="1">Desactivado</button></td>';

                  }          

                  if($value["estado"] != 0){

                    echo '<td><button class="btn btn-success btn-xs btnActivar" idCiclo="'.$value["id"].'" estadoCiclo="0">Activado</button></td>';

                  }else{

                    echo '<td><button class="btn btn-danger btn-xs btnActivar" idCiclo="'.$value["id"].'" estadoCiclo="1">Desactivado</button></td>';

                  }             

                  echo '
                  <td>

                    <div class="btn-group">
                        
                      <button class="btn btn-warning btnEditarCiclo" idCiclo="'.$value["id"].'" data-toggle="modal" data-target="#modalEditarCiclo"><i class="fa fa-pencil"></i></button>

                      <button class="btn btn-danger btnEliminarCiclo" idCiclo="'.$value["id"].'" ><i class="fa fa-times"></i></button>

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
MODAL AGREGAR CICLO
======================================-->

<<div id="modalAgregarCiclo" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Agregar ciclo</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">
            

            <!-- ENTRADA PARA EL CICLO -->
            
            <div class="form-group">
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="nuevoCiclo" placeholder="Ingresar Ciclo"  id="nuevoCiclo"required>

              </div>

            </div>

            <!-- ENTRADA PARA FECHA DOMINGO -->

             <div class="form-group">
              <h5> Ingrese Fecha Inicial y Final Domingo </h5>
              <div class="input-group">

                <input type="date" class="form-control input-lg" name="nuevoFechdi" id="nuevoFechdi" required>

                <input type="date" class="form-control input-lg" name="nuevoFechdf"  id="nuevoFechdf" required>

              </div>

            </div>

            <!-- ENTRADA PARA FERIADO DOMINGO-->

             <div class="form-group">
              <h5> Ingrese Fecha Feriados Domingo </h5>
              <div class="input-group">

                <input type="date" class="form-control input-lg" name="nuevoFechfd1"  id="nuevoFechfd1"  required>

                <input type="date" class="form-control input-lg" name="nuevoFechfd2"  id="nuevoFechfd2"  required>

                <input type="date" class="form-control input-lg" name="nuevoFechfd3"  id="nuevoFechfd3"  required>

              </div>

            </div>

            <!-- ENTRADA PARA FECHA MIERCOLES -->

             <div class="form-group">
              <h5> Ingrese Fecha Inicial y Final Miércoles </h5>
              <div class="input-group">

                <input type="date" class="form-control input-lg" name="nuevoFechmi" id="nuevoFechmi" required>

                <input type="date" class="form-control input-lg" name="nuevoFechmf"  id="nuevoFechmf" required>

              </div>

            </div>

            <!-- ENTRADA PARA FERIADO MIERCOLES-->

             <div class="form-group">
              <h5> Ingrese Fecha Feriados Miercoles </h5>
              <div class="input-group">

                <input type="date" class="form-control input-lg" name="nuevoFechfm1" id="nuevoFechfm1" required>

                <input type="date" class="form-control input-lg" name="nuevoFechfm2" id="nuevoFechfm2" required>

                <input type="date" class="form-control input-lg" name="nuevoFechfm3" id="nuevoFechfm3" required>

              </div>

            </div>


          </div>

        </div>

        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Guardar Ciclo</button>

        </div>

        <?php

          $crearCiclo = new ControladorCiclos();
          $crearCiclo -> ctrCrearCiclo();

        ?>

      </form>

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR CICLO
======================================-->

<div id="modalEditarCiclo" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">Editar Ciclo</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">

          <div class="box-body">
            

            <!-- ENTRADA PARA EL CICLO -->
            
            <div class="form-group">
              <h5> Ingrese Ciclo </h5>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 
                <input type="text" class="form-control input-lg" name="editarCiclo" placeholder="Ingresar Ciclo"  id="editarCiclo"required>
                <input type="hidden" class="form-control input-lg" id="editarId" name="editarId" value="" required>

              </div>

            </div>

            <!-- ENTRADA PARA FECHA DOMINGO -->

             <div class="form-group">
              <h5> Ingrese Fecha Inicial y Final del Domingo </h5>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechdi" placeholder="Ingresar fecha inicial Domingo" id="editarFechdi" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>
                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechdf" placeholder="Ingresar fecha Final Domingo" id="editarFechdf" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

              </div>

            </div>

            <!-- ENTRADA PARA FERIADO DOMINGO-->

             <div class="form-group">
              <h5> Ingrese Fecha Feriados Domingo </h5>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechfd1" placeholder="Ingresar fecha feriado 1 Domingo" id="editarFechfd1" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechfd2" placeholder="Ingresar fecha feriado 2 Domingos" id="editarFechfd2" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechfd3" placeholder="Ingresar fecha feriado 3 Domingo" id="editarFechfd3" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

              </div>

            </div>


            <!-- ENTRADA PARA FECHA INICIAL MIERCOLES -->

             <div class="form-group">
              <h5> Ingrese Fecha Inicial y Final del Miércoles </h5>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechmi" placeholder="Ingresar fecha inicial Miércoles" id="editarFechmi" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechmf" placeholder="Ingresar fecha Final Miércoles" id="editarFechmf" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

              </div>

            </div>

            <!-- ENTRADA PARA FERIADO MIERCOLES-->

             <div class="form-group">
              <h5> Ingrese Fecha Feriados Miercoles </h5>
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechfm1" placeholder="Ingresar fecha feriado 1 Miércoles" id="editarFechfm1" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechfm2" placeholder="Ingresar fecha feriado 2 Miércoles" id="editarFechfm2" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

                <span class="input-group-addon"><i class="fa fa-calendar-o"></i></span> 

                <input type="text" class="form-control input-lg" name="editarFechfm3" placeholder="Ingresar fecha feriado 3 Miércoles" id="editarFechfm3" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required>

              </div>

            </div>

          </div>

        </div>


        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>

          <button type="submit" class="btn btn-primary">Modificar Ciclo</button>

        </div>

     <?php

          $editarCiclo = new ControladorCiclos();
          $editarCiclo -> ctrEditarCiclo();

        ?> 

      </form>

    </div>

  </div>

</div>

<?php

  $borrarCiclo = new ControladorCiclos();
  $borrarCiclo -> ctrBorrarCiclo();

?> 