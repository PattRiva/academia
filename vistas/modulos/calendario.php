<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
      Calendario
      
      <small>Académico</small>
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
      
      <li class="active">Tablero</li>
    
    </ol>

  </section>

  <section class="content">




<div class="col-lg-12">

      <?php 

        if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Maestro") !== false ){ 
          echo '<div class="box box-success">


                <div class="login-logo">
                  <h3> Maestros </h3>
                  <img src="vistas/img/plantilla/inicio1.png" class="img-responsive" style="padding:30px 100px 0px 100px">

                </div>

              </div>';

        } 
        if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Estudiante") !== false){ 
          echo '<div class="box box-success">

                <div class="login-logo">
                  <h3> Estudiantes </h3>
                  <img src="vistas/img/plantilla/inicio.png" class="img-responsive" style="padding:30px 100px 0px 100px">

                </div>

              </div>';

        }


      ?>
     </div>

  </section>
 
</div>
