<?php

  if($_SESSION["perfil"] == "Estudiante"){

    // $item  = "RollId1";
    // $valor = $_SESSION["usuario"];
    // $perfil = ControladorPersonas::ctrMostrarPersonas($item, $valor);
    // foreach ($perfil as $key => $value){
      // if($value["autoriza"] == ""){

        // echo '<script>

         //  window.location = "perfil";

        // </script>';

        // return;
      // }

    // }

    $tabla = "ventas";
    $item = "id_cliente";
    //$valor = $_POST["seleccionarCliente"];
    $valor = $_SESSION['usuario'];
    $ciclo = $_SESSION['ciclo1'];

    $traerVenta = ModeloVentas::mdlMostrarVentas($tabla, $item, $valor,$ciclo);

    if($traerVenta["id_cliente"] == $valor){
          echo'<script>

        swal({
            type: "error",
            title: "Ya existe una Inscripcion en este ciclo, Por favor Contactese con el Administrador",
            showConfirmButton: true,
            confirmButtonText: "Cerrar"
            }).then(function(result){
                if (result.value) {

                window.location = "ventas";

                }
              })

        </script>';
        return;
    }
echo'<script>
Swal.fire({
  imageUrl: "./vistas/img/pago.png",
  imageHeight: 500
});
</script>';

  }

if($_SESSION['ciclo1'] == ""){
    
    echo '<script>

          window.location = "noinscripcion";

        </script>';
    return;
  } 

?>


<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      <?php $ciclo= $_SESSION['ciclo1'] ; ?>
      Inscripción al <?php echo $ciclo; ?>
    
    </h1>
    <h5>

      Por favor selecciona el curso y el horario en el que vas a estudiar.
    
    </h5>
    <h5>

      En el caso que no conste el curso consecutivo a estudiar. Por favor Comunicate al 0993361662
    
    </h5>
    <h5>

      Los cursos para jóvenes son para edades de 15 a 22 años
    
    </h5>

    <ol class="breadcrumb">
      
      <li><a href="#"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Crear Inscripcion</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="row">

      <!--=====================================
      EL FORMULARIO
      ======================================-->
      
      <div class="col-lg-5 col-xs-12">
        
        <div class="box box-success">
          
        <!-- <div class="box-header with-border"></div>
        <div class="alert alert-success">Para Transferencias de otros Bancos, Por favor envie foto del comprobante al 0993361662</div>
        <div>
            <a href="https://api.whatsapp.com/send/?phone=593993361662&text=Comprobante de Pago de: &type=phone_number&app_absent=0" target="_blank">
                <button> Enviar Foto</button>
            </a> 
        </div> -->

          <form role="form" method="post" class="formularioVenta">

            <div class="box-body">
  
              <div class="box">

                <!--=====================================
                ENTRADA DEL VENDEDOR
                ======================================-->
            
                <div class="form-group">
                
                  <div class="input-group">
                    
                    <span class="input-group-addon"><i class="fa fa-user"></i></span> 

                    <input type="text" class="form-control" id="nuevoVendedor" value="<?php echo $_SESSION["usuario"]; ?>" readonly>

                    <input type="hidden" name="idVendedor" id="idVendedor" value="<?php echo $_SESSION["usuario"]; ?>">
                    <input type="hidden" name="idMateria" id="idMateria" value="<?php echo $_SESSION["materia"]; ?>">
                    <input type="hidden" name="idHorario" id="idHorario" value="<?php echo $_SESSION["horario"]; ?>">

                  </div>

                </div> 

                <!--=====================================
                ENTRADA DEL CÓDIGO
                ======================================--> 

                <div class="form-group">
                  
                  <div class="input-group">
                    
                    <span class="input-group-addon"><i class="fa fa-clipboard"></i></span>

                    <?php

                    $item = null;
                    $valor = null;

                    $ventas = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);

                    if(!$ventas){

                      echo '<input type="text" class="form-control" id="nuevaVenta" name="nuevaVenta" value="20001" readonly>';
                  

                    }else{

                      foreach ($ventas as $key => $value) {
                        
                        $codigo = $value["codigo"] + 1;
                      
                      }

                      



                      echo '<input type="text" class="form-control" id="nuevaVenta" name="nuevaVenta" value="'.$codigo.'" readonly>';
                  

                    }

                    ?>
                    
                    
                  </div>
                
                </div>

                <!--=====================================
                ENTRADA DEL CLIENTE
                ======================================--> 

                <div class="form-group">
                  
                  <div class="input-group">
                    
                    <span class="input-group-addon"><i class="fa fa-users"></i></span>
                    
                    <select class="form-control" id="seleccionarCliente" name="seleccionarCliente" required>

                    <option value="">Seleccionar Estudiante</option>

                    <?php

                      if($_SESSION["perfil"] == "Administrador"){
                          $item  = null;
                          $valor = null;
                      }else{
                          $item  = "usuario1";
                          $valor = $_SESSION["usuario"];
                      }


                      $categorias = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);

                       foreach ($categorias as $key => $value) {


    $tabla1 = "ventas";
    $item1 = "repite";
    $valor1 = $_SESSION['usuario'];
    $ciclo1 = $value['materia'];
    $traerRepite = ModeloVentas::mdlMostrarVentas($tabla1, $item1, $valor1,$ciclo1);
    $pp=count($traerRepite);

    

    if($pp>0){
          echo'<script>

        swal({
            type: "error",
            title: "Esta retomando el Curso, Si no es así Por favor Contactese con el Administrador",
            showConfirmButton: true,
            confirmButtonText: "Cerrar"
            }).then(function(result){
                if (result.value) {

                }
              })

        </script>';
    }




                         if ($_SESSION['ciclo1'] == $value["ciclo"]) {

                          $subsidio = $value["valor"];
                          $notaSubsidio = $value["motivo"];

                        }else{
                          $subsidio = 0;
                        }

                        if ($item==null){
                          $notaSubsidio ='';
                        }

                        if($pp>0){

                          if (strpos($ciclo1, "FLET") !== false){
                            $subsidio = 15;
                          }else{
                            $subsidio = 6;
                          }
                          
                          $notaSubsidio = 'Retoma curso';
                        }

                         echo '<option value="'.$value["usuario"].'">'.$value["apellido"]." ".$value["nombre"]." - ".$value["materia"].'</option>';

                       }

                    ?>

                    </select>
                  
                  </div>
                
                </div>


                <!--=====================================
                ENTRADA PARA AGREGAR PRODUCTO
                ======================================--> 

                <div class="form-group row nuevoProducto">

                

                </div>

                <input type="hidden" id="listaProductos" name="listaProductos">


                <!--=====================================
                BOTÓN PARA AGREGAR PRODUCTO
                ======================================-->

                <button type="button" class="btn btn-default hidden-lg btnAgregarProducto">Agregar Curso</button>

                <hr>

                <div class="row">

                  <!--=====================================
                  ENTRADA IMPUESTOS Y TOTAL
                  ======================================-->
                  
                  <div class="col-xs-8 pull-right">
                    
                    <table class="table">

                      <thead>

                        <tr>
                          <th></th>
                          <th>Total a Pagar</th>      
                        </tr>

                      </thead>

                      <tbody>
                      
                        <tr>
                          
                          <td style="width: 50%">
                            
                            <div class="input-group">
                           
                              <input type="hidden" class="form-control input-lg" min="0" id="nuevoImpuestoVenta" name="nuevoImpuestoVenta" value=<?php echo $subsidio ?> required readonly>

                               <input type="hidden" name="nuevoPrecioImpuesto" id="nuevoPrecioImpuesto" required>

                               <input type="hidden" name="nuevoPrecioNeto" id="nuevoPrecioNeto" required>
                               <input type="hidden" class="form-control" id="nuevoCiclo" name="nuevoCiclo" value="<?php echo $_SESSION['ciclo1'] ?>" >
                        
                            </div>

                          </td>


                           <td style="width: 50%">
                            
                            <div class="input-group">
                           
                              <span class="input-group-addon"><i class="ion ion-social-usd"></i></span>

                              <input type="text" class="form-control input-lg" id="nuevoTotalVenta" name="nuevoTotalVenta" total=""  readonly>

                              <input type="hidden" name="totalVenta" id="totalVenta">
                              
                        
                            </div>

                          </td>

                        </tr>

                      </tbody>

                    </table>

                  </div>

                </div>

                <hr>

                <!--=====================================
                ENTRADA MÉTODO DE PAGO
                ======================================-->

                <!-- ENTRADA PARA LA FECHA DE PAGO -->
          
            <div class="form-group">
              <!-- <img src="vistas/img/pago.png"  width="500px"> -->

              <div class="alert alert-danger">IMPORTANTE: <br>
                                              1. Realice UNA TRANSFERENCIA por estudiante <br>
                                              2. Inscripciones sin pago, serán borradas <br>
                                              3. Si va a pagar 2 semanas más tarde, sólo cuando realice el pago podrá inscribirse</div> 
              <div> <br> </div>
              <div> Fecha de Pago </div>
              
                <div class="input-group">
              
                  <span class="input-group-addon"><i class="fa fa-calendar"></i></span> 

                  <input type="text" class="form-control" name="fechaPago" id="fechaPago"   required>

                </div>

            </div>

                <div class="form-group row">
                  
                  <div class="col-xs-6" style="padding-right:0px">
                    <div> Forma de Pago </div>
                    
                     <div class="input-group">
                  
                      <select class="form-control" id="nuevoMetodoPago" name="nuevoMetodoPago" required>
                        <option value="">Seleccione método de pago</option>
                        <option value="EF">Efectivo</option>
                        <option value="TP">Transferencia Pichincha</option>
                        <option value="TO">Transferencia otros Bancos</option>    
                        <!-- <option value="DU">De Una</option>    
                        <option value="AU">Autorización</option>    -->        
                      </select>    

                    </div>

                  </div>
                  <div> Documento</div>
                  <div class="cajasMetodoPago"></div>

                  <input type="hidden" id="listaMetodoPago" name="listaMetodoPago">

                </div>

            <!-- ENTRADA PARA EL CORREO -->
            
            <div class="form-group">
              <div> Observaciones </div>
              
              <div class="input-group">
              
                <span class="input-group-addon"><i class="fa fa-bars"></i></span> 

                <input type="text" class="form-control" id="obsPago" name="obsPago" value="<?php echo ''.$notaSubsidio ?>" >

              </div>

            </div>

            <p style="color: red">Para Transferencias de otros Bancos, Por favor envie foto del comprobante al 0993361662
            <a href="https://api.whatsapp.com/send/?phone=593993361662&text=Bendiciones, Comprobante de Pago de: &type=phone_number&app_absent=0" target="_blank">
                 --> Enviar Foto
            </a> </p>
      
            </div>

          </div>

          <div class="box-footer">

            <button type="submit" class="btn btn-primary pull-right">Guardar Inscripción</button>

          </div>


        </form>


        <?php

          $guardarVenta = new ControladorVentas();
          $guardarVenta -> ctrCrearVenta();
          
        ?>

        </div>
            
      </div>

      <!--=====================================
      LA TABLA DE PRODUCTOS
      ======================================-->

      <div class="col-lg-7 hidden-md hidden-sm hidden-xs">
        
        <div class="box box-warning">

          <div class="box-header with-border"></div>

          <div class="box-body">
            
            <table class="table table-bordered table-striped dt-responsive tablaVentas">
              
               <thead>

                 <tr>
                  <th style="width: 10px">#</th>
                  <th>Materia</th>
                  <th>Horario</th>
                  <!-- <th>Paralelo</th>
                  <th>Valor</th> -->
                  <th>Acciones</th>
                </tr>

              </thead>
              

            </table>

          </div>

        </div>


      </div>

    </div>
   
  </section>

</div>


