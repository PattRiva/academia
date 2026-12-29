//crea elemento
const video = document.createElement("video");

//nuestro camvas
const canvasElement = document.getElementById("qr-canvas");
const canvas = canvasElement.getContext("2d");

//div donde llegara nuestro canvas
const btnScanQR = document.getElementById("btn-scan-qr");

//lectura desactivada
let scanning = false;

//funcion para encender la camara
const encenderCamara = () => {
  navigator.mediaDevices
    .getUserMedia({ video: { facingMode: "environment" } })
    .then(function (stream) {
      scanning = true;
      btnScanQR.hidden = true;
      canvasElement.hidden = false;
      video.setAttribute("playsinline", true); // required to tell iOS safari we don't want fullscreen
      video.srcObject = stream;
      video.play();
      tick();
      scan();
    });
};




//funciones para levantar las funiones de encendido de la camara
function tick() {
  canvasElement.height = video.videoHeight-300;
  canvasElement.width = video.videoWidth-150;
  canvas.drawImage(video, 0, 0, canvasElement.width, canvasElement.height);

  scanning && requestAnimationFrame(tick);
}

function scan() {
  try {
    qrcode.decode();
  } catch (e) {
    setTimeout(scan, 300);
  }
}

//apagara la camara
const cerrarCamara = () => {
  video.srcObject.getTracks().forEach((track) => {
    track.stop();
  });
  canvasElement.hidden = true;
  btnScanQR.hidden = false;
};

//Entregar Material
const Entregar = () => {

          var valorId = document.getElementById("qr_id").value;
          var idCiclos = document.getElementById("qr_ciclo").value;

          var idQr = valorId.substring(0, 10);

          var datos = new FormData();

          datos.append("idQr", idQr);
          datos.append("idCiclos", idCiclos);
         $.ajax({

              url:"ajax/ventas.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "text",
              success: function(respuesta){
                  Swal.fire("Registrado");
                  alert('Registrado');
              }

       });

};

//Registro Asistencia
const Registro = (tr) => {

          var idTipoRegistro =tr;
          var valorId = document.getElementById("qr_id").value;
          var idCiclos = document.getElementById("qr_ciclo").value;
          var idReg = document.getElementById("qr_reg").value;
          var idmaterial = document.getElementById("idMaterial").value;
          var idescaner = document.getElementById("idEscaner").value;
          var idcarpeta = document.getElementById("idCarpeta").value;
          var idobs = document.getElementById("idObs").value;
          if (valorId==''){
            alert("INGRESE ID");
            return;
          }
          
          var idQr = valorId.substring(0, 10);

          var datos = new FormData();

          datos.append("idQr", idQr);
          datos.append("idCiclos", idCiclos);
          datos.append("idReg", idReg);
          datos.append("idTipoRegistro", idTipoRegistro);
          datos.append("idmaterial", idmaterial);
          datos.append("idescaner", idescaner);
          datos.append("idcarpeta", idcarpeta);
          datos.append("idobs", idobs);

         $.ajax({

              url:"ajax/asistencia.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "text",
              success: function(respuesta){
                  console.log("respuesta");
                  Swal.fire("Registrado");
                  alert('Registrado');
              }

       });

};

const activarSonido = () => {
  var audio = document.getElementById('audioScaner');
  audio.play();
}

//callback cuando termina de leer el codigo QR
qrcode.callback = (respuesta1) => {
  if (respuesta1) {
    //console.log(respuesta1);
    $("#qr_id").val(respuesta1.substring(0, 10));
    $("#qr_nombre").val(respuesta1.substring(11, 40));

       var idQr = respuesta1.substring(0, 10);
       var idVentas = idQr;
       var idCiclo = document.getElementById("qr_ciclo").value;

       var datos = new FormData();
       datos.append("idVentas", idVentas);
       datos.append("idCiclo", idCiclo);

       $.ajax({

              url:"ajax/ventas.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "json",
              success: function(respuesta){
                     $("#qr_materia").val(respuesta["productos"]);
                     $("#qr_estado").val(respuesta["A1"]);
              }

       });



    // Swal.fire(respuesta1);
    activarSonido();
    //encenderCamara();    
    cerrarCamara();   
  }
};



const btnBuscar = document.querySelector('#Buscar');
btnBuscar.addEventListener('click', function(){
      var idVentas = document.getElementById("qr_id").value;
      var idCiclo = document.getElementById("qr_ciclo").value;

      var idVentas = idVentas.substring(0, 10);

      var datos = new FormData();
      datos.append("idVentas", idVentas);
      datos.append("idCiclo", idCiclo);
console.log(idVentas);
       $.ajax({

              url:"ajax/ventas.ajax.php",
              method: "POST",
              data: datos,
              cache: false,
              contentType: false,
              processData: false,
              dataType: "json",
              success: function(respuesta){
                console.log(respuesta);
                    $("#qr_nombre").val(respuesta["maestro"]);
                    $("#qr_materia").val(respuesta["productos"]);
                    $("#qr_estado").val(respuesta["A1"]);
              }

       });
})








