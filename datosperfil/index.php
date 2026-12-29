
<!DOCTYPE html>
<html>
<head>
    <title>Perfil</title>
    <link rel="stylesheet" href="css/encuentro.css">
    <!-- Select2 -->
    <link href="css/select2.min.css" rel="stylesheet" />
    <script src="js/jquery.slim.min.js"></script>
    <script src="js/select2.full.min.js"></script>



</head>
<body>

<div class="main-container">
    <!-- Author: FormBold Team -->
    <!-- Learn More: https://formbold.com -->
    <div class="form-wrapper">
        <img
            src="img/logo.png"
            alt="Employee Availability Form Illustration"
            class="form-image"

        />

        <form role="form" method="post" action="grabar.php" enctype="multipart/form-data">
            <!-- Title and Description -->
            <div class="form-header">
                <h2 class="form-title">ACTUALIZACIÓN DE DATOS </h2>
            </div>
            <div>
                <h5> ¡Bienvenidos! </h5>
                <p class="form-description"> La Iglesia Alianza Norte esta actualizando datos </p>
                <p class="form-description"> Por favor llenar todos los datos</p>
            </div>
            <div> 
                <h3> Complete los Datos Solicitados </h3>
            </div>

            <!-- Personal Information -->

            <div class="form-group">
                <label for="numCed" class="form-label"
                    >Número de Cédula o Pasaporte*</label
                >
                <input
                    type="hidden"
                    name="id"
                    id="id"
                    class="form-input" 
                >
                <input
                    type="text"
                    name="numCed"
                    id="numCed"
                    class="form-input"
                    onchange="buscarRegistro()" 


                    required
                >
            </div>

            <div class="form-group">
                <label for="nombres" class="form-label">Nombres Completos* (ingresa nombres sin tilde Ej. PAUL)</label>
                <input
                    type="text"
                    name="nombres"
                    id="nombres"
                    class="form-input"
                    oninput="this.value = this.value.toUpperCase();"
                    pattern="[a-zA-ZÑñ ]+" title="Ingrese el nombre sin tilde."
                    required
                />
            </div>
            <div class="form-group">
                <label for="apellidos" class="form-label">Apellidos Completos* (ingresa apellidos sin tilde Ej. BELTRAN)</label>
                <input
                    type="text"
                    name="apellidos"
                    id="apellidos"
                    class="form-input"
                    oninput="this.value = this.value.toUpperCase();"
                    pattern="[a-z A-ZÑñ ]+" title="Ingrese el apellido sin tilde."
                    required
                />
            </div>

            <div class="form-group">
                <label for="fechaNac" class="form-label"
                    >Fecha de Nacimiento*</label
                >
                <input
                    type="date"
                    name="fechaNac"
                    id="fechaNac"
                    class="form-input"
                    required
                >

            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Número de Celular*</label>
                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    class="form-input"
                    required
                />
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-input"
                    
                />
            </div>

            <div class="form-group">
                <label for="dir" class="form-label">Sector/Barrio donde vive*</label>
                <input
                    type="text"
                    name="dir"
                    id="dir"
                    class="form-input"
                    required
                />
            </div>

            <div class="form-group">
                <label for="ecivil" class="form-label">Estado Civil*</label>
                <select name="ecivil" id="ecivil" class="form-input" required>
                    <option value="" select>Seleccione Estado Civil</option>
                    <option value="Soltero">Soltero</option>
                    <option value="Casado" >Casado</option>
                    <option value="Viudo">Viudo</option>
                    <option value="Divorciado">Divorciado</option>
                    <option value="Separado" >Separado</option>
                    <option value="Union Libre">Union Libre</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Es usted Bautizado en una Iglesia Cristiana Evangélica?*</label>
                <div class="radio-group">
                    <label class="option-item">
                        <input
                            type="radio"
                            name="bautizo"
                            id="SI"
                            value="SI"
                            class="form-radio"
                            required
                        />
                       SI
                    </label>
                    <label class="option-item">
                        <input
                            type="radio"
                            name="bautizo"
                            id="NO"
                            value="NO"
                            class="form-radio"
                        />
                        NO
                    </label>
                    
                </div>
            </div>

            <div class="form-group">
                <label for="iglesia" class="form-label">Nombre de la iglesia donde estuvo antes de la Iglesia Alianza Norte (Si no estuvo en ninguna iglesia, escriba "ninguna")*</label>
                <input
                    type="text"
                    name="iglesia"
                    id="iglesia"
                    class="form-input"
                    required
                />
            </div>

            <div class="form-group">
                <label class="form-label">A que Encuentro ha asistido en nuestra Iglesia?*</label>
                <div class="radio-group">
                    <label class="option-item">
                        <input
                            type="checkbox"
                            name="encuentros[]"
                            id="Ninguno"
                            value="Ninguno"
                            class="form-radio"
                        />
                        Ninguno
                    </label>
                    <label class="option-item">
                        <input
                            type="checkbox"
                            name="encuentros[]"
                            id="Sanidad"
                            value="Sanidad"
                            class="form-radio"
                            
                        />
                        Sanidad
                    </label>
                    <label class="option-item">
                        <input
                            type="checkbox"
                            name="encuentros[]"
                            id="Matrimonio"
                            value="Matrimonio"
                            class="form-radio"
                        />
                        Matrimonio
                    </label>
                    <label class="option-item">
                        <input
                            type="checkbox"
                            name="encuentros[]"
                            id="Jovenes"
                            value="Jovenes"
                            class="form-radio"
                        />
                        Jóvenes
                    </label>
                    <label class="option-item">
                        <input
                            type="checkbox"
                            name="encuentros[]"
                            id="Eje"
                            value="Eje"
                            class="form-radio"
                        />
                        Eje
                    </label>
                    <label class="option-item">
                        <input
                            type="checkbox"
                            name="encuentros[]"
                            id="Celebremos"
                            value="Celebremos"
                            class="form-radio"
                        />
                        Proceso Celebremos la Recuperacíon
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="disc" class="form-label">Disicipulado al que Asiste*</label>
                <select name="disc" id="disc" class="form-input" required>
                    <option value="" select>Seleccione Discipulado</option>
                    <?php
                        require_once "controlador/discipulado.controlador.php";
                        require_once "modelo/discipulado.modelo.php";
                        $item = null;
                        $valor = null;

                        $discipulados = ControladorDiscipulado::ctrMostrarDiscipulado($item, $valor);
                        echo '<option value="Ninguno">Ninguno</option>';
                        foreach ($discipulados as $key => $value) {
                            
                            echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                        }

                    ?>
                </select>
            </div>

            

            <div class="form-group">
                <label for="minis" class="form-label">Ministerios en el que Sirve*</label>
                <select multiple="multiple" name="minis[]" id="minis" class="form-input Select2" required>
                    
                    <?php
                        require_once "controlador/ministerios.controlador.php";
                        require_once "modelo/ministerios.modelo.php";
                        $item = null;
                        $valor = null;

                        $discipulados = ControladorMinisterios::ctrMostrarMinisterios($item, $valor);

                        foreach ($discipulados as $key => $value) {
                            
                            echo '<option value="'.$value["nombre"].'">'.$value["nombre"].'</option>';
                        }

                    ?>
                </select>


            </div>

            <div class="form-group">
                <label for="editarFoto" class="form-label">FOTO*</label>
                <input type="file"  name="editarFoto">
                
                <p class="form-label">Peso máximo de la foto 2MB</p>
                <p class="form-label">fotografía con luz clara y fondo claro</p>
                <p class="form-label">Fotografía con orejas descubiertas, sin lentes, sin gafas, sin gorra</p>

                <img src="../vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizarEditar" width="200px">

                <input type="hidden" name="fotoActual" id="fotoActual">

          </div>


            <!-- Consent -->
            <div class="consent-group">
                <input
                    type="checkbox"
                    id="consent"
                    class="form-checkbox"
                    required
                />
                <label for="consent" class="consent-label">
                    El USO DE SUS DATOS proporcionados en este formulario será manejado de forma confidencial y sólo para los fines relacionados con el Ministerio Infantil, por favor indique su aceptación al uso de sus datos: <strong>(Marque la casilla)</strong>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="confirmar" name="confirmar" class="submit-btn"
                >Enviar Información</button
            >


        </form>
    </div>

    <script>
$(document).ready(function() {
$('.Select2').select2({
width: '100%'
});
});
</script>
</div>

<script src="js/encuentro.js"></script>
  
</body>
</html>



