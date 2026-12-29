

/*=============================================
SUBIENDO LA FOTO DEL CICLO
=============================================*/
$(".nuevaFoto").change(function(){

	var imagen = this.files[0];
	
	/*=============================================
  	VALIDAMOS EL FORMATO DE LA IMAGEN SEA JPG O PNG
  	=============================================*/

  	if(imagen["type"] != "image/jpeg" && imagen["type"] != "image/png"){

  		$(".nuevaFoto").val("");

  		 swal({
		      title: "Error al subir la imagen",
		      text: "¡La imagen debe estar en formato JPG o PNG!",
		      type: "error",
		      confirmButtonText: "¡Cerrar!"
		    });

  	}else if(imagen["size"] > 2000000){

  		$(".nuevaFoto").val("");

  		 swal({
		      title: "Error al subir la imagen",
		      text: "¡La imagen no debe pesar más de 2MB!",
		      type: "error",
		      confirmButtonText: "¡Cerrar!"
		    });

  	}else{

  		var datosImagen = new FileReader;
  		datosImagen.readAsDataURL(imagen);

  		$(datosImagen).on("load", function(event){

  			var rutaImagen = event.target.result;

  			$(".previsualizar").attr("src", rutaImagen);

  		})

  	}
})

/*=============================================
EDITAR CICLO
=============================================*/
$(".tablas").on("click", ".btnEditarCiclo", function(){

	var idCiclo = $(this).attr("idCiclo");
	var datos = new FormData();
	datos.append("idCiclo", idCiclo);

	$.ajax({

		url:"ajax/ciclos.ajax.php",
		method: "POST",
		data: datos,
		cache: false,
		contentType: false,
		processData: false,
		dataType: "json",
		success: function(respuesta){
			
			$("#editarCiclo").val(respuesta["ciclo"]);
			$("#editarFechmi").val(respuesta["fechami"]);
			$("#editarFechmf").val(respuesta["fechamf"]);
			$("#editarFechdi").val(respuesta["fechadi"]);
			$("#editarFechdf").val(respuesta["fechadf"]);

			$("#editarFechfd1").val(respuesta["feriadod1"]);
			$("#editarFechfd2").val(respuesta["feriadod2"]);
			$("#editarFechfd3").val(respuesta["feriadod3"]);

			$("#editarFechfm1").val(respuesta["feriadom1"]);
			$("#editarFechfm2").val(respuesta["feriadom2"]);
			$("#editarFechfm3").val(respuesta["feriadom3"]);
			

			$("#editarId").val(respuesta["id"]);

		}

	});

})

/*=============================================
ACTIVAR CICLO
=============================================*/
$(".tablas").on("click", ".btnActivar", function(){

	var idCiclo = $(this).attr("idCiclo");
	var estadoCiclo = $(this).attr("estadoCiclo");

	var datos = new FormData();
 	datos.append("activarId", idCiclo);
  	datos.append("activarCiclo", estadoCiclo);
  	$.ajax({

	  url:"ajax/ciclos.ajax.php",
	  method: "POST",
	  data: datos,
	  cache: false,
      contentType: false,
      processData: false,
      success: function(respuesta){

      		if(window.matchMedia("(max-width:767px)").matches){

	      		 swal({
			      title: "El ciclo ha sido actualizado",
			      type: "success",
			      confirmButtonText: "¡Cerrar!"
			    }).then(function(result) {
			        if (result.value) {

			        	window.location = "ciclos";

			        }


				});

	      	}

      }

  	})

  	if(estadoCiclo == 0){

  		$(this).removeClass('btn-success');
  		$(this).addClass('btn-danger');
  		$(this).html('Desactivado');
  		$(this).attr('estadoCiclo',1);

  	}else{

  		$(this).addClass('btn-success');
  		$(this).removeClass('btn-danger');
  		$(this).html('Activado');
  		$(this).attr('estadoCiclo',0);

  	}

})

/*=============================================
ACTIVAR Inscripcion
=============================================*/
$(".tablas").on("click", ".btnInscribe", function(){

	var idInsc = $(this).attr("idInsc");
	var estadoInsc = $(this).attr("estadoInsc");

	var datos = new FormData();
 	datos.append("activarId1", idInsc);
  	datos.append("activarInsc", estadoInsc);
  	$.ajax({

	  url:"ajax/ciclos.ajax.php",
	  method: "POST",
	  data: datos,
	  cache: false,
      contentType: false,
      processData: false,
      success: function(respuesta){

      		if(window.matchMedia("(max-width:767px)").matches){

	      		 swal({
			      title: "El ciclo ha sido actualizado",
			      type: "success",
			      confirmButtonText: "¡Cerrar!"
			    }).then(function(result) {
			        if (result.value) {

			        	window.location = "ciclos";

			        }


				});

	      	}

      }

  	})

  	if(estadoInsc == 0){

  		$(this).removeClass('btn-success');
  		$(this).addClass('btn-danger');
  		$(this).html('Desactivado');
  		$(this).attr('estadoInsc',1);

  	}else{

  		$(this).addClass('btn-success');
  		$(this).removeClass('btn-danger');
  		$(this).html('Activado');
  		$(this).attr('estadoInsc',0);

  	}

})

/*=============================================
REVISAR SI EL CICLO YA ESTÁ REGISTRADO
=============================================*/

$("#nuevoCiclo").change(function(){

	$(".alert").remove();

	var ciclo = $(this).val();

	var datos = new FormData();
	datos.append("validarCiclo", ciclo);

	 $.ajax({
	    url:"ajax/ciclos.ajax.php",
	    method:"POST",
	    data: datos,
	    cache: false,
	    contentType: false,
	    processData: false,
	    dataType: "json",
	    success:function(respuesta){
	    	
	    	if(respuesta){

	    		$("#nuevoCiclo").parent().after('<div class="alert alert-warning">Este ciclo ya existe en la base de datos</div>');

	    		$("#nuevoCiclo").val("");

	    	}

	    }

	})
})

/*=============================================
ELIMINAR CICLO
=============================================*/
$(".tablas").on("click", ".btnEliminarCiclo", function(){

  var idCiclo = $(this).attr("idCiclo");

  swal({
    title: '¿Está seguro de borrar el ciclo?',
    text: "¡Si no lo está puede cancelar la accíón!",
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      cancelButtonText: 'Cancelar',
      confirmButtonText: 'Si, borrar ciclo!'
  }).then(function(result){

    if(result.value){

      window.location = "index.php?ruta=ciclos"+" idCiclo="+idCiclo;

    }

  })

})

/*=============================================
SELECCIONAR CICLO INICIO
=============================================*/

function ciclo(id_ciclo){
	window.location = "index.php?ruta=consulta&idCiclo="+id_ciclo;
}

function dia(id_dia){
	window.location = "index.php?ruta=consulta&idDia="+id_dia;
}

/*=============================================
SELECCIONAR CICLO CURSO
=============================================*/

function cicloCurso(id_ciclo){
	window.location = "index.php?ruta=cursos&idCiclo="+id_ciclo;
}

/*=============================================
SELECCIONAR CICLO VENTAS
=============================================*/

function cicloVenta(id_ciclo){
	window.location = "index.php?ruta=ventas&idCiclo="+id_ciclo;
}

/*=============================================
SELECCIONAR CICLO ENTREGA
=============================================*/

function cicloEntrega(id_ciclo){
	window.location = "index.php?ruta=entrega&idCiclo="+id_ciclo;
}

/*=============================================
SELECCIONAR LENGUAJE
=============================================*/

function escogeLang(leng,iduser){
  $.ajax({
     // aqui va la ubicación de la página PHP
      url: 'ajax/leng.ajax.php',
      type: 'POST',
      dataType: 'html',
      data: { condicion: leng, user: iduser},
          success:function(resultado){
          // imprime "resultado Funcion"
          //alert(resultado);
            }
          })
      }




