
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Inicio
      </h1>
      <ol class="breadcrumb">
        <li><a href="inicio"><i class="fa fa-dashboard"></i> Inicio</a></li>
        <li class="active">Inicio</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-md-3">

          <!-- Profile Image -->
          <div class="box box-success">
            <div class="box-body box-profile">
              <?php if ($_SESSION['foto']==''){
                $foto='vistas/img/usuarios/default/anonymous.png';
              }else{
                $foto=$_SESSION['foto'];
              }?>
              <img class="profile-user-img img-responsive img-circle" src="<?php echo $foto ?>" alt="User profile picture">

              <h3 class="profile-username text-center"><?php echo $_SESSION["nombre"] ?></h3>

              <p class="text-muted text-center"><?php echo $_SESSION["usuario"] ?></p>

              <ul class="list-group list-group-unbordered">
                <li class="list-group-item">
                  <b>Ciclo</b> <a class="pull-right"><?php echo $_SESSION["ciclo1"] ?></a>
                </li>
                <li class="list-group-item">
                  <b>Curso</b> <a class="pull-right"><?php echo $_SESSION["materia"] ?></a>
                </li>
                <li class="list-group-item">
                  <b>Perfil</b> <a class="pull-right"><?php echo $_SESSION["perfil"] ?></a>
                </li>
              </ul>

              <a href="crear-venta" class="btn btn-success btn-block"><b>Inscripción Nuevo Ciclo</b></a>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

          <!-- About Me Box -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Grupos de Whatsapp</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <strong><i class="fa fa-book margin-r-5"></i> Este ciclo estas inscrito en</strong>

              <hr>
<?php
            $tabla = "ventas";
            $item  = "id_cliente2";
            $valor = $_SESSION["usuario"];
            $ciclo = $_SESSION["ciclo1"];
            $respuesta = ModeloVentas::mdlMostrarVentas($tabla, $item, $valor,$ciclo);
            if (is_countable($respuesta)) {
                 $item_count = count($respuesta);
            } else {
              $item_count = 0; // or handle the non-countable case as needed
            }

            for($i = 0; $i < $item_count; $i++){
                $pos=strpos($respuesta[$i]["productos"],":",8);
                $pos1=strpos($respuesta[$i]["productos"],",",35);
                $prod=substr($respuesta[$i]["productos"],$pos+2,$pos1-$pos-3);
                echo '<h3>'.$prod.'</h3>';

                $tabla = "cursos";
                $item  = "grupows";
                $valor = $prod;
                $grupows=ModeloCursos::mdlMostrarCursos($tabla, $item, $valor,"","","");
                $url = $grupows["grupows"];
                echo '<a href="' . $url . '"target="_blank"><button type="submit" class="btn btn-primary pull-right btn-block btn-sm">Unirse al Grupo de Watsapp</button></a>';
                
            }

        ?>
        <br>
              <hr>

              <strong><i class="fa fa-file-text-o margin-r-5"></i> Para ser parte del grupo de su curso</strong>

              <p>Por favor haga click en el link para ser parte del Grupo y conocer quién es su maestro, Solicite "Unirse al Grupo."</p>

              <strong><i class="fa fa-file-text-o margin-r-5"></i> Si estás cambiando de horario</strong>

              <p>Si usted se cambia de horario y ya está en otro chat de la Academia, debe salir de su Grupo anterior para poder ingresar al nuevo grupo</p>

            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
        <div class="col-md-9">
          <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#activity" data-toggle="tab">Anuncios</a></li>
              <li><a href="#timeline" data-toggle="tab">Récord Acádemico</a></li>
              <li><a href="#settings" data-toggle="tab">Perfil</a></li>
            </ul>
            <div class="tab-content">
              <div class="active tab-pane" id="activity">

                <!-- Post -->
                <div class="post clearfix">
                  <div class="user-block">
                    <img class="img-circle img-bordered-sm" src="vistas/img/usuarios/admin/191.jpg" alt="User Image">
                        <span class="username">
                          <a>QR Estudiante</a>
                        </span>
                  </div>
                  <!-- /.user-block -->
                  <?php
                    include "barcode/barcode.php";
                    $generator = new barcode_generator();
                    //header('Content-Type: image/svg+xml');
                    $symbology="qr";
                    $data=$_SESSION["usuario"]." ".$_SESSION["nombre"];
                    $options="";
                    $svg = $generator->render_svg($symbology, $data, $options);
                    echo $svg;
                ?>
                </div>
                <!-- /.post -->

                <!-- Post -->
                <div class="post">
                  <div class="user-block">
                    <img class="img-circle img-bordered-sm" src="vistas/img/usuarios/admin/191.jpg" alt="User Image">
                        <span class="username">
                          <a>Información</a>
                        </span>
                  </div>
                  <!-- /.user-block -->
                  <div class="row margin-bottom">
                    <div class="col-sm-6">
                      <img class="img-responsive" src="vistas/img/plantilla/inicio2.png" alt="Photo">
                    </div>
                    <div class="col-sm-6">
                      <video autoplay muted loop playsinline width="300" height="500" controls>
                        <source src="vistas/img/plantilla/inicio.mp4" type="video/mp4">
                        Tu navegador no soporta la reproducción de video.
                      </video>
                    </div>
                    <div class="col-sm-6">

                    </div>
                  </div>
                </div>

              </div>

              <!-- /.tab-pane -->
              <div class="tab-pane" id="timeline">

                <div class="modal-header" style="background:#3c8dbc; color:white">

                  <button type="button" class="close" data-dismiss="modal">&times;</button>

                  <h4 class="modal-title">ACADEMIA</h4>

                </div>
                <div class="modal-body">

                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>Ciclo</th>
                        <th>Curso</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                     
                      <?php

                          $item = 'id_cliente1';
                          $valor = $_SESSION["usuario"];
                          $ciclo = '';

                          $record = ControladorVentas::ctrMostrarVentas($item, $valor, $ciclo);
                                
                          foreach ($record as $key => $value) {
                            $pos=strpos($value["productos"],":",8);
                            $pos1=strpos($value["productos"],",",35);
                            $prod=substr($value["productos"],$pos+2,$pos1-$pos-3);
                            
                            echo '<tr> <td>'.$value["ciclo"].'</td> <td>'.$prod.'</td> <td>'.$value["Estado"].'</td> </tr>';
                          }

                      ?>
                   
                    </tbody>
                  </table>
                </div>

              </div>
              <!-- /.tab-pane -->

              <div class="tab-pane" id="settings">
                
              </div>
              <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
          </div>
          <!-- /.nav-tabs-custom -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->

    </section>
    <!-- /.content -->
  </div>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
      <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
      <!-- Home tab content -->
      <div class="tab-pane" id="control-sidebar-home-tab">
        <h3 class="control-sidebar-heading">Recent Activity</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-birthday-cake bg-red"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                <p>Will be 23 on April 24th</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-user bg-yellow"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>

                <p>New phone +1(800)555-1234</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>

                <p>nora@example.com</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-file-code-o bg-green"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>

                <p>Execution time 5 seconds</p>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

        <h3 class="control-sidebar-heading">Tasks Progress</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Custom Template Design
                <span class="label label-danger pull-right">70%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Update Resume
                <span class="label label-success pull-right">95%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-success" style="width: 95%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Laravel Integration
                <span class="label label-warning pull-right">50%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Back End Framework
                <span class="label label-primary pull-right">68%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

      </div>
      <!-- /.tab-pane -->
      <!-- Stats tab content -->
      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
      <!-- /.tab-pane -->
      <!-- Settings tab content -->
      <div class="tab-pane" id="control-sidebar-settings-tab">
        <form method="post">
          <h3 class="control-sidebar-heading">General Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Report panel usage
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Some information about this general settings option
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Allow mail redirect
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Other sets of options are available
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Expose author name in posts
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Allow the user to show his name in blog posts
            </p>
          </div>
          <!-- /.form-group -->

          <h3 class="control-sidebar-heading">Chat Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Show me as online
              <input type="checkbox" class="pull-right" checked>
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Turn off notifications
              <input type="checkbox" class="pull-right">
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Delete chat history
              <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
            </label>
          </div>
          <!-- /.form-group -->
        </form>
      </div>
      <!-- /.tab-pane -->
    </div>
  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

</body>
</html>
