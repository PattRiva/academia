/*=============================================
CARGAR LA TABLA DINÁMICA DE VENTA
=============================================*/

$.ajax({

	url: "ajax/datatable-venta.ajax.php",
	success:function(respuesta){
		
		/* console.log("respuesta", respuesta); */

	}

})


var perfilOculto = $("#perfilOculto").val();
var usuarioOculto = $("#usuarioOculto").val();
var fechaInicial = $("#fechaInicial").val();
var fechaFinal = $("#fechaFinal").val();
var cicloOculto = $("#cicloOculto").val();

$('.tablaVenta').DataTable( {
    "ajax": "ajax/datatable-venta.ajax.php?perfilOculto="+perfilOculto+"&fechaInicial="+fechaInicial+"&fechaFinal="+fechaFinal+"&usuarioOculto="+usuarioOculto+"&cicloOculto="+cicloOculto,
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
CARGAR LA TABLA DINÁMICA DE VENTAS
=============================================*/

/* $.ajax({

 	url: "ajax/datatable-ventas.ajax.php",
 	success:function(respuesta){
		
		console.log("respuesta", respuesta);

	}

 })*/


var perfil = $("#idVendedor").val();
var materia = $("#idMateria").val();
var horario = $("#idHorario").val();

$('.tablaVentas').DataTable( {
    "ajax": "ajax/datatable-ventas.ajax.php?perfil="+perfil+"&materia="+materia+"&horario="+horario,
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
CARGAR LA TABLA PARA ENTREGA MATERIAL
=============================================*/

var perfilOculto = $("#perfilOculto").val();
var usuarioOculto = $("#usuarioOculto").val();
var fechaInicial = $("#fechaInicial").val();
var fechaFinal = $("#fechaFinal").val();
var cicloOculto = $("#cicloOculto").val();

$('.tablaEntrega').DataTable( {
    "ajax": "ajax/datatable-entrega.ajax.php?perfilOculto="+perfilOculto+"&fechaInicial="+fechaInicial+"&fechaFinal="+fechaFinal+"&usuarioOculto="+usuarioOculto+"&cicloOculto="+cicloOculto,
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
AGREGANDO PRODUCTOS A LA VENTA DESDE LA TABLA
=============================================*/
var numProducto1 = 0;

$(".tablaVentas tbody").on("click", "button.agregarProducto", function(){
	numProducto1 ++;

	var idProducto = $(this).attr("idProducto");

	$(this).removeClass("btn-primary agregarProducto");

	$(this).addClass("btn-default");

	var datos = new FormData();
    datos.append("idProducto", idProducto);

     $.ajax({

     	url:"ajax/productos.ajax.php",
      	method: "POST",
      	data: datos,
      	cache: false,
      	contentType: false,
      	processData: false,
      	dataType:"json",
      	success:function(respuesta){

      	    var descripcion = respuesta["materia"]+" "+respuesta["horario"]+" "+respuesta["paralelo"];
          	var stock = respuesta["horario"];
          	var precio = respuesta["valor"];

          	/*=============================================
          	EVITAR AGREGAR PRODUTO CUANDO EL STOCK ESTÁ EN CERO
          	=============================================*/

          	if(numProducto1 > 1){

      			swal({
			      title: "Solo puede escoger una opción",
			      type: "error",
			      confirmButtonText: "¡Cerrar!"
			    });

			    $("button[idProducto='"+idProducto+"']").addClass("btn-primary agregarProducto");

			    return;

          	}

          	$(".nuevoProducto").append(

          	'<div class="row" style="padding:5px 15px">'+

			  '<!-- Descripción del producto -->'+
	          
	          '<div class="col-xs-6" style="padding-right:0px">'+
	          
	            '<div class="input-group">'+
	              
	              '<span class="input-group-addon"><button type="button" class="btn btn-danger btn-xs quitarProducto" idProducto="'+idProducto+'"><i class="fa fa-times"></i></button></span>'+

	              '<input type="text" class="form-control nuevaDescripcionProducto" idProducto="'+idProducto+'" name="agregarProducto" value="'+descripcion+'" readonly required>'+

	            '</div>'+

	          '</div>'+

	          '<!-- Cantidad del producto -->'+

	          '<div class="col-xs-3">'+
	            
	             '<input type="hidden" class="form-control nuevaCantidadProducto" name="nuevaCantidadProducto" min="1" value="1" stock="'+stock+'" nuevoStock="'+Number(stock-1)+'" required>'+

	          '</div>' +

	          '<!-- Precio del producto -->'+

	          '<div class="col-xs-3 ingresoPrecio" style="padding-left:0px">'+

	            '<div class="input-group">'+

	              '<span class="input-group-addon"><i class="ion ion-social-usd"></i></span>'+
	                 
	              '<input type="text" class="form-control nuevoPrecioProducto" precioReal="'+precio+'" name="nuevoPrecioProducto" value="'+precio+'" readonly required>'+
	 
	            '</div>'+
	             
	          '</div>'+

	        '</div>') 

	        // SUMAR TOTAL DE PRECIOS

	        sumarTotalPrecios()

	        // AGREGAR IMPUESTO

	        agregarImpuesto()

	        // AGRUPAR PRODUCTOS EN FORMATO JSON

	        listarProductos()

	        // PONER FORMATO AL PRECIO DE LOS PRODUCTOS

	        $(".nuevoPrecioProducto").number(true, 2);


			localStorage.removeItem("quitarProducto");

      	}

     })

});

/*=============================================
CUANDO CARGUE LA TABLA CADA VEZ QUE NAVEGUE EN ELLA
=============================================*/

$(".tablaVentas").on("draw.dt", function(){

	if(localStorage.getItem("quitarProducto") != null){

		var listaIdProductos = JSON.parse(localStorage.getItem("quitarProducto"));

		for(var i = 0; i < listaIdProductos.length; i++){

			$("button.recuperarBoton[idProducto='"+listaIdProductos[i]["idProducto"]+"']").removeClass('btn-default');
			$("button.recuperarBoton[idProducto='"+listaIdProductos[i]["idProducto"]+"']").addClass('btn-primary agregarProducto');

		}


	}


})


/*=============================================
QUITAR PRODUCTOS DE LA VENTA Y RECUPERAR BOTÓN
=============================================*/

var idQuitarProducto = [];

localStorage.removeItem("quitarProducto");

$(".formularioVenta").on("click", "button.quitarProducto", function(){
	
	$(this).parent().parent().parent().parent().remove();

	var idProducto = $(this).attr("idProducto");

	/*=============================================
	ALMACENAR EN EL LOCALSTORAGE EL ID DEL PRODUCTO A QUITAR
	=============================================*/

	if(localStorage.getItem("quitarProducto") == null){

		idQuitarProducto = [];
	
	}else{

		idQuitarProducto.concat(localStorage.getItem("quitarProducto"))

	}

	idQuitarProducto.push({"idProducto":idProducto});

	localStorage.setItem("quitarProducto", JSON.stringify(idQuitarProducto));

	$("button.recuperarBoton[idProducto='"+idProducto+"']").removeClass('btn-default');

	$("button.recuperarBoton[idProducto='"+idProducto+"']").addClass('btn-primary agregarProducto');

	if($(".nuevoProducto").children().length == 0){

		$("#nuevoImpuestoVenta").val(0);
		$("#nuevoTotalVenta").val(0);
		$("#totalVenta").val(0);
		$("#nuevoTotalVenta").attr("total",0);

	}else{

		// SUMAR TOTAL DE PRECIOS

    	sumarTotalPrecios()

    	// AGREGAR IMPUESTO
	        
        agregarImpuesto()

        // AGRUPAR PRODUCTOS EN FORMATO JSON

        listarProductos()

	}

})

/*=============================================
AGREGANDO PRODUCTOS DESDE EL BOTÓN PARA DISPOSITIVOS
=============================================*/

var numProducto = 0;

$(".btnAgregarProducto").click(function(){
  if ( numProducto < 1){

	numProducto ++;

	if ($("#idVendedor").val() == "admin"){
		var nomMateria = "todo";
	}else{
		var nomMateria = $("#idMateria").val();
	}
	
	var datos = new FormData();
	datos.append("traerProductos", "ok");
	datos.append("filtroProducto", nomMateria);

	$.ajax({

		url:"ajax/productos.ajax.php",
      	method: "POST",
      	data: datos,
      	cache: false,
      	contentType: false,
      	processData: false,
      	dataType:"json",
      	success:function(respuesta){
      	    
      	    	$(".nuevoProducto").append(

          	'<div class="row" style="padding:5px 15px">'+

			  '<!-- Descripción del producto -->'+
	          
	          '<div class="col-xs-6" style="padding-right:0px">'+
	          
	            '<div class="input-group">'+
	              
	              '<span class="input-group-addon"><button type="button" class="btn btn-danger btn-xs quitarProducto" idProducto><i class="fa fa-times"></i></button></span>'+

	              '<select class="form-control nuevaDescripcionProducto" id="producto'+numProducto+'" idProducto name="nuevaDescripcionProducto" required>'+

	              '<option>Seleccione el Curso</option>'+

	              '</select>'+  

	            '</div>'+

	          '</div>'+

	          '<!-- Cantidad del producto -->'+

	          '<div class="col-xs-3 ingresoCantidad">'+
	            
	             '<input type="hidden" class="form-control nuevaCantidadProducto" name="nuevaCantidadProducto" min="1" value="1" stock nuevoStock required>'+

	          '</div>' +

	          '<!-- Precio del producto -->'+

	          '<div class="col-xs-3 ingresoPrecio" style="padding-left:0px">'+

	            '<div class="input-group">'+

	              '<span class="input-group-addon"><i class="ion ion-social-usd"></i></span>'+
	              
	              '<input type="text" class="form-control nuevoPrecioProducto" precioReal="" name="nuevoPrecioProducto" readonly required>'+
	 
	            '</div>'+
	             
	          '</div>'+

	        '</div>');


	        // AGREGAR LOS PRODUCTOS AL SELECT 

	         respuesta.forEach(funcionForEach);

	         function funcionForEach(item, index){

	         	if(item.stock != 0){

		         	$("#producto"+numProducto).append(

						'<option idProducto="'+item.id+'" value="'+item.materia+" "+item.horario+" "+item.paralelo+'">'+item.materia+" - "+item.horario+" "+item.paralelo+'</option>'
		         	)

		         
		         }	         

	         }

        	 // SUMAR TOTAL DE PRECIOS

    		sumarTotalPrecios()

    		// AGREGAR IMPUESTO
	        
	        agregarImpuesto()

	        // PONER FORMATO AL PRECIO DE LOS PRODUCTOS

	        $(".nuevoPrecioProducto").number(true, 2);



      	}

	})
 }
})

/*=============================================
SELECCIONAR PRODUCTO
=============================================*/

$(".formularioVenta").on("change", "select.nuevaDescripcionProducto", function(){

	var nombreProducto = $(this).val();
	var varpos=nombreProducto.indexOf("Domingo");
	  if (varpos==-1){
	    var varpos=nombreProducto.indexOf("Miercoles");
	  }
	  var varmateria=nombreProducto.substring(0, varpos);
	  var varhorario=nombreProducto.substring(varpos);


	var nombreProducto = varmateria;

	var nuevaDescripcionProducto = $(this).parent().parent().parent().children().children().children(".nuevaDescripcionProducto");

	var nuevoPrecioProducto = $(this).parent().parent().parent().children(".ingresoPrecio").children().children(".nuevoPrecioProducto");

	var nuevaCantidadProducto = $(this).parent().parent().parent().children(".ingresoCantidad").children(".nuevaCantidadProducto");

	var datos = new FormData();
    datos.append("nombreProducto", nombreProducto);


	  $.ajax({

     	url:"ajax/productos.ajax.php",
      	method: "POST",
      	data: datos,
      	cache: false,
      	contentType: false,
      	processData: false,
      	dataType:"json",
      	success:function(respuesta){
      	    
      	     $(nuevaDescripcionProducto).attr("idProducto", respuesta["id"]);
      	    $(nuevaCantidadProducto).attr("stock", respuesta["stock"]);
      	    $(nuevaCantidadProducto).attr("nuevoStock", Number(respuesta["stock"])-1);
      	    $(nuevoPrecioProducto).val(respuesta["valor"]);
      	    $(nuevoPrecioProducto).attr("precioReal", respuesta["valor"]);

  	      // AGRUPAR PRODUCTOS EN FORMATO JSON

	        listarProductos()
	        sumarTotalPrecios()


      	}

      })
})

/*=============================================
MODIFICAR LA CANTIDAD
=============================================*/

$(".formularioVenta").on("change", "input.nuevaCantidadProducto", function(){

	var precio = $(this).parent().parent().children(".ingresoPrecio").children().children(".nuevoPrecioProducto");

	var precioFinal = $(this).val() * precio.attr("precioReal");
	
	precio.val(precioFinal);

	var nuevoStock = Number($(this).attr("stock")) - $(this).val();

	$(this).attr("nuevoStock", nuevoStock);

	if(Number($(this).val()) = Number($(this).attr("stock"))){

		/*=============================================
		SI LA CANTIDAD ES SUPERIOR AL STOCK REGRESAR VALORES INICIALES
		=============================================*/

		$(this).val(0);

		$(this).attr("nuevoStock", $(this).attr("stock"));

		var precioFinal = $(this).val() * precio.attr("precioReal");

		precio.val(precioFinal);

		sumarTotalPrecios();

		swal({
	      title: "La cantidad supera el Stock",
	      text: "¡Sólo hay "+$(this).attr("stock")+" unidades!",
	      type: "error",
	      confirmButtonText: "¡Cerrar!"
	    });

	    return;

	}

	// SUMAR TOTAL DE PRECIOS

	sumarTotalPrecios()

	// AGREGAR IMPUESTO
	        
    agregarImpuesto()

    // AGRUPAR PRODUCTOS EN FORMATO JSON

    listarProductos()

})

/*=============================================
SUMAR TODOS LOS PRECIOS
=============================================*/

function sumarTotalPrecios(){

	var precioItem = $(".nuevoPrecioProducto");
	var precioImp = $("#nuevoImpuestoVenta").val();

	var arraySumaPrecio = [];  

	for(var i = 0; i < precioItem.length; i++){

		 arraySumaPrecio.push(Number($(precioItem[i]).val()));
		
		 
	}

	function sumaArrayPrecios(total, numero){

		return total + numero;

	}

	var sumaTotalPrecio = arraySumaPrecio.reduce(sumaArrayPrecios);

	$("#nuevoTotalVenta").val(sumaTotalPrecio-precioImp);
	$("#totalVenta").val(sumaTotalPrecio-precioImp);
	$("#nuevoTotalVenta").attr("total",sumaTotalPrecio-precioImp);


}

/*=============================================
FUNCIÓN AGREGAR IMPUESTO
=============================================*/

function agregarImpuesto(){

	var impuesto = $("#nuevoImpuestoVenta").val();
	var precioTotal = $("#nuevoTotalVenta").attr("total");

	var precioImpuesto = Number(impuesto);

	if ( precioImpuesto == 0 ){
		var totalConImpuesto = Number(precioTotal);
	}else{
		/* var totalConImpuesto = Number(precioImpuesto); */
		var totalConImpuesto = Number(precioTotal);
	}
	
	$("#nuevoTotalVenta").val(totalConImpuesto);

	$("#totalVenta").val(totalConImpuesto);

	$("#nuevoPrecioImpuesto").val(precioImpuesto);

	$("#nuevoPrecioNeto").val(precioTotal);

}

/*=============================================
CUANDO CAMBIA SELECCION DE CLIENTE
=============================================*/

$("#seleccionarCliente").change(function(){

	   var selecClien = $(this).val();
	   var ciclo = $("#nuevoCiclo").val();
       var datos = new FormData();
       datos.append("selecClien", selecClien);
       datos.append("ciclo", ciclo);

       $.ajax({

              url:"ajax/usuarios.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "json",
              success: function(respuesta){

              	/* $("#nuevoImpuestoVenta").val(respuesta["valor"]); */

              }

       });

});

/*=============================================
CUANDO CAMBIA EL IMPUESTO
=============================================*/

$("#nuevoImpuestoVenta").change(function(){

	agregarImpuesto();

});

/*=============================================
FORMATO AL PRECIO FINAL
=============================================*/

$("#nuevoTotalVenta").number(true, 2);

/*=============================================
SELECCIONAR MÉTODO DE PAGO
=============================================*/

$("#nuevoMetodoPago").change(function(){

	var metodo = $(this).val();

	if(metodo == "Efectivo"){

		$(this).parent().parent().removeClass("col-xs-6");

		$(this).parent().parent().addClass("col-xs-4");

		$(this).parent().parent().parent().children(".cajasMetodoPago").html(

			 '<div class="col-xs-4">'+ 

			 	'<div class="input-group">'+ 

			 		'<span class="input-group-addon"><i class="ion ion-social-usd"></i></span>'+ 

			 		'<input type="text" class="form-control" id="nuevoValorEfectivo" placeholder="000000" required>'+

			 	'</div>'+

			 '</div>'+

			 '<div class="col-xs-4" id="capturarCambioEfectivo" style="padding-left:0px">'+

			 	'<div class="input-group">'+

			 		'<span class="input-group-addon"><i class="ion ion-social-usd"></i></span>'+

			 		'<input type="text" class="form-control" id="nuevoCambioEfectivo" placeholder="000000" readonly required>'+

			 	'</div>'+

			 '</div>'

		 )

		// Agregar formato al precio

		$('#nuevoValorEfectivo').number( true, 2);
      	$('#nuevoCambioEfectivo').number( true, 2);


      	// Listar método en la entrada
      	listarMetodos()

	}else{
		if(metodo == "DU"){
			$(this).parent().parent().removeClass('col-xs-6');

			$(this).parent().parent().addClass('col-xs-4');

			 $(this).parent().parent().parent().children('.cajasMetodoPago').html(

			 	'<div class="col-xs-4" style="padding-left:0px">'+
	                        
	                '<div class="input-group">'+
	                     
	                  '<input type="number" min="0" class="form-control" id="nuevoCodigoTransaccion" placeholder="Código transacción"  required>'+
	                       
	                  '<span class="input-group-addon"><i class="fa fa-lock"></i></span>'+
	                  
	                '</div>'+

	              '</div>' +
	              '<div class="col-xs-4" style="padding-left:0px">'+
	                        
	                '<div class="input-group">'+
	                     
	                  '<input type="text" class="form-control" id="nuevoCodigoDetalle" placeholder="Nombre Propietario"  required>'+
	                       
	                  '<span class="input-group-addon"><i class="fa fa-fa-file-text"></i></span>'+
	                  
	                '</div>'+

	              '</div>'

	              )
		}else{
			if(metodo == "TO"){
			$(this).parent().parent().removeClass('col-xs-6');

			$(this).parent().parent().addClass('col-xs-4');

			 $(this).parent().parent().parent().children('.cajasMetodoPago').html(

			 	'<div class="col-xs-4" style="padding-left:0px">'+
	                        
	                '<div class="input-group">'+

	                  '<span class="input-group-addon"><i class="fa fa-bank"></i></span>'+     
	                  '<select class="form-control" id="nuevoCodigoDetalle" name="nuevoCodigoDetalle"  required>'+
		                  '<option value="">Seleccione Banco</option>'+
		                  '<option value="Amazonas">Amazonas</option>'+
		                  '<option value="Austro">Austro</option>'+
		                  '<option value="Bolivariano">Bolivariano</option>'+
		                  '<option value="Citibank">Citibank</option>'+
		                  '<option value="Guayaquil">Guayaquil</option>'+
		                  '<option value="Internacional">Internacional</option>'+
		                  '<option value="Litoral">Litoral</option>'+
		                  '<option value="Loja">Loja</option>'+
		                  '<option value="Machala">Machala</option>'+
		                  '<option value="Pacífico">Pacífico</option>'+
		                  '<option value="Produbanco">Produbanco</option>'+
		                  '<option value="Rumiñahui">Rumiñahui</option>'+
		                  '<option value="Solidario">Solidario</option>'+
		                  '<option value="Otros">Otros</option>'+
	                  '</select>'+
	                  
	                '</div>'+

	              '</div>'+

			 	'<div class="col-xs-4" style="padding-left:0px">'+
	                        
	                '<div class="input-group">'+
	                     
	                  '<input type="number" min="0" class="form-control" id="nuevoCodigoTransaccion" placeholder="#Comprobante"  required>'+
	                       
	                  '<span class="input-group-addon"><i class="fa fa-file-text"></i></span>'+
	                  
	                '</div>'+

	              '</div>' 
	              

	              )
		}else{
			$(this).parent().parent().removeClass('col-xs-6');

			$(this).parent().parent().addClass('col-xs-4');

			 $(this).parent().parent().parent().children('.cajasMetodoPago').html(

			 	'<div class="col-xs-4" style="padding-left:0px">'+
	                        
	                '<div class="input-group">'+
	                     
	                  '<input type="number" min="0" class="form-control" id="nuevoCodigoTransaccion" placeholder="#Comprobante"  required>'+
	                       
	                  '<span class="input-group-addon"><i class="fa fa-file-text"></i></span>'+
	                  
	                '</div>'+

	              '</div>'+
	              '<div class="col-xs-4" style="padding-left:0px">'+
	                        
	                '<div class="input-group">'+
	                     
	                  '<input type="hidden"  class="form-control" id="nuevoCodigoDetalle" value="">'+
	                  
	                '</div>'+

	              '</div>'

	              )
		}
			
		}

		

	}

	

})

/*=============================================
CAMBIO EN EFECTIVO
=============================================*/
$(".formularioVenta").on("change", "input#nuevoValorEfectivo", function(){

	var efectivo = $(this).val();

	var cambio =  Number(efectivo) - Number($('#nuevoTotalVenta').val());

	var nuevoCambioEfectivo = $(this).parent().parent().parent().children('#capturarCambioEfectivo').children().children('#nuevoCambioEfectivo');

	nuevoCambioEfectivo.val(cambio);

})

/*=============================================
CAMBIO TRANSACCIÓN
=============================================*/
$(".formularioVenta").on("change", "input#nuevoCodigoTransaccion", function(){

	// Listar método en la entrada
     listarMetodos()


})

/*=============================================
CAMBIO DETALLE
=============================================*/
$(".formularioVenta").on("change", "input#nuevoCodigoDetalle", function(){

	// Listar método en la entrada
     listarMetodos()


})


/*=============================================
LISTAR TODOS LOS PRODUCTOS
=============================================*/

function listarProductos(){

	var listaProductos = [];

	var descripcion = $(".nuevaDescripcionProducto");

	var cantidad = $(".nuevaCantidadProducto");

	var precio = $(".nuevoPrecioProducto");

	for(var i = 0; i < descripcion.length; i++){

		listaProductos.push({ "id" : $(descripcion[i]).attr("idProducto"), 
							  "descripcion" : $(descripcion[i]).val(),
							  "cantidad" : $(cantidad[i]).val(),
							  "stock" : $(cantidad[i]).attr("nuevoStock"),
							  "precio" : $(precio[i]).attr("precioReal"),
							  "total" : $(precio[i]).val()})

	}

	$("#listaProductos").val(JSON.stringify(listaProductos)); 

}

/*=============================================
LISTAR MÉTODO DE PAGO
=============================================*/

function listarMetodos(){

	var listaMetodos = "";

	if($("#nuevoMetodoPago").val() == "Efectivo"){

		$("#listaMetodoPago").val("Efectivo");

	}else{

		$("#listaMetodoPago").val($("#nuevoMetodoPago").val()+"-"+$("#nuevoCodigoTransaccion").val()+"-"+$("#nuevoCodigoDetalle").val());

	}

}

/*=============================================
BOTON EDITAR VENTA
=============================================*/
$(".tablas").on("click", ".btnEditarVenta", function(){

	var idVenta = $(this).attr("idVenta");

	window.location = "index.php?ruta=editar-venta&idVenta="+idVenta;


})


/*=============================================
EDITAR NOTA
=============================================*/
$(".tablaVenta").on("click", ".btnEditarVentas", function(){

       var idNota = $(this).attr("idNota");
       var datos = new FormData();
       datos.append("idNota", idNota);

       $.ajax({

              url:"ajax/notas.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "json",
              success: function(respuesta){
                     
                     $("#editarA1").val(respuesta["A1"]);
                     $("#editarT1").val(respuesta["T1"]);
                     $("#editarId").val(respuesta["id"]);

              },
              error: function(){
                     alert('Disculpe, existió un problema');
              }

       });

})



/*=============================================
FUNCIÓN PARA DESACTIVAR LOS BOTONES AGREGAR CUANDO EL PRODUCTO YA HABÍA SIDO SELECCIONADO EN LA CARPETA
=============================================*/

function quitarAgregarProducto(){

	//Capturamos todos los id de productos que fueron elegidos en la venta
	var idProductos = $(".quitarProducto");

	//Capturamos todos los botones de agregar que aparecen en la tabla
	var botonesTabla = $(".tablaVentas tbody button.agregarProducto");

	//Recorremos en un ciclo para obtener los diferentes idProductos que fueron agregados a la venta
	for(var i = 0; i < idProductos.length; i++){

		//Capturamos los Id de los productos agregados a la venta
		var boton = $(idProductos[i]).attr("idProducto");
		
		//Hacemos un recorrido por la tabla que aparece para desactivar los botones de agregar
		for(var j = 0; j < botonesTabla.length; j ++){

			if($(botonesTabla[j]).attr("idProducto") == boton){

				$(botonesTabla[j]).removeClass("btn-primary agregarProducto");
				$(botonesTabla[j]).addClass("btn-default");

			}
		}

	}
	
}

/*=============================================
CADA VEZ QUE CARGUE LA TABLA CUANDO NAVEGAMOS EN ELLA EJECUTAR LA FUNCIÓN:
=============================================*/

$('.tablaVentas').on( 'draw.dt', function(){

	quitarAgregarProducto();

})


/*=============================================
EDITAR Venta
=============================================*/
$(".tablaVenta").on("click", ".btnEditarV", function(){

       var idVenta = $(this).attr("idVenta");
       var datos = new FormData();
       datos.append("idVenta", idVenta);

       $.ajax({

              url:"ajax/ventas.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "json",
              success: function(respuesta){

              		 $("#editarCiclo1").val(respuesta["ciclo"]);
                     $("#editarMateria").val(respuesta["productos"]);
                     $("#editarHorario").val(respuesta["id_cliente"]);
                     $("#editarParalelo").val(respuesta["id_vendedor"]);
                     $("#editarProfesor").val(respuesta["maestro"]);
                     $("#editarPago").val(respuesta["metodo_pago"]);
                     $("#editarId").val(respuesta["id"]);

              }

       }); 

})


/*=============================================
BORRAR VENTA
=============================================*/
$(".tablas").on("click", ".btnEliminarVenta", function(){

  var idVenta = $(this).attr("idVenta");

  swal({
        title: '¿Está seguro de borrar la venta?',
        text: "¡Si no lo está puede cancelar la accíón!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Si, borrar venta!'
      }).then(function(result){
        if (result.value) {
          
            window.location = "index.php?ruta=ventas&idVenta="+idVenta;
        }

  })

})

/*=============================================
BORRAR TABLA VENTA
=============================================*/
$(".tablaVenta").on("click", ".btnEliminarVenta", function(){

  var idVenta = $(this).attr("idVenta");

  swal({
        title: '¿Está seguro de borrar la venta?',
        text: "¡Si no lo está puede cancelar la accíón!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Si, borrar venta!'
      }).then(function(result){
        if (result.value) {
          
            window.location = "index.php?ruta=ventas&idVenta="+idVenta;
        }

  })

})


/*=============================================
BORRAR TABLA VENTA
=============================================*/
$(".tablaVenta").on("click", ".btnVirtual", function(){
		window.location = "index.php?ruta=virtual";

})


/*=============================================
IMPRIMIR FACTURA
=============================================*/

$(".tablas").on("click", ".btnImprimirFactura", function(){

	var codigoVenta = $(this).attr("codigoVenta");

	window.open("extensiones/tcpdf/pdf/factura.php?codigo="+codigoVenta, "_blank");

})

/*=============================================
RANGO DE FECHAS
=============================================*/

$('#daterange-btn').daterangepicker(
  {
    ranges   : {
      'Hoy'       : [moment(), moment()],
      'Ayer'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
      'Últimos 7 días' : [moment().subtract(6, 'days'), moment()],
      'Últimos 30 días': [moment().subtract(29, 'days'), moment()],
      'Este mes'  : [moment().startOf('month'), moment().endOf('month')],
      'Último mes'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    },
    startDate: moment(),
    endDate  : moment()
  },
  function (start, end) {
    $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));

    var fechaInicial = start.format('YYYY-MM-DD');

    var fechaFinal = end.format('YYYY-MM-DD');

    var capturarRango = $("#daterange-btn span").html();
   
   	localStorage.setItem("capturarRango", capturarRango);

   	window.location = "index.php?ruta=ventas&fechaInicial="+fechaInicial+"&fechaFinal="+fechaFinal;

  }

)

/*=============================================
CANCELAR RANGO DE FECHAS
=============================================*/

$(".daterangepicker.opensleft .range_inputs .cancelBtn").on("click", function(){

	localStorage.removeItem("capturarRango");
	localStorage.clear();
	window.location = "ventas";
})

/*=============================================
CAPTURAR HOY
=============================================*/

$(".daterangepicker.opensleft .ranges li").on("click", function(){

	var textoHoy = $(this).attr("data-range-key");

	if(textoHoy == "Hoy"){

		var d = new Date();
		
		var dia = d.getDate();
		var mes = d.getMonth()+1;
		var año = d.getFullYear();

		// if(mes < 10){

		// 	var fechaInicial = año+"-0"+mes+"-"+dia;
		// 	var fechaFinal = año+"-0"+mes+"-"+dia;

		// }else if(dia < 10){

		// 	var fechaInicial = año+"-"+mes+"-0"+dia;
		// 	var fechaFinal = año+"-"+mes+"-0"+dia;

		// }else if(mes < 10 && dia < 10){

		// 	var fechaInicial = año+"-0"+mes+"-0"+dia;
		// 	var fechaFinal = año+"-0"+mes+"-0"+dia;

		// }else{

		// 	var fechaInicial = año+"-"+mes+"-"+dia;
	 //    	var fechaFinal = año+"-"+mes+"-"+dia;

		// }

		dia = ("0"+dia).slice(-2);
		mes = ("0"+mes).slice(-2);

		var fechaInicial = año+"-"+mes+"-"+dia;
		var fechaFinal = año+"-"+mes+"-"+dia;	

    	localStorage.setItem("capturarRango", "Hoy");

    	window.location = "index.php?ruta=ventas&fechaInicial="+fechaInicial+"&fechaFinal="+fechaFinal;

	}

})

/*=============================================
ABRIR ARCHIVO XML EN NUEVA PESTAÑA
=============================================*/

$(".abrirXML").click(function(){

	var archivo = $(this).attr("archivo");
	window.open(archivo, "_blank");


})


/*=============================================
ACTIVAR USUARIO
=============================================*/
$(".tablaVenta").on("click", ".btnActivarPago", function(){

	var idUsuario = $(this).attr("idUsuario");
	var estadoUsuario = $(this).attr("estadoUsuario");

	var datos = new FormData();
 	datos.append("activarId", idUsuario);
  	datos.append("activarUsuario", estadoUsuario);

  	$.ajax({

	  url:"ajax/ventas.ajax.php",
	  method: "POST",
	  data: datos,
	  cache: false,
      contentType: false,
      processData: false,
      success: function(respuesta){

      		if(window.matchMedia("(max-width:767px)").matches){

	      		 swal({
			      title: "El usuario ha sido actualizado",
			      type: "success",
			      confirmButtonText: "¡Cerrar!"
			    }).then(function(result) {
			        if (result.value) {

			        	window.location = "ventas";

			        }


				});

	      	}

      }

  	})

  	if(estadoUsuario == 0){

  		$(this).removeClass('btn-success');
  		$(this).addClass('btn-danger');
  		$(this).html('POR CONFIRMAR');
  		$(this).attr('estadoUsuario',1);

  	}else{

  		$(this).addClass('btn-success');
  		$(this).removeClass('btn-danger');
  		$(this).html('PAGADO');
  		$(this).attr('estadoUsuario',0);

  	}

})

/*=============================================
ACTIVAR ENTREGA
=============================================*/
$(".tablaEntrega").on("click", ".btnActivarEntrega", function(){

	var idVenta = $(this).attr("idVenta");
	var estadoEntrega = $(this).attr("estadoEntrega");

	var datos = new FormData();
 	datos.append("activarIdVenta", idVenta);
  	datos.append("activarEntrega", estadoEntrega);

  	$.ajax({

	  url:"ajax/ventas.ajax.php",
	  method: "POST",
	  data: datos,
	  cache: false,
      contentType: false,
      processData: false,
      success: function(respuesta){

      		if(window.matchMedia("(max-width:767px)").matches){

	      		 swal({
			      title: "El usuario ha sido actualizado",
			      type: "success",
			      confirmButtonText: "¡Cerrar!"
			    }).then(function(result) {
			        if (result.value) {

			        	window.location = "entrega";

			        }


				});

	      	}

      }

  	})

  	if(estadoEntrega == "POR ENTREGAR"){

  		$(this).removeClass('btn-success');
  		$(this).addClass('btn-danger');
  		$(this).html('POR ENTREGAR');
  		$(this).attr('estadoEntrega',"ENTREGADO");

  	}else{

  		$(this).addClass('btn-success');
  		$(this).removeClass('btn-danger');
  		$(this).html('ENTREGADO');
  		$(this).attr('estadoEntrega',"POR ENTREGAR");

  	}

})

/*=============================================
ACTIVAR PROX
=============================================*/
$(".tablasC").on("click", ".btnActivarProx", function(){

	var idProx = $(this).attr("idProx");
	var estadoProx = $(this).attr("estadoProx");
	var materia = $(this).attr("idMateria");
	var materia1 = $(this).attr("idMateria1");
	var usuario = $(this).attr("idUsuario");
	if(estadoProx == 0){
		var materia2 = materia;
	}else{
		var materia2 = materia1;
	}


	var datos = new FormData();
 	datos.append("activarIdProx", idProx);
  	datos.append("activarUsuarioProx", estadoProx);
  	datos.append("materia", materia2);
  	datos.append("usuario", usuario);


  	$.ajax({

	  url:"ajax/ventas.ajax.php",
	  method: "POST",
	  data: datos,
	  cache: false,
      contentType: false,
      processData: false,
      success: function(respuesta){

      		if(window.matchMedia("(max-width:767px)").matches){

	      		 swal({
			      title: "El usuario ha sido actualizado",
			      type: "success",
			      confirmButtonText: "¡Cerrar!"
			    }).then(function(result) {
			        if (result.value) {

			        	window.location = "ventas";

			        }


				});

	      	}

      }

  	})

  	if(estadoProx == 0){

  		$(this).removeClass('btn-success');
  		$(this).addClass('btn-danger');
  		$(this).html(materia);
  		$(this).attr('estadoProx',1);

  	}else{

  		$(this).addClass('btn-success');
  		$(this).removeClass('btn-danger');
  		$(this).html(materia1);
  		$(this).attr('estadoProx',0);

  	}

})








/*=============================================
EDITAR NOTAS EN UNA LINEA
=============================================*/

$(document).ready(function(){
    var dataTable = $('#sample_data1').DataTable({
		"order": [[1, 'asc']],
        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A1');
                    $(this).attr('class', 'A1');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T1');
                    $(this).attr('class', 'T1');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data1').editable({
        source: [
              {value: "ENTREGADO", text: 'Entregado'},
              {value: "NO ENTREGADO", text: 'No Entregado'}

           ],
        container:'body',
        selector:'td.A1',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data1').editable({
        source: [
              {value: "ENTREGADO", text: 'Entregado'},
              {value: "NO ENTREGADO", text: 'No Entregado'}
           ],
        container:'body',
        selector:'td.T1',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data2').DataTable({
		"order": [[1, 'asc']],
        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A2');
                    $(this).attr('class', 'A2');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T2');
                    $(this).attr('class', 'T2');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data2').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A2',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data2').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T2',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data3').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A3');
                    $(this).attr('class', 'A3');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T3');
                    $(this).attr('class', 'T3');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data3').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A3',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data3').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}

           ],
        container:'body',
        selector:'td.T3',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data4').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A4');
                    $(this).attr('class', 'A4');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T4');
                    $(this).attr('class', 'T4');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data4').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A4',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data4').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T4',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data5').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A5');
                    $(this).attr('class', 'A5');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T5');
                    $(this).attr('class', 'T5');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data5').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A5',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data5').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T5',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data6').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A6');
                    $(this).attr('class', 'A6');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T6');
                    $(this).attr('class', 'T6');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data6').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A6',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data6').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T6',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data7').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A7');
                    $(this).attr('class', 'A7');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T7');
                    $(this).attr('class', 'T7');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data7').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A7',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data7').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T7',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data8').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A8');
                    $(this).attr('class', 'A8');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T8');
                    $(this).attr('class', 'T8');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data8').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A8',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data8').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T8',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data9').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A9');
                    $(this).attr('class', 'A9');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T9');
                    $(this).attr('class', 'T9');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data9').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A9',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data9').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T9',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data10').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A10');
                    $(this).attr('class', 'A10');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T10');
                    $(this).attr('class', 'T10');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data10').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A10',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data10').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T10',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data11').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A11');
                    $(this).attr('class', 'A11');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T11');
                    $(this).attr('class', 'T11');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data11').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A11',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data11').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T11',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data12').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A12');
                    $(this).attr('class', 'A12');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T12');
                    $(this).attr('class', 'T12');
                    $(this).attr('data-type', 'number');
                    $(this).attr('data-pk', data[0]);
                }

            });
        }
    });
 

    $('#sample_data12').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A12',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data12').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T12',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 

$(document).ready(function(){
    var dataTable = $('#sample_data13').DataTable({
    	"order": [[1, 'asc']],

        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A13');
                    $(this).attr('class', 'A13');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T13');
                    $(this).attr('class', 'T13');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
            });
        }

    });
 

    $('#sample_data13').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A13',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data13').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T13',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 


$(document).ready(function(){
    var dataTable = $('#sample_data14').DataTable({
    	"order": [[1, 'asc']],
    	
        createdRow:function(row, data, rowIndex)
        {
            $.each($('td', row), function(colIndex){

                if(colIndex == 2)
                {
                    $(this).attr('data-name', 'A14');
                    $(this).attr('class', 'A14');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
                if(colIndex == 3)
                {
                    $(this).attr('data-name', 'T14');
                    $(this).attr('class', 'T14');
                    $(this).attr('data-type', 'select');
                    $(this).attr('data-pk', data[0]);
                }
            });
        }

    });
 

    $('#sample_data14').editable({
        source: [
              {value: 100, text: 'Puntual'},
              {value: 95, text: 'Atrasado'},
              {value: 80, text: 'Falta Justificada'},
              {value: 50, text: 'Falta Injustificada'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.A14',
        url:'ajax/update_rec.php',
        title:'Asistencia',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
    $('#sample_data14').editable({
        source: [
              {value: 100, text: 'Tarea Completa'},
              {value: 80, text: 'Tarea Incompleta'},
              {value: 50, text: 'Tarea Incumplida'},
              {value: 0, text: 'Sin Valor'}
           ],
        container:'body',
        selector:'td.T14',
        url:'ajax/update_rec.php',
        title:'Tarea',
        type:'POST',
        validate:function(value){
            if($.trim(value) == '')
            {
                return 'This field is required';
            }
        }
    });
}); 



