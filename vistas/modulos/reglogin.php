
	
	<link rel="stylesheet" href="vistas/css/style.css">


	<body>
	<section class="ftco-section">
		<div id="back"></div>
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
					<img src="vistas/img/plantilla/logo1.png" class="img-responsive" style="padding:30px 100px 0px 100px">
				</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-md-7 col-lg-5">
					<div class="login-wrap p-4 p-md-5">
		      	<div class="d-flex">
		      		<div class="w-100">
		      			<h3 class="mb-4">Registro</h3>
		      		</div>
							<div class="w-100">
								<p class="social-media d-flex justify-content-end">
									<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a>
									<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a>
								</p>
							</div>
		      	</div>
						<form method="post" class="login-form">
		      		<div class="form-group">
		      			<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-credit-card"></span></div>
		      			<input type="text" class="form-control" placeholder="Número de Cédula" name="nuevoUsuario" required>
		      		</div>
	            <div class="form-group">
	            	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-user"></span></div>
	              <input type="text" class="form-control" placeholder="Nombre" name="nuevoNombre" required>
	            </div>
	            <div class="form-group">
	            	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-user"></span></div>
	              <input type="text" class="form-control" placeholder="Primer Apellido" name="nuevoApellido" required>
	            </div>
	            <div class="form-group">
	            	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-user"></span></div>
	              <input type="text" class="form-control" placeholder="Segundo Apellido" name="nuevoApellido1" required>
	            </div>
	            <div class="form-group">
	            	<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-phone"></span></div>
	              <input type="text" class="form-control" placeholder="Whatsapp" name="nuevoTelefono" required>
	            </div>


	            <div class="form-group d-flex align-items-center">
	            	<!-- <div class="w-100">
	            		<label class="checkbox-wrap checkbox-primary mb-0">Guardar Contraseña
									  <input type="checkbox" checked>
									  <span class="checkmark"></span>
									</label>
								</div> -->
								<div class="w-100 d-flex justify-content-end">
		            	<button type="submit" class="btn btn-primary rounded submit">Registro</button>
	            	</div>
	            </div>
	            <div class="form-group mt-4">
								<div class="w-100 text-center">
									<p class="mb-1"> Tiene cuenta? <a href="index.php?idreg=0">Inicio Sesión</a></p>
									<p><a href="https://api.whatsapp.com/send/?phone=593999829914&text=Bendiciones, necesito Ayuda&type=phone_number&app_absent=0" target="_blank">Necesito Ayuda</a></p>
								</div>
	            </div>
	            <?php
				        $login = new ControladorUsuarios();
				        $login -> ctrRegistroUsuario();
      				?>
	          </form>
	        </div>
				</div>
			</div>
		</div>
	</section>
	</body>
</html>

