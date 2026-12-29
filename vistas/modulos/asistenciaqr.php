<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      ASISTENCIA QR
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Tablero</li>
    
    </ol>

  </section>

  <section class="content">
<div class="box">
    <div class="col-lg-12">

     <div class="box box-success">

      <div class="login-logo">
        <div >
          <div class="col-sm-4 shadow p-3">
            <?php   
              $ciclo=$_SESSION["ciclo1"];
              $reg=$_SESSION["usuario"];
            ?>
            <input type="text" class="form-control input" id="qr_ciclo" name="qr_ciclo" value="<?php echo $ciclo?>" readonly>
            <input type="text" class="form-control input" id="qr_reg" name="qr_reg" value="<?php echo $reg?>" readonly>
            <h5 class="text-center">Escanear codigo QR</h5>
            <div class="row text-center">
              <a id="btn-scan-qr" href="">
                <img src="vistas/img/1499401426qr_icon.svg" class="img-fluid text-center" width="90">
              <a/>
              <canvas hidden="" id="qr-canvas" class="img-fluid"></canvas>
            </div>
              <div class="row mx-5 my-3">
                <button class="btn btn-success btn-sm rounded-3 mb-2" onclick="encenderCamara()">Encender camara</button>
                <button class="btn btn-danger btn-sm rounded-3" onclick="cerrarCamara()">Detener camara</button>
                <button class="btn btn-primary btn-sm rounded-3" type="button"  id="Buscar" >Buscar</button>
                <form  method="post">
                  
                  
                  <input type="text" class="form-control input-lg" id="qr_id" name="qr_id">
                  <input type="text" class="form-control input-lg" id="qr_nombre" name="qr_nombre" readonly>
                  <input type="hidden" class="form-control input-lg" id="qr_materia" name="qr_materia" >
                  <input type="hidden" class="form-control input-lg" id="qr_estado" name="qr_estado">

            <div class="form-group">
              <div class="input-group col-lg-12" >
                <select class="form-control input-lg" id="idMaterial" name="idMaterial">

                  <option value="0">Selecionar Kit</option>

                  <option value="1">1</option>

                  <option value="2">2</option>

                  <option value="3">3</option>

                  <option value="4">4</option>

                  <option value="5">5</option>

                  <option value="6">6</option>
                  
                  <option value="7">7</option>

                  <option value="8">8</option>

                  <option value="9">9</option>

                  <option value="10">10</option>

                  <option value="11">11</option>

                  <option value="12">12</option>

                  <option value="13">13</option>
                  
                  <option value="14">14</option>

                  <option value="15">15</option>

                </select>

              </div>
              <div class="input-group col-lg-12" >
                <select class="form-control input-lg" id="idEscaner" name="idEscaner">

                  <option value="Ninguno">No pide Proyector/Pantalla</option>
                  <option value="Escaner 1">Proyector 1</option>
                  <option value="Escaner 2">Proyector 2</option>
                  <option value="Escaner 2">Proyector 3</option>
                  <option value="Escaner 2">Pantalla 1</option>
                  <option value="Escaner 2">Pantalla 2</option>

                </select>

              </div>


              <div class="input-group col-lg-12" >
                <select class="form-control input-lg" id="idCarpeta" name="idCarpeta">

                  <option value="Si">Si entrega Carpeta</option>

                  <option value="No">No entrega Carpeta</option>

                </select>

              </div>

              <input type="text" class="form-control input-lg" id="idObs" name="idObs" placeholder="Obs.">

            </div>
                  <button type="submit" class="btn btn-success btn-sm rounded-3"  onclick="Registro('Entrada')" >Registrar Entrada</button>
                  <button type="submit" class="btn btn-primary btn-sm rounded-3"  onclick="Registro('Salida')" >Registrar Salida</button>
                   <br>
                   <br>
                   <br>
                </form>
              </div>
          </div>
        </div>

      </div>
     </div>
    </div>


      <div class="box-body">

       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>Nombre</th>
           <th>Registro</th>
           <th>Fecha</th>
           <th>Hora</th>
           <th>#Kits</th>
           <th>Proy/Pant</th>
           <th>Carpeta</th>
           <th>Obs</th>
           <th>Registrado por</th>

         </tr> 

        </thead>

        <tbody>

        <?php

        $item = null;
        $valor = null;

        $Asistencia = ControladorAsistencia::ctrMostrarAsistencia($item, $valor);

       foreach ($Asistencia as $key => $value){
          $nn = $value["nombre"]." ".$value["apellido"];
          $nn1 = $value["nombre1"]." ".$value["apellido1"];
          echo ' <tr>
                  <td>'.($key+1).'</td>
                  <td>'.$nn.'</td>
                  <td>'.$value["fecha"].'</td>
                  <td>'.$value["tipo"].'</td>
                  <td>'.$value["hora"].'</td>
                  <td>'.$value["material"].'</td>
                  <td>'.$value["escaner"].'</td>
                  <td>'.$value["carpeta"].'</td>
                  <td>'.$value["obs"].'</td>
                  <td>'.$nn1.'</td>

                </tr>';
        }


        ?> 

        </tbody>

       </table>

      </div>
    </div>
  </section>
 
</div>
<audio id="audioScaner" src="assets/sonido.mp3"></audio>
<script src="assets/js/index.js"></script>
