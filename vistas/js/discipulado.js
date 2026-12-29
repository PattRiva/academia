

/*=============================================
ELIMINAR HORARIOS
=============================================*/
$(".tablas").on("click", ".btnEliminarDisc", function(){

   var idDisc = $(this).attr("idDisc");

   swal({
    title: '¿Está seguro de borrar el Discipulo?',
    text: "¡Si no lo está puede cancelar la acción!",
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    cancelButtonText: 'Cancelar',
    confirmButtonText: 'Si, borrar Discipulo!'
   }).then(function(result){

    if(result.value){

      window.location = "index.php?ruta=discipulado&idDisc="+idDisc;

    }

   })

})

/*=============================================
AÑADIR DISCIPULADO
=============================================*/
$(".btnNuevoDisc").click(function(){
  var idDisc = $(this).attr("idDisc");
  $("#nuevoDisc").val(idDisc);
})