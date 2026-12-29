 <header class="main-header">
 	
	<!--=====================================
	LOGOTIPO
	======================================-->
	<a href="inicio" class="logo">
		
		<!-- logo mini -->
		<span class="logo-mini">
			
			<img src="vistas/img/plantilla/icono-blanco.png" class="img-responsive" style="padding:10px">

		</span>

		<!-- logo normal -->

		<span class="logo-lg">
			
			<img src="vistas/img/plantilla/logo.png" class="img-responsive" style="padding:10px 0px">

		</span>

	</a>

	<!--=====================================
	BARRA DE NAVEGACIÓN
	======================================-->
	<nav class="navbar navbar-static-top" role="navigation">
		
		<!-- Botón de navegación -->

	 	<a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        	
        	<span class="sr-only">Toggle navigation</span>
        	
        	<span ><?php  $ciclo=$_SESSION["ciclo"]; echo $ciclo; ?></span>
      	
      	</a>

      	<!-- perfil de usuario -->

		<div class="navbar-custom-menu">
				
			<ul class="nav navbar-nav">

				<!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
	            <?php

					if($_SESSION["foto"] != ""){

						echo '<img src="'.$_SESSION["foto"].'" class="user-image" alt="User Image">';

					}else{


						echo '<img src="vistas/img/usuarios/default/anonymous.png" class="user-image">';

					}


				?>
	            <span class="hidden-xs"><?php  echo $_SESSION["nombre"]; ?></span>

            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                
                <?php

					if($_SESSION["foto"] != ""){

						echo '<img src="'.$_SESSION["foto"].'" class="img-circule" alt="User Image">';

					}else{


						echo '<img src="vistas/img/usuarios/default/anonymous.png" class="user-image">';

					}


				?>


                <p>
                  <?php  echo $_SESSION["nombre"]; ?>
                  <small><?php  echo $_SESSION["usuario"]; ?></small>
                </p>
              </li>
              <!-- Menu Body -->
              <li class="user-body">
                <div class="row">
                  <div class="col-xs-4 text-center">
                    <a href="ventas">Record</a>
                  </div>
                  <div class="col-xs-4 text-center">
                    <a href="calendario">Calendario</a>
                  </div>
                  <div class="col-xs-4 text-center">
                    <a href="malla">Malla</a>
                  </div>
                </div>
                <!-- /.row -->
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="perfil" class="btn btn-default btn-flat">Perfil</a>
                </div>
                <div class="pull-right">
                  <a href="salir" class="btn btn-default btn-flat">Cerrar Sesión</a>
                </div>
              </li>
            </ul>
          </li>


			</ul>

		</div>



		<!-- lenguaje -->

		<div class="navbar-custom-menu">
				
			<ul class="nav navbar-nav">

				<li class="dropdown user user-menu">
					
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">

					<?php


						if ($_SESSION["lang"] == 'en'){
							echo '<img src="vistas/img/plantilla/en.png" class="user-image">';
						}else{
							echo '<img src="vistas/img/plantilla/es.png" class="user-image">';
						}
						



					?>
						
						<span class="hidden-xs"><?php  echo $_SESSION["lang"]; ?></span>

					</a>

					<!-- Dropdown-toggle -->

					<ul class="dropdown-menu">

						<li class="user-body">
							
							<div class="pull-right">
	
								<a href="inicio" onclick="escogeLang('en','<?php  echo $_SESSION["usuario"]; ?>');" >Inglés</a>

							</div>

						</li>
						
						<li class="user-body">
							
							<div class="pull-right">
								<a href="inicio" onclick="escogeLang('es','<?php  echo $_SESSION["usuario"]; ?>');" >Español</a>

							</div>

						</li>

					</ul>

				</li>

			</ul>

		</div>

	</nav>

 </header>