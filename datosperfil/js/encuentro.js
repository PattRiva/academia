const params = new URLSearchParams(window.location.search);
const user = params.get('id'); 

function TraerDatos(user) {
        id=user;
        fetch(`personas.ajax.php?id=${id}`) // Enviar al backend vía GET
        .then(response => response.json())
        .then(respuesta => {

            if (respuesta["RollId"]==id){

                valor=respuesta["Bautizo"];
                const radios = document.querySelectorAll(`input[name="bautizo"]`);
                radios.forEach(element => {
                if (element.value === valor) {
                    element.checked = true;
                    }
                });

                let datosDeBD = respuesta["encuentros"];
                if (datosDeBD==null){
                    datosDeBD='Ninguno';
                }
                let opcionesAChequear = datosDeBD.split(',');
                let checkboxes = document.querySelectorAll('input[name="encuentros[]"]');
                checkboxes.forEach((checkbox) => {
                    if (datosDeBD.includes(checkbox.value)) {
                        checkbox.checked = true;
                        }else{
                            checkbox.checked = false;
                        }
                        });

                var cadena1=respuesta["ministerios"];
                if (cadena1==null){
                    cadena1='Ninguno';
                }

                var dnd = document.querySelector('#minis');
                Array.from(dnd.options).forEach((option) => {
                    valor=option.value;
                    resultado=valor.trim();
                    if (cadena1.includes(resultado)) {
                        option.selected = true;
                        } else {
                            option.selected = false;
                            }
                    });
           

              respuesta["foto"]='../'+respuesta["foto"];

              $("#fotoActual").val(respuesta["foto"]);
      
              if(respuesta["foto"] != ""){

                $(".previsualizarEditar").attr("src", respuesta["foto"]);

              }else{

                $(".previsualizarEditar").attr("src", "../vistas/img/usuarios/default/anonymous.png");

              }

                document.getElementById("id").value = respuesta["id"];
                document.getElementById("disc").value = respuesta["Discipulado"];
                document.getElementById("nombres").value = respuesta["nombre"];
                document.getElementById("apellidos").value = respuesta["apellido"]; 
                document.getElementById("numCed").value = respuesta["RollId"];
                document.getElementById("fechaNac").value = respuesta["DOB"];
                document.getElementById("phone").value = respuesta["Telefono"];
                document.getElementById("email").value = respuesta["Email"];
                document.getElementById("dir").value = respuesta["sector"];
                document.getElementById("ecivil").value = respuesta["estadocivil"];
                document.getElementById("iglesia").value = respuesta["Iglesia"];
            }else{

                radios = document.querySelectorAll(`input[name="bautizo"]`);
                radios.forEach(element => {
                    element.checked = false;
                });

                checkboxes = document.querySelectorAll('input[name="encuentros[]"]');
                checkboxes.forEach((checkbox) => {
                     checkbox.checked = false; 
                });

                var dnd = document.querySelector('#minis');
                Array.from(dnd.options).forEach(function (option) {            
                    option.selected = false;
                });

                $(".previsualizarEditar").attr("src", "../vistas/img/usuarios/default/anonymous.png");
                document.getElementById("id").value = "";
                document.getElementById("nombres").value = "";
                document.getElementById("apellidos").value = "";
                document.getElementById("fechaNac").value = "";
                document.getElementById("phone").value = "";
                document.getElementById("email").value = "";
                document.getElementById("dir").value = "";
                document.getElementById("ecivil").value = "";
                document.getElementById("iglesia").value = "";
                document.getElementById("disc").value = "";

            }


        })
        .catch(error => console.error('Error:', error));
}
    


if (user) {
    TraerDatos(user);
}

document.getElementById("formulario1").addEventListener('submit', validar);
function validar(evt) {
            let id = document.getElementById("id").value;
            let nom = document.getElementById("nombres").value;
            let app = document.getElementById("apellidos").value;
            let ced = document.getElementById("numCed").value;
            let fn = document.getElementById("fechaNac").value;
            let phone = document.getElementById("phone").value;
            let email = document.getElementById("email").value;
            let dir = document.getElementById("dir").value;
            let ecivil = document.getElementById("ecivil").value;
            let iglesia = document.getElementById("iglesia").value;
            let disc = document.getElementById("disc").value;

            let elementoActivo = document.querySelector('input[name="bautizo"]:checked');
            if(elementoActivo) {
                bautizo=elementoActivo.value;
            } else {
                bautizo="";
            }

            fetch(`grabar.ajax.php?id=${id}&nom=${nom}&app=${app}&ced=${ced}&fn=${fn}&phone=${phone}&email=${email}&dir=${dir}&ecivil=${ecivil}&bautizo=${bautizo}&iglesia=${iglesia}&disc=${disc}`) // Enviar al backend vía GET
            .then(response => response.text())
            .then(respuesta => {
                if(respuesta='ok'){
                    alert('Actualizado');
                    window.location = "index.php";
                };

        })
        .catch(error => console.error('Error:', error));


            

        }

function buscarRegistro() {
    id=document.getElementById('numCed').value;
    TraerDatos(id);
}

        