<aside class="main-sidebar">

	 <section class="sidebar">

		<ul class="sidebar-menu">

		<?php
		$perfil = $_SESSION["perfil"];
		echo '<li>

				<a href="mision">

					<i class="fa fa-user"></i>
					<span>'.$lang["menu_mision"].'</span>

				</a>

			</li>';


		if(strpos($perfil, "Administrador") !== false){

			echo '

			<li>

				<a href="consulta">

					<i class="fa fa-cog"></i>
					<span>'.$lang["menu_consulta"].'</span>

				</a>

			</li>


			<li>

				<a href="ciclos">

					<i class="fa fa-cog"></i>
					<span>'.$lang["menu_ciclos"].'</span>

				</a>

			</li>'; }

			if(strpos($perfil, "Administrador") !== false){

				echo '<li>

					<a href="usuarios">

						<i class="fa fa-user"></i>
						<span>'.$lang["menu_usuarios"].'</span>

					</a>

				</li>';
			}else{
				echo '<li>

					<a href="usuarios">

						<i class="fa fa-user"></i>
						<span>'.$lang["menu_pass"].'</span>

					</a>

				</li>';


			}

			if(strpos($perfil, "Administrador") !== false){

				echo '<li>

					<a href="materias">

						<i class="fa fa-book"></i>
						<span>'.$lang["menu_materias"].'</span>

					</a>

				</li>

				<li>

					<a href="horarios">

						<i class="fa fa-calendar"></i>
						<span>'.$lang["menu_horarios"].'</span>

					</a>

				</li>

				<li>

					<a href="paralelos">

						<i class="fa fa-asterisk"></i>
						<span>'.$lang["menu_paralelos"].'</span>

					</a>

				</li>';

		}

		if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Maestro") !== false || strpos($perfil, "Auxiliar") !== false){

			echo '

			

			<li>

				<a href="cursos">

					<i class="fa fa-pencil"></i>
					<span>'.$lang["menu_cursos"].'</span>

				</a>

			</li>'

			;

		}

		if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Coordinador") !== false){

			echo '

			

			<li>

				<a href="cursos1">

					<i class="fa fa-pencil"></i>
					<span>'.$lang["menu_cursos1"].'</span>

				</a>

			</li>'

			;

		}

		if(strpos($perfil, "Administrador") !== false){

			echo '

			

			<li>

				<a href="dones">

					<i class="fa fa-user"></i>
					<span>'.$lang["menu_dones"].'</span>

				</a>

			</li>'

			;

		}

		if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Auxiliar") !== false || strpos($perfil, "Counter") !== false){

			echo '

			

			<li>

				<a href="entrega">

					<i class="fa fa-pencil"></i>
					<span>'.$lang["menu_entrega"].'</span>

				</a>

			</li>';
		}
		if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Counter") !== false || strpos($perfil, "Auxiliar") !== false){
			echo '
			<li>

				<a href="asistenciaqr">

					<i class="fa fa-pencil"></i>
					<span>'.$lang["menu_asistencia"].'</span>

				</a>

			</li>

			';

		}


		if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Maestro") !== false || strpos($perfil, "Estudiante") !== false){

			echo '<li>

				<a href="malla">
								
					<i class="fa fa-circle-o"></i>
						<span>'.$lang["menu_malla"].'</span>

				</a>

			</li>';
		
		echo '<li>

				<a href="calendario">
								
					<i class="fa fa-circle-o"></i>
						<span>'.$lang["menu_cal"].'</span>

				</a>

			</li>';

			



			;}


			if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Estudiante") !== false || strpos($perfil, "Tesorero") !== false){

			echo '

			

			<li>

				<a href="ventas">

					<i class="fa fa-circle-o"></i>
					<span>'.$lang["menu_record"].'</span>

				</a>

			</li>

			<li>

				<a href="pagos">

					<i class="fa fa-circle-o"></i>
					<span>'.$lang["menu_pago"].'</span>

				</a>

			</li>'

			; }
			
			if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Maestro") !== false){

					echo '<li>

						<a href="capacita">
							
							<i class="fa fa-circle-o"></i>
							<span>'.$lang["menu_capacitacion"].'</span>

						</a>

					</li>';

					echo '<li>

						<a href="recursos">
							
							<i class="fa fa-circle-o"></i>
							<span>'.$lang["menu_recurso"].'</span>

						</a>

					</li>';

					}

			if(strpos($perfil, "Administrador") !== false || strpos($perfil, "Discipulador") !== false){

			echo '

			

			<li>

				<a href="discipulado">

					<i class="fa fa-pencil"></i>
					<span>'.$lang["menu_disc"].'</span>

				</a>

			</li>

			';

		}

			if(strpos($perfil, "Administrador") !== false){
				echo '<li>

						<a href="imagen">
							
							<i class="fa fa-circle-o"></i>
							<span>'.$lang["menu_cargar"].'</span>

						</a>

					</li>
					<li>

						<a href="reportest">
							
							<i class="fa fa-circle-o"></i>
							<span>'.$lang["menu_rep"].'</span>

						</a>

					</li>';
			}

		?>

		</ul>

	 </section>

</aside>