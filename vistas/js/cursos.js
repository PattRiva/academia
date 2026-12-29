
/*=============================================
EDITAR NOTA
=============================================*/
$(".tablasC").on("click", ".btnEditarNotas", function(){

       var idNota = $(this).attr("idNota");
       var idAA = $(this).attr("idAA");
       var idTT = $(this).attr("idTT");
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
                     
                     $("#editarA1").val(respuesta[idAA]);
                     $("#editarT1").val(respuesta[idTT]);
                     $("#editarId").val(respuesta["id"]);
                     $("#editarAA").val(idAA);


              },
              error: function(){
                     alert('Disculpe, existió un problema');
              }

       });

})

/*=============================================
EDITAR USUARIO
=============================================*/
$(".tablas").on("click", ".btnEditarCurso", function(){

       var idCurso = $(this).attr("idCurso");
       var datos = new FormData();
       datos.append("idCurso", idCurso);

       $.ajax({

              url:"ajax/cursos.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "json",
              success: function(respuesta){
                     
                     $("#editarMateria").val(respuesta["materia"]);
                     $("#editarHorario").val(respuesta["horario"]);
                     $("#editarParalelo").val(respuesta["paralelo"]);
                     $("#editarProfesor").val(respuesta["profesor"]);
                     $("#editarCoordinador").val(respuesta["coordinador"]);
                     $("#editarValor").val(respuesta["valor"]);
                     $("#editarOrden").val(respuesta["orden"]);
                     $("#editarOpt").val(respuesta["optativos"]);
                     $("#editarId").val(respuesta["id"]);
                     $("#editarGw").val(respuesta["grupows"]);

              }

       });

})



/*=============================================
ELIMINAR USUARIO
=============================================*/
$(".tablas").on("click", ".btnEliminarCurso", function(){

  var idCurso = $(this).attr("idCurso");

  swal({
    title: '¿Está seguro de borrar el Curso?',
    text: "¡Si no lo está puede cancelar la accíón!",
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      cancelButtonText: 'Cancelar',
      confirmButtonText: 'Si, borrar Curso!'
  }).then(function(result){

    if(result.value){

      window.location = "index.php?ruta=cursos&idCurso="+idCurso;

    }

  })

})


/*=============================================
ACTIVAR USUARIO
=============================================*/
$(".tablas").on("click", ".btnActivarCurso", function(){

       var idCurso = $(this).attr("idCurso");
       var estadoCurso = $(this).attr("estadoCurso");
       
       var datos = new FormData();
       datos.append("activarId", idCurso);
       datos.append("activarCurso", estadoCurso);

       $.ajax({

              url:"ajax/cursos.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              success: function(respuesta){

                  if(window.matchMedia("(max-width:767px)").matches){

                          swal({
                               title: "El Curso ha sido actualizado",
                               type: "success",
                               confirmButtonText: "¡Cerrar!"
                             }).then(function(result) {
                                 if (result.value) {

                                       window.location = "cursos";

                                 }


                                });

                  }

             }

       })

       if(estadoCurso == 0){
                
              $(this).removeClass('btn-success');
              $(this).addClass('btn-danger');
              $(this).html('Desactivado');
              $(this).attr('estadoCurso',1);

       }else{

              $(this).addClass('btn-success');
              $(this).removeClass('btn-danger');
              $(this).html('Activado');
              $(this).attr('estadoCurso',0);

       }

})


/*=============================================
CAPTURANDO DATOS DE LA MATERIA
=============================================*/
$("#nuevoCursoMateria").change(function(){

var idMateria = $(this).val();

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

					
       		var nuevoValor = (respuesta["valor"]);
       		console.log("Respuesta: " , nuevoValor);
  

       	}
                
       })

})

/*=============================================
FILTRAR CURSO
=============================================*/
$(".tablas").on("click", ".btnFiltroCurso", function(){

  var idMateria = $(this).attr("idMateria");
  var idHorario = $(this).attr("idHorario");
  var idParalelo = $(this).attr("idParalelo");
  var idMaestro = $(this).attr("idMaestro");


      window.location = "index.php?ruta=listadocursos&idMateria="+idMateria+"&idHorario="+idHorario+"&idParalelo="+idParalelo+"&idMaestro="+idMaestro;

})

/*=============================================
FILTRAR CURSO
=============================================*/
$(".tablas").on("click", ".btnreportexcel", function(){

    var idMateria = $(this).attr("idMateria");
    var idHorario = $(this).attr("idHorario");
    var idParalelo = $(this).attr("idParalelo");
    var idProf = $(this).attr("idProf");



      window.location = "index.php?ruta=reportexcel&idMateria="+idMateria+"&idHorario="+idHorario+"&idParalelo="+idParalelo+"&idProf="+idProf;

})





