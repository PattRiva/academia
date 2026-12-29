/*=============================================
EDITAR PARALELOS
=============================================*/
$(".tablas").on("click", ".btnEditarParalelo", function(){

	var idParalelo = $(this).attr("idParalelo");

	var datos = new FormData();
	datos.append("idParalelo", idParalelo);

	$.ajax({
		url: "ajax/paralelos.ajax.php",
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
ELIMINAR PARALELOS
=============================================*/
$(".tablas").on("click", ".btnEliminarParalelo", function(){

	 var idParalelo = $(this).attr("idParalelo");

	 swal({
	 	title: '¿Está seguro de borrar el Paralelo?',
	 	text: "¡Si no lo está puede cancelar la acción!",
	 	type: 'warning',
	 	showCancelButton: true,
	 	confirmButtonColor: '#3085d6',
	 	cancelButtonColor: '#d33',
	 	cancelButtonText: 'Cancelar',
	 	confirmButtonText: 'Si, borrar Paralelo!'
	 }).then(function(result){

	 	if(result.value){

	 		window.location = "index.php?ruta=paralelos&idParalelo="+idParalelo;

	 	}

	 })

})
