/*=============================================
EDITAR HORARIOS
=============================================*/
$(".tablas").on("click", ".btnEditarProfesor", function(){

	var idProfesor = $(this).attr("idProfesor");

	var datos = new FormData();
	datos.append("idProfesor", idProfesor);

	$.ajax({
		url: "ajax/profesores.ajax.php",
		method: "POST",
      	data: datos,
      	cache: false,
     	contentType: false,
     	processData: false,
     	dataType:"json",
     	success: function(respuesta){

     		$("#editarCodigo").val(respuesta["codigo"]);
     		$("#editarNombre").val(respuesta["nombre"]);
     		$("#editarPerfil").html(respuesta["perfil"]);
     		$("#editarId").val(respuesta["id"]);

     	}

	})


})

/*=============================================
ELIMINAR HORARIOS
=============================================*/
$(".tablas").on("click", ".btnEliminarProfesor", function(){

	 var idProfesor = $(this).attr("idProfesor");

	 swal({
	 	title: '¿Está seguro de borrar al Maestro?',
	 	text: "¡Si no lo está puede cancelar la acción!",
	 	type: 'warning',
	 	showCancelButton: true,
	 	confirmButtonColor: '#3085d6',
	 	cancelButtonColor: '#d33',
	 	cancelButtonText: 'Cancelar',
	 	confirmButtonText: 'Si, borrar Maestro!'
	 }).then(function(result){

	 	if(result.value){

	 		window.location = "index.php?ruta=maestros&idProfesor="+idProfesor;

	 	}

	 })

})