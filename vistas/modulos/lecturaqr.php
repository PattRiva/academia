<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      LECTURA QR
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Tablero</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="col-lg-12">

     <div class="box box-success">

      <div class="login-logo">
        <div >
          <div class="col-sm-4 shadow p-3">
            <h5 class="text-center">Escanear codigo QR</h5>
            <div class="row text-center">
              <a id="btn-scan-qr" href="">
                <img src="vistas/img/1499401426qr_icon.svg" class="img-fluid text-center" width="175">
              <a/>
              <canvas hidden="" id="qr-canvas" class="img-fluid"></canvas>
            </div>
              <div class="row mx-5 my-3">
                <button class="btn btn-success btn-sm rounded-3 mb-2" onclick="encenderCamara()">Encender camara</button>
                <button class="btn btn-danger btn-sm rounded-3" onclick="cerrarCamara()">Detener camara</button>
                <form  method="post">
                  <?php   $ciclo=$_SESSION["ciclo1"];?>
                  <input type="text" class="form-control input-lg" id="qr_ciclo" name="qr_ciclo" value="<?php echo $ciclo?>">
                  <input type="text" class="form-control input-lg" id="qr_id" name="qr_id">
                  <input type="text" class="form-control input-lg" id="qr_nombre" name="qr_nombre">
                  <input type="text" class="form-control input-lg" id="qr_materia" name="qr_materia" >
                  <input type="text" class="form-control input-lg" id="qr_estado" name="qr_estado">
                  <button type="button" class="btn btn-primary btn-block " id="Buscar" >Buscar</button>
                  <br> 
                  <button type="submit" class="btn btn-primary btn-block btn-flat" onclick="Entregar()" >Entregar Material</button>
                </form>
              </div>
          </div>
        </div>
        
      </div>
     </div>
    </div>

  </section>
 
</div>
<audio id="audioScaner" src="assets/sonido.mp3"></audio>
<script src="assets/js/index.js"></script>
