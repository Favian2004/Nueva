<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aviso de privacidad</title>
    <!-- Font Awesome para iconos (alternativa a los iconos personalizados) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/anuncio-negocio.css') }}">
    <!-- Para Android/Chrome -->
    <link rel="icon" href="{{ asset('img/template/terms.png') }}" type="image/png" sizes="192x192">

    <style>

      /* ===== CONTENIDO ===== */
.contenido{
    margin-left:10px;
    margin-right:230px;
    padding:0;
    background:#fff;
    min-height:100vh;
}

/* ===== COLUMNA DE ANUNCIOS (solo derecha) ===== */
.anuncio-der{
    position:fixed;
    top:10px;
    width:210px;
    display:flex;
    flex-direction:column;
    gap:15px;
    z-index:999;
    right:10px;
}

/* ===== TARJETAS ===== */
.ad-box{
    height:210px;
    border-radius:15px;
    overflow:hidden;
    background:#fff;
    box-shadow:0 4px 15px rgba(0,0,0,.15);
}

.ad-box img{
    width:100%;
     height:210px;
    object-fit:cover;
    cursor:zoom-in;
}

/* ===== BANNER INFERIOR ===== */
.banner-publicidad{
    margin-top:40px;
    margin-bottom:20px;
}

.banner-publicidad img{
    width:100%;
    height:140px;
    object-fit:cover;
    border-radius:15px;
}

/* ===== RESPONSIVE ===== */

/* Pantallas medianas (laptops 14"-15", ~1201px a 1600px):
   la columna se achica en vez de verse igual de grande que en
   un monitor de escritorio de 1920px. */
@media (min-width: 1101px) and (max-width: 1600px) {
    .anuncio-der {
        width: 180px;
    }

    .ad-box {
        height: 180px;
    }

    .ad-box img {
        height: 180px;
    }

    .contenido {
        margin-right: 200px;
    }
}

@media(max-width:1100px){

    .anuncio-der{
        display:none;
    }

    .contenido{
        margin-left:0;
        margin-right:0;
    }
}




/* ===== TITULO DE PUBLICIDAD ===== */

.ad-titulo{
    background:#fff;
    border-radius:12px;
    padding:15px 10px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.10);
}

.ad-titulo h5{
    margin:0;
    font-size:20px;
    font-weight:800;
    color:#333;
}

.linea-titulo{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    margin-top:5px;
}

.linea-titulo span{
    width:40px;
    height:2px;
    background:#f39c12;
}

.linea-titulo small{
    font-size:13px;
    color:#555;
    font-weight:600;
}

/* ===== MODAL DE ANUNCIO AMPLIADO ===== */
.modal-anuncio-overlay {
  display: none;
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.85);
  z-index: 9999;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.modal-anuncio-overlay.activo {
  display: flex;
}

.modal-anuncio-card {
  background: #fff;
  border-radius: 18px;
  max-width: 550px;
  width: 100%;
  overflow: hidden;
  text-align: center;
  animation: modalAnuncioAparece 0.2s ease-out;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
}

@keyframes modalAnuncioAparece {
  from { transform: scale(0.92); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}

.modal-anuncio-img-box {
  width: 100%;
  aspect-ratio: 1 / 1;
  background: #e5e0d8;
  overflow: hidden;
}

.modal-anuncio-img-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.modal-anuncio-body {
  padding: 18px 20px 22px;
}

.modal-anuncio-body h6 {
  font-weight: 800;
  color: #1a1a2e;
  margin: 0 0 4px;
  font-size: 15px;
}

.modal-anuncio-body p {
  font-size: 12.5px;
  color: #777;
  margin: 0 0 14px;
}

.modal-anuncio-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #6b1021;
  color: #fff;
  border: none;
  padding: 9px 18px;
  border-radius: 10px;
  font-size: 12.5px;
  font-weight: 700;
  text-decoration: none;
  margin: 3px;
}

.modal-anuncio-btn.btn-ubicacion {
  background: #fff;
  color: #6b1021;
  border: 1.5px solid #6b1021;
}

.modal-anuncio-cerrar {
  position: fixed;
  top: 18px;
  right: 22px;
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.15);
  border: 1.5px solid rgba(255, 255, 255, 0.3);
  color: #fff;
  font-size: 26px;
  line-height: 1;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.2s;
}

.modal-anuncio-cerrar:hover {
  background: rgba(255, 255, 255, 0.3);
  transform: rotate(90deg);
}

    </style>
</head>
  <body>

    <!-- MODAL: Ver anuncio en grande -->
    <div id="modalAnuncio" class="modal-anuncio-overlay">
      <button type="button" class="modal-anuncio-cerrar" onclick="cerrarModalAnuncio()">&times;</button>
      <div class="modal-anuncio-card">
        <div class="modal-anuncio-img-box">
          <img id="modalAnuncioImg" src="" alt="Anuncio">
        </div>
        <div class="modal-anuncio-body">
          <h6 id="modalAnuncioNombre"></h6>
          <p id="modalAnuncioEslogan"></p>
          <a href="#" id="modalAnuncioBotonLink" class="modal-anuncio-btn" style="display:none;" target="_blank">Visitar página</a>
          <a href="#" id="modalAnuncioBotonUbicacion" class="modal-anuncio-btn btn-ubicacion" style="display:none;" target="_blank">Cómo llegar</a>
        </div>
      </div>
    </div>

      <!-- ========================= -->
<!-- ANUNCIOS (solo columna derecha) -->
<!-- ========================= -->

    <!-- ========================= -->
    <!-- ANUNCIOS DERECHOS -->
    <!-- ========================= -->
    <div class="anuncio-der">

        <div class="ad-titulo">
            <h5>NEGOCIOS DESTACADOS</h5>
            <div class="linea-titulo">
                <span></span>
                <small>de tu municipio</small>
                <span></span>
            </div>
        </div>

        @forelse ($anunciosDerecha as $anuncio)
          @if ($anuncio->imagenes->count())
            <div class="ad-box">
              <div id="adRight{{ $anuncio->orden }}" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  @foreach ($anuncio->imagenes as $index => $img)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="6000">
                      <img src="{{ $img->imagen }}"
                        data-nombre="{{ $img->solicitud->nombre_negocio ?? '' }}"
                        data-eslogan="{{ $img->eslogan }}"
                        data-link="{{ $img->link_externo }}"
                        data-ubicacion="{{ $img->link_ubicacion }}">
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          @endif
        @empty
        @endforelse

    </div>

    <!-- CONTENIDO -->
<div class="contenido">

    <!--=====================================
    Header TOP (solo para escritorio)
======================================-->
<div class="header__top">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Social -->
        <div class="header__left justify-content-start">
            <ul class="d-flex list-unstyled mb-0">
                <li class="me-3"><a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                <li class="me-3"><a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a></li>
                <li class="me-3"><a href="https://twitter.com/" target="_blank"><i class="fab fa-twitter"></i></a></li>
                <li><a href="https://www.youtube.com/" target="_blank"><i class="fab fa-youtube"></i></a></li>
            </ul>
        </div>

        <!-- Contact & Language -->
        <div class="header__right d-flex align-items-center">
            <div class="me-3">
                <i class="icon-telephone"></i> Línea directa: <strong>2331014306</strong>
            </div>
            <div>
                <select class="form-select form-select-sm language-select">
                    <option value="es">Español</option>
                    <option value="en">Inglés</option>
                </select>
            </div>
        </div>
    </div>
</div>

    <!-- Barra de navegación Menu1-->
    <nav class="navbar navbar-expand-sm navbar-dark bg-custom">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="{{ asset('img/template/logo.png') }}" alt="Logo" width="80" height="80" class="d-inline-block align-text-center">
      <span class="brand-text">¡SINTECZATE!</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>



   <!-- Menu navar top -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
  <a class="nav-link" href="/">
    <i class="bi bi-house-door me-1"></i> Inicio
  </a>
</li>



<li class="nav-item">
  <a class="nav-link" href="/acceso">
    <i class="bi bi-person-circle me-1"></i> Acceso
  </a>
</li>


<li class="nav-item">
  <a class="nav-link" href="/acerca-de">
    <i class="bi bi-info-circle me-1"></i> Acerca de
  </a>
</li>

<li class="nav-item">
            <a class="nav-link" href="/servicio-cliente">
              <i class="fas fa-headset"></i> Servicio al cliente
            </a>
          </li>

      </ul>
    </div>
  </div>
</nav>

<style>
.legal-resumen{background:#fff7ef;border-left:5px solid #ff7a18;border-radius:12px;padding:16px 18px;margin:0 0 22px;font-size:16px;line-height:1.6;color:#4a2a10}
.legal-resumen strong.t{display:block;font-size:17px;color:#6b1021;margin-bottom:6px}
.legal-resumen ul{margin:6px 0 0;padding-left:20px}
.legal-indice{background:#fafafa;border:1px solid #eee;border-radius:12px;padding:14px 18px;margin:0 0 24px;font-size:15px}
.legal-indice b{display:block;margin-bottom:6px;color:#333}
.legal-indice ol{margin:0;padding-left:20px;columns:2;column-gap:28px}
.legal-indice a{color:#6b1021;text-decoration:none}
.legal-indice a:hover{text-decoration:underline}
@media(max-width:700px){.legal-indice ol{columns:1}}
.terminos-item[id]{scroll-margin-top:90px}
.terminos-item ul{margin:8px 0 0;padding-left:22px}
.terminos-item li{margin-bottom:5px}
.terminos-item p+p, .terminos-item p+ul, .terminos-item ul+p{margin-top:8px}
.legal-datos{width:100%;border-collapse:collapse;font-size:15px;margin-top:8px}
.legal-datos th,.legal-datos td{border:1px solid #eee;padding:8px 10px;text-align:left;vertical-align:top}
.legal-datos th{background:#fdf6ee;color:#6b1021}
.legal-aviso{background:#fdecee;border:1px solid #f4bcc4;border-radius:10px;padding:10px 14px;margin:14px 0;color:#7a1424;font-size:15px}
</style>
<section class="terminos-section">
<div class="container">
<div class="terminos-card">
<div class="terminos-header"><i class="bi bi-lock-fill"></i><h1>Aviso de Privacidad</h1><p>Última actualización: 18 de noviembre de 2026</p></div>
<div class="terminos-intro">En <strong>¡SINTECZATE!</strong> cuidamos tus datos personales. Este Aviso de Privacidad te explica qué datos pedimos, para qué los usamos, con quién los compartimos y cómo puedes ejercer tus derechos, conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares.</div>
<div class="legal-resumen"><strong class="t"><i class="bi bi-chat-square-text-fill"></i> En palabras sencillas</strong><ul>
<li>Guardamos tus datos <strong>solo para que funcione la página</strong>: tu cuenta, tus publicaciones, tus pagos de anuncios y tu verificación.</li>
<li><strong>No vendemos tus datos.</strong> Tu correo, contraseña, INE y selfie no los ve ningún otro usuario.</li>
<li>Tu nombre, tus publicaciones y tus calificaciones sí son públicos; tu teléfono lo ven quienes tienen cuenta y se interesan en ti.</li>
<li>Puedes pedir <strong>ver, corregir o borrar</strong> tus datos escribiendo a sinteczate.oficial@gmail.com.</li>
</ul></div>
<nav class="legal-indice"><b>Índice</b><ol><li><a href="#s1">Quién es el responsable de tus datos</a></li><li><a href="#s2">Qué datos personales recabamos</a></li><li><a href="#s3">Para qué usamos tus datos</a></li><li><a href="#s4">Qué ven los demás usuarios</a></li><li><a href="#s5">Con quién compartimos tus datos</a></li><li><a href="#s6">Tus derechos: acceso, rectificación, cancelación y oposición (ARCO)</a></li><li><a href="#s7">Cuánto tiempo guardamos tus datos</a></li><li><a href="#s8">Cómo protegemos tus datos</a></li><li><a href="#s9">Cookies y tecnologías similares</a></li><li><a href="#s10">Menores de edad</a></li><li><a href="#s11">Cambios a este aviso</a></li><li><a href="#s12">Si crees que no atendimos bien tus derechos</a></li></ol></nav>
<div class="terminos-item" id="s1">
<h4><i class="bi bi-person-badge"></i> 1. Quién es el responsable de tus datos</h4>
<p><strong>[NOMBRE COMPLETO DEL RESPONSABLE O RAZÓN SOCIAL]</strong>, con nombre comercial <strong>¡SINTECZATE!</strong>, con domicilio en <strong>[CALLE, NÚMERO Y COLONIA]</strong>, Zacapoaxtla, Puebla, México, C.P. <strong>[C.P.]</strong>, es responsable del uso y protección de tus datos personales, en términos de la Ley Federal de Protección de Datos Personales en Posesión de los Particulares (en adelante, "la Ley").</p>
<p><strong>Contacto para temas de privacidad:</strong> sinteczate.oficial@gmail.com · Tel./WhatsApp 233 144 2834.</p>
</div>
<div class="terminos-item" id="s2">
<h4><i class="bi bi-card-checklist"></i> 2. Qué datos personales recabamos</h4>
<table class="legal-datos">
<tr><th style="width:32%">Tipo</th><th>Datos</th></tr>
<tr><td>Cuenta y contacto</td><td>Nombre, correo electrónico, contraseña (se guarda <strong>cifrada</strong>), teléfono/WhatsApp, municipio y localidad, foto de perfil.</td></tr>
<tr><td>Inicio con Google</td><td>Nombre y correo electrónico que Google nos comparte con tu permiso. No recibimos tu contraseña de Google.</td></tr>
<tr><td>Verificación (opcional)</td><td>Foto de tu identificación oficial (INE) y una selfie.</td></tr>
<tr><td>Publicaciones y perfil laboral</td><td>Servicios y vacantes que publicas, fotos, descripciones, precios, datos de contacto, currículum (experiencia, estudios, habilidades) o archivo de currículum, mensajes de postulación.</td></tr>
<tr><td>Actividad en la Plataforma</td><td>Solicitudes de contratación, postulaciones, favoritos, calificaciones, comentarios, reportes, testimonios y notificaciones.</td></tr>
<tr><td>Anuncios de negocio</td><td>Nombre del negocio, eslogan, imagen, enlaces o ubicación del negocio, plan contratado y datos del pago (monto, fecha y estado). <strong>No guardamos los números de tu tarjeta.</strong></td></tr>
<tr><td>Datos técnicos</td><td>Dirección IP, tipo de navegador y dispositivo, y datos de sesión (cookies necesarias para mantener tu sesión iniciada).</td></tr>
</table>
<p>No pedimos datos sobre origen étnico, religión, afiliación política, salud u orientación sexual. Te pedimos <strong>no incluirlos</strong> en tus publicaciones.</p>
<div class="legal-aviso"><strong>Datos delicados:</strong> la foto de tu INE y tu selfie son datos sensibles por su carácter de identificación. Solo se piden si decides verificarte y los tratamos con medidas reforzadas y <strong>únicamente</strong> para validar tu identidad.</div>
</div>
<div class="terminos-item" id="s3">
<h4><i class="bi bi-bullseye"></i> 3. Para qué usamos tus datos</h4>
<p><strong>Finalidades necesarias</strong> (sin ellas no podemos darte el servicio):</p>
<ul>
<li>Crear y administrar tu cuenta; confirmar tu correo; permitirte iniciar sesión y recuperar tu contraseña.</li>
<li>Publicar tus servicios, vacantes y anuncios, y mostrarlos a otras personas.</li>
<li>Conectarte con otros usuarios: enviar y recibir solicitudes, postulaciones, mensajes y notificaciones.</li>
<li>Verificar tu identidad cuando lo solicites y mostrar la insignia "Verificado".</li>
<li>Procesar y confirmar el pago de anuncios y activarlos por los días contratados.</li>
<li>Revisar contenido (con apoyo de herramientas automáticas) y atender reportes, para mantener la Plataforma segura.</li>
<li>Prevenir fraudes, detectar abusos y cumplir obligaciones legales.</li>
</ul>
<p><strong>Finalidades adicionales</strong> (puedes decirnos que no, sin perder el servicio):</p>
<ul>
<li>Enviarte novedades, promociones o encuestas de ¡SINTECZATE!.</li>
<li>Generar estadísticas generales (sin tu nombre) para mejorar la Plataforma.</li>
<li>Mostrar tu testimonio, si tú lo escribes y autorizas.</li>
</ul>
<p>Si no quieres las finalidades adicionales, escríbenos a sinteczate.oficial@gmail.com con el asunto "No finalidades adicionales".</p>
</div>
<div class="terminos-item" id="s4">
<h4><i class="bi bi-eye"></i> 4. Qué ven los demás usuarios</h4>
<p>Para que la Plataforma sirva, <strong>parte de tu información es pública</strong> para quien visite el sitio, aunque no tenga cuenta:</p>
<ul>
<li>Lo que publicas en tus servicios, vacantes y anuncios (título, descripción, fotos, precio, ubicación general, categoría).</li>
<li>Tu nombre, tus calificaciones, comentarios y la insignia "Verificado".</li>
</ul>
<p>Tu <strong>teléfono/WhatsApp y currículum</strong> los ven los usuarios que tienen cuenta y se interesan en tu publicación, o a quienes tú envías una postulación. <strong>Tu correo, contraseña, INE, selfie y datos de pago nunca se muestran a otros usuarios.</strong></p>
<p>Antes de publicar, revisa qué datos estás poniendo; tú decides cuáles escribir en tus publicaciones.</p>
</div>
<div class="terminos-item" id="s5">
<h4><i class="bi bi-diagram-3"></i> 5. Con quién compartimos tus datos</h4>
<p><strong>No vendemos tus datos.</strong> Solo los compartimos con quienes nos ayudan a operar la Plataforma, y únicamente lo necesario:</p>
<table class="legal-datos">
<tr><th style="width:32%">Quién</th><th>Para qué</th></tr>
<tr><td>Mercado Pago</td><td>Procesar los pagos de anuncios. Ellos te piden sus propios datos de pago y tienen su propio aviso de privacidad.</td></tr>
<tr><td>Google</td><td>Permitir que inicies sesión con tu cuenta de Google (solo si eliges esa opción).</td></tr>
<tr><td>Proveedor de correo electrónico</td><td>Enviar los mensajes de confirmación, recuperación de contraseña y avisos.</td></tr>
<tr><td>Proveedores de inteligencia artificial (por ejemplo, OpenAI y Cloudflare)</td><td>Revisar automáticamente textos e imágenes para detectar contenido inapropiado, y, cuando lo usas, crear la imagen de tu anuncio. Se envía solo el contenido necesario para esa tarea.</td></tr>
<tr><td>Proveedor de alojamiento (hosting)</td><td>Guardar la información de la Plataforma en sus servidores.</td></tr>
<tr><td>Autoridades</td><td>Cuando una ley o una orden de autoridad competente lo exija.</td></tr>
</table>
<p>Algunos de estos proveedores pueden estar fuera de México. Al usar la Plataforma aceptas estas transferencias, que son necesarias para dar el servicio. Para cualquier otra transferencia te pediremos tu consentimiento.</p>
</div>
<div class="terminos-item" id="s6">
<h4><i class="bi bi-person-lock"></i> 6. Tus derechos: acceso, rectificación, cancelación y oposición (ARCO)</h4>
<p>Tienes derecho a:</p>
<ul>
<li><strong>Acceder</strong> a tus datos y saber cómo los usamos.</li>
<li><strong>Rectificarlos</strong> si están mal o incompletos.</li>
<li><strong>Cancelarlos</strong> (pedir que los borremos) cuando ya no sean necesarios.</li>
<li><strong>Oponerte</strong> a que los usemos para ciertos fines.</li>
<li><strong>Retirar tu consentimiento</strong> en cualquier momento (esto puede impedir que sigamos dando algunos servicios).</li>
</ul>
<p><strong>Cómo pedirlo:</strong> envía un correo a <strong>sinteczate.oficial@gmail.com</strong> con el asunto "Derechos ARCO" y escribe: tu nombre completo, el correo con el que te registraste, qué derecho quieres ejercer y una descripción clara de tu petición. Para proteger tu cuenta podremos pedirte que compruebes que eres tú. Te responderemos en un plazo máximo de <strong>20 días hábiles</strong> y, si procede, haremos el cambio en los 15 días hábiles siguientes.</p>
<p>Varios datos los puedes corregir tú mismo en <strong>Perfil</strong> dentro de tu cuenta.</p>
</div>
<div class="terminos-item" id="s7">
<h4><i class="bi bi-hourglass-split"></i> 7. Cuánto tiempo guardamos tus datos</h4>
<ul>
<li>Los datos de tu cuenta, mientras la tengas activa.</li>
<li>Si pides eliminar tu cuenta, borramos o dejamos anónimos tus datos, salvo los que debamos conservar por obligación legal o para resolver disputas o fraudes, y solo por el tiempo necesario.</li>
<li>Los documentos de verificación (INE y selfie) se conservan solo mientras sean necesarios para validar y mantener tu verificación, y se borran cuando lo pidas o cuando cierres tu cuenta.</li>
<li>Los registros de pagos de anuncios se conservan el tiempo que exijan las obligaciones fiscales y contables.</li>
</ul>
</div>
<div class="terminos-item" id="s8">
<h4><i class="bi bi-shield-lock"></i> 8. Cómo protegemos tus datos</h4>
<p>Usamos medidas razonables para cuidar tu información: contraseñas cifradas, conexión segura (HTTPS), acceso restringido a los documentos de verificación y a los datos de usuarios solo para el personal autorizado, y cierre automático de sesión por inactividad. Aun así, ningún sistema en internet es 100% seguro; <strong>cuida tu contraseña</strong> y no la compartas.</p>
<p>Si ocurre una vulneración que afecte seriamente tus derechos, te lo avisaremos por correo para que puedas tomar medidas.</p>
</div>
<div class="terminos-item" id="s9">
<h4><i class="bi bi-cookie"></i> 9. Cookies y tecnologías similares</h4>
<p>Usamos <strong>cookies necesarias</strong> para mantener tu sesión iniciada, proteger formularios contra ataques y recordar preferencias básicas. No usamos cookies de publicidad de terceros para seguirte por otras páginas. Puedes borrar o bloquear las cookies desde tu navegador, pero entonces algunas funciones (como iniciar sesión) podrían no funcionar.</p>
<p>Si en el futuro agregamos herramientas de estadísticas o publicidad, actualizaremos este aviso.</p>
</div>
<div class="terminos-item" id="s10">
<h4><i class="bi bi-person-hearts"></i> 10. Menores de edad</h4>
<p>La Plataforma está dirigida a personas de <strong>18 años o más</strong>. No recabamos intencionalmente datos de menores. Si descubrimos que una cuenta es de un menor sin autorización de su madre, padre o tutor, la cancelaremos y borraremos sus datos.</p>
</div>
<div class="terminos-item" id="s11">
<h4><i class="bi bi-arrow-repeat"></i> 11. Cambios a este aviso</h4>
<p>Podemos actualizar este aviso por cambios en la ley, en la Plataforma o en nuestros proveedores. Publicaremos la nueva versión en esta página con su fecha de actualización y, si el cambio es importante, te avisaremos por correo o dentro de la Plataforma.</p>
</div>
<div class="terminos-item" id="s12">
<h4><i class="bi bi-building-check"></i> 12. Si crees que no atendimos bien tus derechos</h4>
<p>Si consideras que tus derechos de protección de datos fueron vulnerados, puedes acudir a la autoridad en materia de protección de datos personales en posesión de particulares (actualmente la <strong>Secretaría Anticorrupción y Buen Gobierno</strong>) o a la que la ley indique en su momento. Antes, te invitamos a escribirnos para resolverlo directamente.</p>
<p><strong>Consentimiento:</strong> al marcar la casilla de aceptación al registrarte, o al usar la Plataforma, declaras que leíste este Aviso de Privacidad y que consientes el tratamiento de tus datos como aquí se explica. Para los datos sensibles (INE y selfie), tu consentimiento es expreso cuando tú mismo los subes para verificarte.</p>
</div>
<div class="terminos-footer"><a href="/terminos" class="btn-terminos" style="background:#fff;color:#6b1021;border:2px solid #6b1021;margin-right:8px">Ver Términos y Condiciones</a><a href="/acceso" class="btn-terminos">Volver al acceso</a></div>
</div>
</div>
</section>

<footer class="footer-pro mt-5">
  <div class="container py-5">

    <div class="row g-4">

      <!-- Marca -->
      <div class="col-md-4 text-center text-md-start">
        <h4 class="fw-bold text-white">¡SINTECZATE!</h4>
        <p class="text-light">
          Conectamos personas que ofrecen y buscan servicios de forma rápida y segura.
        </p>

        <!-- Redes -->
        <div class="mt-3">
          <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social"><i class="fab fa-twitter"></i></a>
        </div>
      </div>

      <!-- Enlaces -->
      <div class="col-md-4 text-center">
        <h5 class="text-white mb-3">Navegación</h5>
        <ul class="list-unstyled">
          <li><a href="/">Inicio</a></li>
          <li><a href="/acceso">Acceso</a></li>
          <li><a href="/acerca-de">Acerca de</a></li>
          <li><a href="/servicio-cliente">Servicio al cliente</a></li>
          <li><a href="/terminos">Términos y condiciones</a></li>
          <li><a href="/privacidad">Aviso de privacidad</a></li>
        </ul>
      </div>

      <!-- Contacto -->
      <div class="col-md-4 text-center text-md-end">
        <h5 class="text-white mb-3">Contacto</h5>
        <p><i class="bi bi-telephone"></i> 2331442834</p>
        <p><i class="bi bi-geo-alt"></i> Zacapoaxtla, Puebla</p>
        <p><i class="bi bi-envelope"></i> sinteczate.oficial@gmail.com</p>
      </div>

    </div>

    <!-- Línea -->
    <hr class="border-light mt-4">

    <!-- Copy -->
    <div class="text-center text-light small">
      © 2026 SINTECZATE | Todos los derechos reservados
    </div>

  </div>

       <!-- ========================= -->
        <!-- ANUNCIOS INFERIOR -->
        <!-- ========================= -->

     <div class="container my-4">
          @include('partials.anuncio-negocio')
        </div>

</footer>

</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script>
      // ===== Modal de anuncio ampliado (al tocar cualquier imagen de anuncio) =====
      document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modalAnuncio');
        const modalImg = document.getElementById('modalAnuncioImg');
        if (!modal || !modalImg) return;

        document.querySelectorAll('.ad-box img, .ad-box-mobile img').forEach(function (img) {
          img.addEventListener('click', function () {
            modalImg.src = this.src;

            const nombreEl = document.getElementById('modalAnuncioNombre');
            const nombre = this.dataset.nombre || '';
            nombreEl.textContent = nombre;
            nombreEl.style.display = nombre ? 'block' : 'none';

            const esloganEl = document.getElementById('modalAnuncioEslogan');
            const eslogan = this.dataset.eslogan || '';
            esloganEl.textContent = eslogan;
            esloganEl.style.display = eslogan ? 'block' : 'none';

            const botonLink = document.getElementById('modalAnuncioBotonLink');
            if (this.dataset.link) {
              botonLink.href = this.dataset.link;
              botonLink.style.display = 'inline-flex';
            } else {
              botonLink.style.display = 'none';
            }

            const botonUbicacion = document.getElementById('modalAnuncioBotonUbicacion');
            if (this.dataset.ubicacion) {
              botonUbicacion.href = this.dataset.ubicacion;
              botonUbicacion.style.display = 'inline-flex';
            } else {
              botonUbicacion.style.display = 'none';
            }

            modal.classList.add('activo');
          });
        });

        modal.addEventListener('click', function (e) {
          if (e.target === modal) {
            cerrarModalAnuncio();
          }
        });

        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') cerrarModalAnuncio();
        });
      });

      function cerrarModalAnuncio() {
        document.getElementById('modalAnuncio').classList.remove('activo');
      }
    </script>
  </body>
</html>
