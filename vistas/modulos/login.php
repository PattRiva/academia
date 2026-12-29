


	
	<link rel="stylesheet" href="vistas/css/style.css">

	</head>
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
		      			<h3 class="mb-4">Ingreso</h3>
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
		      			<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-user"></span></div>
		      			<input type="text" class="form-control rounded-left" placeholder="Usuario/Número de Cédula" name="ingUsuario" required>
		      		</div>
	            	<div class="form-group">
	            		<div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-lock"></span></div>
	              		<input type="password" class="form-control rounded-left" placeholder="Contraseña" name="ingPassword" required>
	            	</div>
	            	<div class="form-group d-flex align-items-center">
		            	<!--<div class="w-100">
		            			<label class="checkbox-wrap checkbox-primary mb-0">Guardar Contraseña
									<input type="checkbox" checked>
									<span class="checkmark"></span>
								</label>
							</div> -->
						<div class="w-100 d-flex justify-content-end">
		            		<button type="submit" class="btn btn-primary rounded submit">Login</button>
	            		</div>
	            	</div>
	            	<div class="form-group mt-4">
								<div class="w-100 text-center">
									<!-- <p class="mb-1">No tiene cuenta? <a href="index.php?idreg=1">Registrarse</a></p> -->
									<p class="mb-1">No tiene cuenta? <a href="datosperfil/index.php" target="_blank">Registrarse</a></p>
									<p><a href="https://api.whatsapp.com/send/?phone=593999829914&text=Bendiciones, se me olvido mi contraseña&type=phone_number&app_absent=0" target="_blank">Olvido la Contraseña</a></p>
								</div>
	            	</div>
	            	<?php
				        $login = new ControladorUsuarios();
				        $login -> ctrIngresoUsuario();
      				?>
	          </form>
	        </div>
				</div>
			</div>
		</div>
	</section>
	</body>
</html>

