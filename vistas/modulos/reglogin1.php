<div id="back"></div>

<div class="login-box">
  
  <div class="login-logo">

    <img src="vistas/img/plantilla/logo1.png" class="img-responsive" style="padding:30px 100px 0px 100px">

  </div>

  <div class="login-box-body">

    <p class="login-box-msg">Registro</p>

    <form method="post">

      <div class="form-group has-feedback">

        <input type="text" class="form-control" placeholder="Número de Cédula" name="nuevoUsuario" required>
        <span class="glyphicon glyphicon-off form-control-feedback"></span>

      </div>
      <div class="form-group has-feedback">

        <input type="text" class="form-control" placeholder="Nombre" name="nuevoNombre" required>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>

      </div>

      <div class="form-group has-feedback">

        <input type="text" class="form-control" placeholder="Primer Apellido" name="nuevoApellido" required>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>

      </div>

      <div class="form-group has-feedback">

        <input type="text" class="form-control" placeholder="Segundo Apellido" name="nuevoApellido1" required>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>

      </div>

      <div class="form-group has-feedback">

        <input type="text" class="form-control" placeholder="Whatsapp" name="nuevoTelefono" required>
        <span class="glyphicon glyphicon-phone form-control-feedback"></span>

      </div>

      <div class="row">
       
        <div class="col-xs-6">

          <button type="submit" class="btn btn-primary btn-block btn-flat" name="ingreso" >Registro</button>

        </div>
        <div class="col-xs-6">


         <a href="index.php?idreg=0"  > Ingreso a Sesión</a>
        </div>
      </div>

      <?php


        $login = new ControladorUsuarios();
        $login -> ctrRegistroUsuario();

        
      ?>

    </form> 

  </div>

</div>
