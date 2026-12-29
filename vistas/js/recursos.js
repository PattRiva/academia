
/*=============================================
EDITAR USUARIO
=============================================*/
$(".tablas").on("click", ".btnEditarUsuario", function(){

	var idUsuario = $(this).attr("idUsuario");
	var datos = new FormData();
	datos.append("idUsuario", idUsuario);

	$.ajax({

		url:"ajax/usuarios.ajax.php",
		method: "POST",
		data: datos,
		cache: false,
		contentType: false,
		processData: false,
		dataType: "json",
		success: function(respuesta){
			$("#editarId").val(respuesta["id"]);
			$("#editarNombre").val(respuesta["nombre"]);
			$("#editarApellido").val(respuesta["apellido"]);
			$("#editarUsuario").val(respuesta["usuario"]);
			$("#editarPerfil").val(respuesta["perfil"]);
			$("#editarMateria").val(respuesta["materia"]);
			$("#editarHorario").val(respuesta["horario"]);
			$("#editarCiclo").val(respuesta["ciclo"]);
			$("#editarValor").val(respuesta["valor"]);
			$("#fotoActual").val(respuesta["foto"]);

			$("#passwordActual").val(respuesta["password"]);

			if(respuesta["foto"] != ""){

				$(".previsualizarEditar").attr("src", respuesta["foto"]);

			}else{

				$(".previsualizarEditar").attr("src", "vistas/img/usuarios/default/anonymous.png");

			}

		}

	});

})

/*=============================================
VER PDF
=============================================*/
$(".tablas").on("click", ".btnVerPdf", function(){

	var idFile = 'vistas/img/archivos/'+$(this).attr("idFile");
	document.getElementById("verPdf").src = idFile;
	


})

/*=============================================
ELIMINAR USUARIO
=============================================*/
$(".tablas").on("click", ".btnEliminarRecurso", function(){

  var idRecurso = $(this).attr("idRecurso");
  var fotoRecurso = $(this).attr("fotoRecurso");
  var recurso = $(this).attr("recurso");

  swal({
    title: '¿Está seguro de borrar el Recurso?',
    text: "¡Si no lo está puede cancelar la accíón!",
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      cancelButtonText: 'Cancelar',
      confirmButtonText: 'Si, borrar recurso!'
  }).then(function(result){

    if(result.value){

      window.location = "index.php?ruta=recursos"+"&idRecurso="+idRecurso;

    }

  })

})







