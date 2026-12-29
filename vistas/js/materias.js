/*=============================================
CARGAR LA TABLA DINÁMICA DE MATERIAS
=============================================*/

$.ajax({

	url: "ajax/datatable-materias.ajax.php",
	success:function(respuesta){
		
		/* console.log("respuesta", respuesta); */

	}

})

var perfilOculto = $("#perfilOculto").val();

$('.tablaMateria').DataTable( {
    "ajax": "ajax/datatable-materias.ajax.php?perfilOculto="+perfilOculto,
    "deferRender": true,
	"retrieve": true,
	"processing": true,
	 "language": {

			"sProcessing":     "Procesando...",
			"sLengthMenu":     "Mostrar _MENU_ registros",
			"sZeroRecords":    "No se encontraron resultados",
			"sEmptyTable":     "Ningún dato disponible en esta tabla",
			"sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_",
			"sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0",
			"sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
			"sInfoPostFix":    "",
			"sSearch":         "Buscar:",
			"sUrl":            "",
			"sInfoThousands":  ",",
			"sLoadingRecords": "Cargando...",
			"oPaginate": {
			"sFirst":    "Primero",
			"sLast":     "Último",
			"sNext":     "Siguiente",
			"sPrevious": "Anterior"
			},
			"oAria": {
				"sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
				"sSortDescending": ": Activar para ordenar la columna de manera descendente"
			}

	}

} );



/*=============================================
EDITAR MATERIA
=============================================*/

$(".tablaMateria tbody").on("click", "button.btnEditarMateria", function(){

	var idMateria = $(this).attr("idMateria");
	
	var datos = new FormData();
    datos.append("idMateria", idMateria);

     $.ajax({

      url:"ajax/materias.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType:"json",
      success:function(respuesta){

		   $("#editarOrden").val(respuesta["Orden"]);

           $("#editarCodigo").val(respuesta["abrevia"]);

           $("#editarDescripcion").val(respuesta["nombre"]);

           $("#editarPrecioCompra").val(respuesta["valor"]);

           $("#editarid").val(respuesta["id"]);

      }

  })

})

/*=============================================
ELIMINAR MATERIA
=============================================*/

$(".tablaMateria tbody").on("click", "button.btnEliminarMateria", function(){

	var idMateria = $(this).attr("idMateria");
	
	swal({

		title: '¿Está seguro de borrar el Materia?',
		text: "¡Si no lo está puede cancelar la accíón!",
		type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Si, borrar Materia!'
        }).then(function(result) {
        if (result.value) {
        	window.location = "index.php?ruta=materias&idMateria="+idMateria;
        }


	})

})
	
