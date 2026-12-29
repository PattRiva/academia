/*=============================================
EDITAR HORARIOS
=============================================*/
$(".tablas").on("click", ".btnEditarHorario", function(){

	var idHorario = $(this).attr("idHorario");

	var datos = new FormData();
	datos.append("idHorario", idHorario);

	$.ajax({
		url: "ajax/horarios.ajax.php",
		method: "POST",
      	data: datos,
      	cache: false,
     	contentType: false,
     	processData: false,
     	dataType:"json",
     	success: function(respuesta){

     		$("#editarCodigo").val(respuesta["codigo"]);
     		$("#editarNombre").val(respuesta["nombre"]);
     		$("#editarId").val(respuesta["id"]);

     	}

	})


})

/*=============================================
ELIMINAR HORARIOS
=============================================*/
$(".tablas").on("click", ".btnEliminarHorario", function(){

	 var idHorario = $(this).attr("idHorario");

	 swal({
	 	title: '¿Está seguro de borrar el Horario?',
	 	text: "¡Si no lo está puede cancelar la acción!",
	 	type: 'warning',
	 	showCancelButton: true,
	 	confirmButtonColor: '#3085d6',
	 	cancelButtonColor: '#d33',
	 	cancelButtonText: 'Cancelar',
	 	confirmButtonText: 'Si, borrar Horario!'
	 }).then(function(result){

	 	if(result.value){

	 		window.location = "index.php?ruta=horarios&idHorario="+idHorario;

	 	}

	 })

})

/*=============================================
REPORTE EXCEL DE HORARIOS
=============================================*/
$(".tablas").on("click", ".btnreporthorario", function(){

  var idHorario = $(this).attr("idHorario");
  window.location = "index.php?ruta=reporthorario&idHorario="+idHorario;

})
