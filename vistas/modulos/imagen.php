<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Carga de
      
      <small>Imagenes</small>
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Imagen</li>
    
    </ol>

  </section>

  <section class="content">




<div class="col-lg-12">

          <form role="form" method="post" enctype="multipart/form-data">
            <div class="form-group">
              
              <div class="panel">SUBIR CALENDARIO ESTUDIANTE</div>

              <input type="file" class="nuevaFoto" name="editarFoto">

              <p class="help-block">Peso máximo de la foto 2MB</p>

            </div> 
            <div >
              <button type="submit" class="btn btn-primary">Subir imagen</button>
              <h1> </h1>
            </div>

            <?php
              $editarPersonas = new ControladorImagen();
              $editarPersonas -> ctrSubirCalendarioE();
            ?> 
          </form>

          <form role="form" method="post" enctype="multipart/form-data">
            <div class="form-group">
              
              <div class="panel">SUBIR CALENDARIO MAESTRO</div>

              <input type="file" class="nuevaFoto1" name="editarFoto1">

              <p class="help-block">Peso máximo de la foto 2MB</p>

            </div> 
            <div >
              <button type="submit" class="btn btn-primary">Subir imagen</button>
              <h1> </h1>
            </div>

            <?php
              $editarPersonas = new ControladorImagen();
              $editarPersonas -> ctrSubirCalendarioM();
            ?> 
          </form>
        
     </div>

  </section>
 
</div>
