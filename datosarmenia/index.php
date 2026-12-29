<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario Armenia</title>
    <link rel="stylesheet" href="css/encuentro.css">
    <link rel="stylesheet" href="css/encuentro1.css">
    <!-- Select2 -->
    <link href="css/select2.min.css" rel="stylesheet" />
    <script src="js/jquery.slim.min.js"></script>
    <script src="js/select2.full.min.js"></script>
    
  
</head>
<body>
    <form role="form" method="post" action="grabar.php" enctype="multipart/form-data">
  <main class="form-container">

    <!-- Tarjeta: Mensaje de confirmación / agradecimiento -->
    <section class="card">
      <img src="img/logo.png"/>
    </section>

    <section class="card">
      <h1 class="titulo">¡Quiero apoyar la obra en IAN Armenia!</h1>
      <p class="card-paragraph">
        Gracias por tu disposición para ser parte de lo que Dios está haciendo en IAN Armenia.
      </p>
      <p class="card-paragraph">
        Queremos conocerte y saber de qué manera te gustaría apoyar esta obra.
        Puedes hacerlo desde diferentes áreas: <strong> orando, asistiendo, sirviendo u ofrendando. </strong>
      </p>
      <p class="card-paragraph">
        Déjanos tus datos y nos pondremos en contacto contigo para contarte más y acompañarte en el proceso.</strong>
      </p>
    </section>
    <section class="card">
      <h2 class="card-title">Número de Cédula o Pasaporte<span class="required">*</span></h2>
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
    </section>
    <section class="card">
      <h2 class="card-title">Nombres Completos (ingresa nombres sin tilde Ej. PAUL)<span class="required">*</span></h2>
        <input
          type="text"
          name="nombres"
          id="nombres"
          class="form-input"
          oninput="this.value = this.value.toUpperCase();"
          pattern="[a-zA-ZÑñ ]+" title="Ingrese el nombre sin tilde."
          required
        >
        <h2 class="card-title">Apellidos Completos* (ingresa apellidos sin tilde Ej. BELTRAN)<span class="required">*</span></h2>
        <input
          type="text"
          name="apellidos"
          id="apellidos"
          class="form-input"
          oninput="this.value = this.value.toUpperCase();"
          pattern="[a-zA-ZÑñ ]+" title="Ingrese el nombre sin tilde."
          required
        >
        <h2 class="card-title">Fecha de Nacimiento<span class="required">*</span></h2>
                <input
                    type="date"
                    name="fechaNac"
                    id="fechaNac"
                    class="form-input"
                    required
                >



<h2 class="card-title">Número de Celular<span class="required">*</span></h2>

                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    class="form-input"
                    required
                />


<h2 class="card-title">Email<span class="required">*</span></h2>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-input"
                    required
                />


<h2 class="card-title">Sector/Barrio donde vive<span class="required">*</span></h2>

                <input
                    type="text"
                    name="dir"
                    id="dir"
                    class="form-input"
                    required
                />

    </section>

    <!-- Tarjeta: Mensaje de confirmación / agradecimiento -->
    <section class="card">
      <h2 class="thank-you-title">❤️Eres bienvenido aquí.</h2>
      <p class="card-paragraph">
        Tu apoyo es importante y nos encantaría que seas parte de este anhelo que viene del corazón de Dios
      </p>
    </section>
    
    <!-- Tarjeta: Opciones adicionales de servicio -->
    <section class="card">
      <h2 class="card-title">De qué manera te gustaría apoyar la obra en IAN Armenia? <span class="required">*</span></h2>
      <div class="option-group">
        <label class="option-item">
          <input type="checkbox" name="servicio_obra[]" id="Orando" value="Orando">
          <span>🙏 Orando — Quiero apoyar en oración e interceder por la obra, las personas y las necesidades de Armenia.</span>
        </label>
        <label class="option-item">
          <input type="checkbox" name="servicio_obra[]" id="Asistiendo" value="Asistiendo">
          <span>⛪ Asistiendo — Quiero participar presencialmente en las actividades, reuniones o iniciativas de la obra.</span>
        </label>
        <label class="option-item">
          <input type="checkbox" name="servicio_obra[]" id="Sirviendo" value="Sirviendo">
          <span>🤝 Sirviendo — Quiero poner mis dones, talentos, tiempo o capacidades al servicio de la obra.</span>
        </label>
        <label class="option-item">
          <input type="checkbox" name="servicio_obra[]" id="Ofrendando" value="Ofrendando">
          <span>💛 Ofrendando — Quiero conocer cómo puedo realizar un aporte económico para apoyar la obra.</span>
        </label>
        <label class="option-item">
          <input type="checkbox" name="servicio_obra[]" id="Apoyando" value="Apoyando">
          <span>🌎 Apoyando de otra manera — Tengo otra forma de contribuir y quiero contársela al equipo.</span>
        </label>
      </div>
    </section>

    <!-- Tarjeta: Pregunta abierta -->
    <section class="card">
      <h2 class="card-title">Cuéntanos brevemente cómo te gustaría participar o en qué área te gustaría servir.</h2>
      <input type="text" name="participar" id="participar" class="text-input" placeholder="Tu respuesta">
    </section>

    <!-- Tarjeta: Pregunta con selección única -->
    <section class="card">
      <h2 class="card-title">¿Te gustaría que nos comuniquemos contigo para darte más información? <span class="required">*</span></h2>
      <div class="option-group">
        <label class="option-item">
          <input type="radio" name="comunicar" value="SI" checked>
          <span>SI</span>
        </label>
        <label class="option-item">
          <input type="radio" name="comunicar" value="No">
          <span>No</span>
        </label>
      </div>
    </section>

    <!-- Tarjeta: Mensaje de confirmación / agradecimiento -->
    <section class="card">
      <h2 class="thank-you-title">¡Gracias por querer ser parte! ❤️</h2>
      <p class="card-paragraph">
        Cada oración, aporte, servicio y participación puede ser una manera de contribuir a lo que estamos construyendo en IAN Armenia.
      </p>
      <p class="card-paragraph">
        Hemos recibido tus datos y nuestro equipo se pondrá en contacto contigo para orientarte y contarte los próximos pasos.
      </p>
    </section>

    <!-- Tarjeta: Datos de contacto -->
    <section class="card">
      <h2 class="contact-title">Informacion de contactos</h2>
      
      <div class="contact-item">
        <strong>Contacto 1:</strong><br>
        Pr. Gabriel Mayorga<br>
        📱 WhatsApp: 0991-360372
      </div>

      <div class="contact-item">
        <strong>Contacto 2:</strong><br>
        Gino Recalde<br>
        📱 WhatsApp: 0987-800432
      </div>
    </section>
    <section class="card">
      <div class="consent-group">
                <input
                    type="checkbox"
                    id="consent"
                    class="form-checkbox"
                    required
                />
                <label for="consent" class="consent-label">
                    El USO DE SUS DATOS proporcionados en este formulario será manejado de forma confidencial y sólo para los fines relacionados con IAN Armenia, por favor indique su aceptación al uso de sus datos: <strong>(Marque la casilla)</strong>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="confirmar" name="confirmar" class="submit-btn">Enviar Información</button>
    </section>
  </main>
</form>
<script>
    $(document).ready(function() {
      $('.Select2').select2({
      width: '100%'
      });
    });
</script>
<script src="js/encuentro.js"></script>
</body>
</html>
