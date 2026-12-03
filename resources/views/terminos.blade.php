<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Términos y condiciones</title>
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
<div class="terminos-header"><i class="bi bi-shield-check"></i><h1>Términos y Condiciones</h1><p>Última actualización: 18 de noviembre de 2026</p></div>
<div class="terminos-intro">Bienvenido a <strong>¡SINTECZATE!</strong>. Estos Términos y Condiciones son el contrato entre tú y nosotros por usar la Plataforma. Léelos con calma: explican tus derechos, tus responsabilidades y las nuestras.</div>
<div class="legal-resumen"><strong class="t"><i class="bi bi-chat-square-text-fill"></i> En palabras sencillas</strong><ul>
<li>¡SINTECZATE! <strong>junta a las personas</strong>; los acuerdos y pagos de trabajo son entre ustedes.</li>
<li>Debes ser <strong>mayor de 18 años</strong> y dar <strong>datos verdaderos</strong>.</li>
<li>No publiques mentiras, no pidas dinero por dar trabajo y trata bien a los demás.</li>
<li>Los <strong>anuncios de negocio</strong> se pagan con Mercado Pago y se quitan solos cuando se acaban los días.</li>
<li>Podemos quitar contenido o cerrar cuentas que no cumplan las reglas.</li>
</ul></div>
<nav class="legal-indice"><b>Índice</b><ol><li><a href="#s1">Quiénes somos y qué es la plataforma</a></li><li><a href="#s2">Aceptación de estos términos</a></li><li><a href="#s3">Cuenta y registro</a></li><li><a href="#s4">Verificación de identidad (insignia "Verificado")</a></li><li><a href="#s5">Lo que publicas (servicios, vacantes, comentarios)</a></li><li><a href="#s6">Acuerdos entre usuarios (contratar y postularse)</a></li><li><a href="#s7">Calificaciones, comentarios y reportes</a></li><li><a href="#s8">Anuncios de negocios (de pago)</a></li><li><a href="#s9">Conductas prohibidas</a></li><li><a href="#s10">Suspensión y cancelación de cuentas</a></li><li><a href="#s11">Propiedad intelectual</a></li><li><a href="#s12">Limitación de responsabilidad</a></li><li><a href="#s13">Privacidad y datos personales</a></li><li><a href="#s14">Cambios a estos términos</a></li><li><a href="#s15">Ley aplicable y contacto</a></li></ol></nav>
<div class="terminos-item" id="s1">
<h4><i class="bi bi-info-circle"></i> 1. Quiénes somos y qué es la plataforma</h4>
<p>La plataforma ¡SINTECZATE! (en adelante "la Plataforma"), disponible en <strong>sinteczate.com</strong>, es operada por <strong>[NOMBRE COMPLETO DEL RESPONSABLE O RAZÓN SOCIAL]</strong>, con nombre comercial <strong>¡SINTECZATE!</strong>, con domicilio en <strong>[CALLE, NÚMERO Y COLONIA]</strong>, Zacapoaxtla, Puebla, México, C.P. <strong>[C.P.]</strong> (en adelante "SINTECZATE", "nosotros").</p>
<p>La Plataforma es un <strong>espacio en internet donde las personas se encuentran</strong>: quienes ofrecen un servicio, quienes publican una vacante, quienes buscan trabajo o contratar, y los negocios que quieren anunciarse.</p>
<p><strong>SINTECZATE solo pone en contacto a las personas.</strong> No es empleador, agencia de colocación, contratista ni representante de ningún usuario, y no es parte de los acuerdos que los usuarios hagan entre sí.</p>
</div>
<div class="terminos-item" id="s2">
<h4><i class="bi bi-check2-square"></i> 2. Aceptación de estos términos</h4>
<p>Al crear una cuenta, marcar la casilla de aceptación o usar la Plataforma, declaras que leíste y aceptas estos Términos y Condiciones y el <a href="/privacidad">Aviso de Privacidad</a>. Si no estás de acuerdo, no uses la Plataforma.</p>
<p>Guardamos la fecha y hora en que aceptaste, como constancia.</p>
</div>
<div class="terminos-item" id="s3">
<h4><i class="bi bi-person-circle"></i> 3. Cuenta y registro</h4>
<ul>
<li>Debes tener <strong>18 años cumplidos</strong> (o contar con la autorización de tu madre, padre o tutor, quien será responsable). Las vacantes y servicios para menores de edad no están permitidos.</li>
<li>Puedes registrarte con tu correo electrónico o con tu cuenta de Google. Debes <strong>confirmar tu correo</strong> para usar tu cuenta.</li>
<li>Los datos que des deben ser <strong>verdaderos y estar actualizados</strong>. Está prohibido hacerte pasar por otra persona.</li>
<li>Tu cuenta es <strong>personal</strong>. Tú eres responsable de tu contraseña y de todo lo que se haga desde tu cuenta. Nunca te pediremos tu contraseña. Si crees que alguien entró a tu cuenta, avísanos de inmediato.</li>
<li>Con una misma cuenta puedes usar el modo Trabajador y el modo Empleador.</li>
<li>Por seguridad, la sesión se cierra sola después de un tiempo sin actividad.</li>
</ul>
</div>
<div class="terminos-item" id="s4">
<h4><i class="bi bi-patch-check-fill"></i> 4. Verificación de identidad (insignia "Verificado")</h4>
<p>De forma voluntaria puedes subir una foto de tu identificación oficial (INE) y una selfie. Las revisamos de forma manual y, si coinciden, mostramos junto a tu nombre la insignia <strong>"Verificado"</strong>.</p>
<ul>
<li>La insignia solo significa que <strong>revisamos que la persona de la foto y del documento parecen ser la misma</strong>. No es una carta de recomendación ni garantiza la calidad, honestidad o capacidad de la persona.</li>
<li>Podemos quitar la insignia si descubrimos que los documentos eran falsos o si la persona incumple estos términos.</li>
<li>Estos documentos se tratan como se explica en el <a href="/privacidad">Aviso de Privacidad</a> y <strong>no se muestran a otros usuarios</strong>.</li>
</ul>
</div>
<div class="terminos-item" id="s5">
<h4><i class="bi bi-megaphone"></i> 5. Lo que publicas (servicios, vacantes, comentarios)</h4>
<p>Eres <strong>el único responsable</strong> de lo que publicas: textos, fotos, precios, datos de contacto y currículum. Al publicar, nos das permiso gratuito para mostrarlo en la Plataforma y en sus herramientas (por ejemplo, en la página de inicio o en resultados de búsqueda) mientras esté publicado.</p>
<p><strong>Está prohibido publicar:</strong></p>
<ul>
<li>Información falsa, engañosa o que prometa ganancias o trabajos "seguros" para pedir dinero.</li>
<li>Ofertas que pidan <strong>pagos por adelantado</strong> a cambio de un empleo.</li>
<li>Contenido sexual, violento, discriminatorio, ofensivo o que incite al odio.</li>
<li>Servicios o trabajos ilegales, de riesgo para la vida, trata de personas, o que involucren a menores de edad.</li>
<li>Fotos o datos de otras personas sin su permiso, o contenido que no es tuyo (derechos de autor y marcas).</li>
<li>Spam, publicidad repetida, o intentos de dañar o engañar a otros usuarios o a la Plataforma.</li>
</ul>
<p>Revisamos el contenido con ayuda de herramientas automáticas y de personas. Podemos <strong>rechazar, ocultar o borrar</strong> cualquier publicación, comentario o imagen que incumpla estas reglas, sin aviso previo.</p>
</div>
<div class="terminos-item" id="s6">
<h4><i class="bi bi-handshake"></i> 6. Acuerdos entre usuarios (contratar y postularse)</h4>
<ul>
<li>Cuando un usuario contrata un servicio o se postula a una vacante, el acuerdo (trabajo, horario, lugar, precio, forma de pago, seguridad social, etc.) es <strong>solo entre esas personas</strong>. SINTECZATE no interviene y <strong>no garantiza</strong> que el trabajo se haga, se pague o salga bien.</li>
<li>La Plataforma <strong>no cobra ni retiene</strong> los pagos entre usuarios. Cada quien decide cómo pagarse; hazlo con precaución.</li>
<li>Cualquier relación laboral que surja entre usuarios es responsabilidad exclusiva de ellos, incluyendo sus obligaciones legales (por ejemplo, laborales, fiscales y de seguridad social).</li>
<li><strong>Recomendaciones:</strong> ponte de acuerdo por escrito (aunque sea por mensaje), reúnete en lugares públicos, no mandes dinero a desconocidos y revisa calificaciones y la insignia "Verificado".</li>
</ul>
</div>
<div class="terminos-item" id="s7">
<h4><i class="bi bi-star-half"></i> 7. Calificaciones, comentarios y reportes</h4>
<ul>
<li>Solo pueden calificar quienes tuvieron una contratación con el servicio. Las calificaciones y comentarios deben ser <strong>honestos y respetuosos</strong>; está prohibido insultar, amenazar o difamar.</li>
<li>Puedes <strong>reportar</strong> publicaciones o usuarios con el botón "Reportar". Un administrador revisa el reporte y puede quitar el contenido o suspender la cuenta. Los reportes falsos o hechos de mala fe también pueden ser sancionados.</li>
<li>SINTECZATE no está obligado a revisar todo el contenido antes de que se publique y <strong>no responde por lo que digan o hagan los usuarios</strong>, pero actuará cuando se le avise de un problema.</li>
</ul>
</div>
<div class="terminos-item" id="s8">
<h4><i class="bi bi-shop"></i> 8. Anuncios de negocios (de pago)</h4>
<p>Los negocios pueden pedir que su anuncio aparezca en los espacios de publicidad de la Plataforma.</p>
<ul>
<li><strong>Planes y precios:</strong> los vigentes son los que se muestran en la página "Anunciar". A la fecha de estos términos: Básico $29 MXN (15 días), Mensual $49 MXN (1 mes) y Anual $490 MXN (1 año). Podemos cambiar los precios hacia el futuro; el cambio no afecta a los anuncios ya pagados.</li>
<li><strong>Pago:</strong> se procesa con <strong>Mercado Pago</strong>. SINTECZATE no recibe ni guarda los números de tu tarjeta. Mercado Pago tiene sus propios términos y avisos de privacidad.</li>
<li><strong>Revisión y publicación:</strong> el anuncio se revisa antes de publicarse. Podemos rechazarlo si incumple estos términos (por ejemplo, contenido ofensivo, engañoso o ilegal). Los días de vigencia empiezan a contar <strong>desde que el anuncio queda publicado</strong>.</li>
<li><strong>Vencimiento:</strong> al terminar los días contratados, el anuncio <strong>se retira automáticamente</strong>. Para continuar, hay que contratar uno nuevo.</li>
<li><strong>Imagen del anuncio:</strong> el negocio es responsable de que su imagen y textos sean suyos y verdaderos. Si usas la herramienta que crea imágenes con inteligencia artificial, debes revisar el resultado antes de aceptarlo.</li>
<li><strong>Reembolsos:</strong> <strong>[DEFINE TU POLÍTICA: por ejemplo, "Si tu anuncio es rechazado por nosotros o no pudimos publicarlo, se te devuelve el pago completo. Una vez publicado, el pago no es reembolsable."]</strong> Para aclaraciones, escríbenos a sinteczate.oficial@gmail.com.</li>
<li>Un anuncio pagado <strong>no garantiza</strong> un número de visitas, clientes o ventas.</li>
</ul>
</div>
<div class="terminos-item" id="s9">
<h4><i class="bi bi-slash-circle"></i> 9. Conductas prohibidas</h4>
<ul>
<li>Intentar entrar a cuentas ajenas, o a partes del sistema que no te corresponden.</li>
<li>Usar programas automáticos para copiar datos de la Plataforma, saturarla o dañarla.</li>
<li>Recopilar los datos de contacto de otros usuarios para enviar publicidad o para fines distintos a contratar o ser contratado.</li>
<li>Usar la Plataforma para estafar, acosar o molestar a otras personas.</li>
<li>Crear varias cuentas para evitar una suspensión.</li>
</ul>
</div>
<div class="terminos-item" id="s10">
<h4><i class="bi bi-person-x"></i> 10. Suspensión y cancelación de cuentas</h4>
<p>Podemos <strong>suspender o cancelar de forma definitiva</strong> una cuenta, y quitar su contenido, si incumple estos términos, si hay reportes comprobados, si se detectan datos falsos o si hay riesgo para otros usuarios. Cuando sea posible, te avisaremos por correo.</p>
<p>Tú también puedes dejar de usar la Plataforma y pedir que se elimine tu cuenta, escribiendo a sinteczate.oficial@gmail.com (ver el <a href="/privacidad">Aviso de Privacidad</a>). Un anuncio de pago no se reembolsa por cancelación voluntaria de la cuenta, salvo lo dicho en la sección de anuncios.</p>
</div>
<div class="terminos-item" id="s11">
<h4><i class="bi bi-c-circle"></i> 11. Propiedad intelectual</h4>
<p>El nombre ¡SINTECZATE!, su logotipo, diseño, textos propios y código son de su responsable y no se pueden copiar ni usar sin permiso por escrito. El contenido que publicas sigue siendo tuyo; tú respondes de que tienes derecho a usarlo.</p>
</div>
<div class="terminos-item" id="s12">
<h4><i class="bi bi-shield-exclamation"></i> 12. Limitación de responsabilidad</h4>
<p>La Plataforma se ofrece "tal como está". Hacemos lo posible por mantenerla disponible y segura, pero no garantizamos que funcione sin interrupciones o errores. En la medida que la ley lo permite:</p>
<ul>
<li>SINTECZATE <strong>no se hace responsable</strong> de los daños, pérdidas, engaños, trabajos mal hechos, falta de pago o accidentes que ocurran entre usuarios, ni de la veracidad de lo que publiquen.</li>
<li>No respondemos por fallas de servicios de terceros (internet, correo, Mercado Pago, Google, etc.).</li>
<li>Nada de lo anterior limita los derechos que la ley te da y que no se pueden renunciar.</li>
</ul>
</div>
<div class="terminos-item" id="s13">
<h4><i class="bi bi-lock"></i> 13. Privacidad y datos personales</h4>
<p>El tratamiento de tus datos personales se explica en nuestro <a href="/privacidad"><strong>Aviso de Privacidad</strong></a>, que forma parte de estos términos.</p>
</div>
<div class="terminos-item" id="s14">
<h4><i class="bi bi-arrow-repeat"></i> 14. Cambios a estos términos</h4>
<p>Podemos modificar estos términos. Cuando el cambio sea importante, lo avisaremos en la Plataforma o por correo. La fecha de "Última actualización" siempre estará arriba. Si sigues usando la Plataforma después del cambio, se entiende que lo aceptas; si no estás de acuerdo, puedes dejar de usarla y pedir que se cierre tu cuenta.</p>
</div>
<div class="terminos-item" id="s15">
<h4><i class="bi bi-bank"></i> 15. Ley aplicable y contacto</h4>
<p>Estos términos se rigen por las leyes de los Estados Unidos Mexicanos. Para cualquier controversia, las partes se someten a los tribunales competentes de <strong>Zacapoaxtla, Puebla</strong>, sin perjuicio de los derechos que la ley te dé como consumidor.</p>
<p><strong>Contacto:</strong> sinteczate.oficial@gmail.com · Tel./WhatsApp 233 144 2834 · Zacapoaxtla, Puebla.</p>
</div>
<div class="terminos-footer"><a href="/privacidad" class="btn-terminos" style="background:#fff;color:#6b1021;border:2px solid #6b1021;margin-right:8px">Ver Aviso de Privacidad</a><a href="/acceso" class="btn-terminos">Aceptar y continuar</a></div>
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
