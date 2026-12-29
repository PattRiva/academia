
/*=============================================
SUBIENDO LA FOTO DEL USUARIO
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
EDITAR USUARIO
=============================================*/
$(".tablas").on("click", ".btnEditarPersona", function(){

  var idUsuario = $(this).attr("idUsuario");
  var datos = new FormData();
  datos.append("idUsuario", idUsuario);
  $.ajax({

    url:"ajax/personas.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function(respuesta){

      $("#fotoActual").val(respuesta["foto"]);
      
      if(respuesta["foto"] != ""){

        $(".previsualizarEditar").attr("src", respuesta["foto"]);

      }else{

        $(".previsualizarEditar").attr("src", "vistas/img/usuarios/default/anonymous.png");

      }


      $("#editarid1").val(respuesta["id"]);
      $("#editarNombre").val(respuesta["nombre"]);
      $("#editarApellido").val(respuesta["apellido"]);
      $("#editarid").val(respuesta["RollId"]);
      $("#editaremail").val(respuesta["Email"]);
      $("#editarcel").val(respuesta["Telefono"]);
      $("#editarfechanacimiento").val(respuesta["DOB"]);
      $("#editarSector").val(respuesta["sector"]);
      $("#editarestadocivil").html(respuesta["estadocivil"]);
      $("#editarestadocivil").val(respuesta["estadocivil"]);
      $("#editardiscipulado").val(respuesta["Discipulado"]);
      $("#editarbautizo").html(respuesta["Bautizo"]);
      $("#editarbautizo").val(respuesta["Bautizo"]);
      $("#editarAutorizacion").html(respuesta["autoriza"]);
      $("#editarAutorizacion").val(respuesta["autoriza"]);
      $("#editariglesia").val(respuesta["Iglesia"]);
      $("#editarDon1").val(respuesta["don1"]);
      $("#editarDon2").val(respuesta["don2"]);
      $("#editarDon3").val(respuesta["don3"]);
      $("#editarencuentros").val(respuesta["encuentros"]);
      $("#editarmin").val(respuesta["ministerios"]);

      var cadena1=respuesta["ministerios"];
      if (cadena1==null){
          cadena1='Ninguno';
          }
      var dnd = document.querySelector('#editarMinisterio');
      Array.from(dnd.options).forEach(function (option) {
        valor=option.value;
        resultado=valor.trim();
        if (cadena1.includes(resultado)) {
          option.selected = true;
        } else {
          option.selected = false;
        }

      });

      let datosDeBD = respuesta["encuentros"];
      if (datosDeBD==null){
          datosDeBD='Ninguno';
          }
      let opcionesAChequear = datosDeBD.split(',');

      let checkboxes = document.querySelectorAll('input[name="Encuentros[]"]');
          checkboxes.forEach((checkbox) => {
            if (datosDeBD.includes(checkbox.value)) {
                checkbox.checked = true;
              }else{
                checkbox.checked = false;
              }
          });    
    }

  });

})


/*=============================================
EDITAR DON
=============================================*/
$(".tablasC").on("click", ".btnEditarDon", function(){

  var idUsuario = $(this).attr("idUsuario");
  var datos = new FormData();
  datos.append("idUsuario", idUsuario);
  $.ajax({

    url:"ajax/personas.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function(respuesta){
      fecha=respuesta["DOB"];
      edad=calcularEdad(fecha);
      $("#editarid1").val(respuesta["id"]);
      $("#editarNombre").val(respuesta["nombre"]);
      $("#editarApellido").val(respuesta["apellido"]);
      $("#editarid").val(respuesta["RollId"]);
      $("#editarDon1").val(respuesta["don1"]);
      $("#editarDon2").val(respuesta["don2"]);
      $("#editarDon3").val(respuesta["don3"]);
      $("#editarcel").val(respuesta["Telefono"]);
      $("#editarfechanacimiento").val(respuesta["DOB"]);
      $("#editaredad").val(edad+" años");
      $("#editarSector").val(respuesta["sector"]);
      $("#editarestadocivil").val(respuesta["estadocivil"]);
      $("#editardiscipulado").val(respuesta["Discipulado"]);
      $("#editarbautizo").val(respuesta["Bautizo"]);
      $("#editariglesia").val(respuesta["Iglesia"]);
      $("#editarencuentros").val(respuesta["encuentros"]);
      $("#editarmin").val(respuesta["ministerios"]);
      $("#editarPertenencia").html(respuesta["miembro"]);
      $("#editarPertenencia").val(respuesta["miembro"]);
      $("#editarObs").val(respuesta["obs"]);



    }

  });

})

function calcularEdad(fecha) {
    var hoy = new Date();
    var cumpleanos = new Date(fecha);
    var edad = hoy.getFullYear() - cumpleanos.getFullYear();
    var m = hoy.getMonth() - cumpleanos.getMonth();

    if (m < 0 || (m === 0 && hoy.getDate() < cumpleanos.getDate())) {
        edad--;
    }

    return edad;
}

/*=============================================
EDITAR ACADEMIA
=============================================*/
$(".tablas").on("click", ".btnAcademia", function(){

  var idUsuario = $(this).attr("idUsuario");
  var datos = new FormData();
  datos.append("idUsuario", idUsuario);
$.ajax({

    url:"ajax/ventas.ajax.php",
    method: "POST",
    data: datos,
    cache: false,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function(respuesta){

      

  // Algunos datos de ejemplo que pueden ser traidos de una base de datos o API
var DATOS = respuesta;
console.log(DATOS);

// Obteniendo el cuerpo de la tabla a donde añadiremos nuestros datos
let tableBody = document.getElementById('tbody');

// Recorriendo los datos de ejemplo
tableBody.innerHTML = `<tr></tr>`;
for (let i = 0; i < DATOS.length; i++) {
    // Creando los 'td' que almacenará cada parte de la información del usuario actual
    let ciclo = `<td>${DATOS[i].ciclo}</td>`;
    let prod = `<td>${DATOS[i].productos}</td>`;
    let estado = `<td>${DATOS[i].Estado}</td>`;

    tableBody.innerHTML += `<tr>${ciclo + prod + estado}</tr>`;
}


    }

  });





})

/*=============================================
ELIMINAR USUARIO
=============================================*/
$(".tablas").on("click", ".btnEliminarPersona", function(){

  var idUsuario = $(this).attr("idUsuario");
  var fotoUsuario = $(this).attr("fotoUsuario");
  var usuario = $(this).attr("usuario");

  swal({
    title: '¿Está seguro de borrar la persona?',
    text: "¡Si no lo está puede cancelar la accíón!",
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      cancelButtonText: 'Cancelar',
      confirmButtonText: 'Si, borrar Persona!'
  }).then(function(result){

    if(result.value){

      window.location = "index.php?ruta=perfil&idUsuario="+idUsuario+"&usuario="+usuario+"&fotoUsuario="+fotoUsuario;

    }

  })

})
