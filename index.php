<?php

require_once "classes/PHPExcel.php";

require_once "controladores/plantilla.controlador.php";
require_once "controladores/usuarios.controlador.php";
require_once "controladores/ciclos.controlador.php";
require_once "controladores/cursos.controlador.php";
require_once "controladores/horarios.controlador.php";
require_once "controladores/paralelos.controlador.php";
require_once "controladores/materias.controlador.php";
require_once "controladores/profesores.controlador.php";
require_once "controladores/ventas.controlador.php";
require_once "controladores/personas.controlador.php";
require_once "controladores/discipulado.controlador.php";
require_once "controladores/dones.controlador.php";
require_once "controladores/ministerios.controlador.php";
require_once "controladores/imagenes.controlador.php";
require_once "controladores/recursos.controlador.php";
require_once "controladores/asistencia.controlador.php";
require_once "controladores/grupodisc.controlador.php";



require_once "modelos/usuarios.modelo.php";
require_once "modelos/ciclos.modelo.php";
require_once "modelos/cursos.modelo.php";
require_once "modelos/horarios.modelo.php";
require_once "modelos/paralelos.modelo.php";
require_once "modelos/materias.modelo.php";
require_once "modelos/profesores.modelo.php";
require_once "modelos/ventas.modelo.php";
require_once "modelos/personas.modelo.php";
require_once "modelos/discipulado.modelo.php";
require_once "modelos/dones.modelo.php";
require_once "modelos/ministerios.modelo.php";
require_once "modelos/recursos.modelo.php";
require_once "modelos/asistencia.modelo.php";
require_once "modelos/grupodisc.modelo.php";
require_once "extensiones/vendor/autoload.php";



$plantilla = new ControladorPlantilla();
$plantilla -> ctrPlantilla();