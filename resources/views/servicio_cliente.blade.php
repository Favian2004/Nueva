<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Servicio al cliente</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Tus estilos -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/anuncio-negocio.css') }}">

  <link rel="icon" href="{{ asset('img/template/call.png') }}" type="image/png" sizes="192x192">

  <style>
    .nav-link.active { font-weight: bold; }
    .btn.bg-custom:hover { filter: brightness(90%); }
    .service-img { max-width: 100%; border-radius: 8px; margin-top: 20px; }
  </style>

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

/* ===== POR QUÉ CONFIAR ===== */
.confianza-section {
  background: #fdf6ee;
  padding: 40px 0;
}

.confianza-titulo {
  text-align: center;
  font-weight: 800;
  font-size: 26px;
  color: #1a1a2e;
  margin-bottom: 4px;
}

.confianza-subtitulo {
  text-align: center;
  color: #888;
  font-size: 14px;
  margin-bottom: 30px;
}

.confianza-card {
  background: #fff;
  border-radius: 14px;
  padding: 22px 16px;
  text-align: center;
  height: 100%;
  box-shadow: 0 4px 15px rgba(0,0,0,.06);
  border: 1px solid #f0f0f0;
  transition: 0.25s;
}

.confianza-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0,0,0,.10);
  border-color: #ffd8ae;
}

.confianza-icono {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  background: linear-gradient(135deg, #ff7a18, #ffb347);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  margin: 0 auto 12px;
}

.confianza-card h6 {
  font-weight: 700;
  font-size: 14px;
  color: #1a1a2e;
  margin-bottom: 6px;
}

.confianza-card p {
  font-size: 12px;
  color: #777;
  margin: 0;
  line-height: 1.5;
}

/* ===== MANUAL DE USUARIO (fácil de entender) ===== */
.manual-section { padding: 40px 0 30px; background:#fff; }
.mn-wrap { max-width: 1040px; margin: 0 auto; padding: 0 14px; }
.mn-lema { text-align:center; font-size:17px; color:#555; margin:0 auto 26px; max-width:620px; line-height:1.5; }

/* Banner de bienvenida */
.mn-hero { display:flex; align-items:center; gap:18px; background:linear-gradient(135deg,#6b1021,#b12d25); color:#fff; border-radius:18px; padding:22px 26px; margin-bottom:26px; box-shadow:0 8px 22px rgba(107,16,33,.22); }
.mn-hero-ico { width:64px; height:64px; min-width:64px; border-radius:50%; background:rgba(255,255,255,.18); display:flex; align-items:center; justify-content:center; font-size:30px; }
.mn-hero h3 { font-size:20px; font-weight:800; margin:0 0 6px; }
.mn-hero p { font-size:16px; line-height:1.55; margin:0; opacity:.95; }

/* Palabras fáciles */
.mn-palabras { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:34px; }
.mn-palabra { background:#fdf6ee; border:1.5px dashed #ffc98f; border-radius:14px; padding:14px 14px 12px; }
.mn-palabra b { display:block; color:#6b1021; font-size:16px; margin-bottom:4px; }
.mn-palabra span { font-size:14.5px; color:#555; line-height:1.45; }
.mn-palabra i { color:#ff7a18; margin-right:5px; }

/* Títulos de bloque */
.mn-bloque-t { font-size:22px; font-weight:800; color:#1a1a2e; text-align:center; margin:0 0 4px; }
.mn-bloque-s { text-align:center; color:#777; font-size:15.5px; margin:0 0 20px; }

/* Empezar: 4 pasos */
.mn-empezar { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:38px; position:relative; }
.mn-e { background:#fff; border:1px solid #f0e4d4; border-radius:16px; padding:20px 14px 16px; text-align:center; box-shadow:0 4px 14px rgba(0,0,0,.06); position:relative; }
.mn-e .n { position:absolute; top:-13px; left:50%; transform:translateX(-50%); width:30px; height:30px; border-radius:50%; background:#6b1021; color:#fff; font-weight:800; font-size:15px; display:flex; align-items:center; justify-content:center; border:3px solid #fff; }
.mn-e .ic { width:58px; height:58px; margin:6px auto 10px; border-radius:50%; background:linear-gradient(135deg,#ff7a18,#ffb347); color:#fff; font-size:26px; display:flex; align-items:center; justify-content:center; }
.mn-e h4 { font-size:17px; font-weight:800; color:#1a1a2e; margin:0 0 5px; }
.mn-e p { font-size:15px; color:#555; margin:0; line-height:1.45; }

/* Pestañas grandes */
.mn-tabs { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; margin:0 0 24px; padding:0; list-style:none; }
.mn-tabs .nav-link { width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:4px; text-align:center; background:#fff !important; color:#6b1021 !important; border:2px solid #ffd8ae; border-radius:16px; padding:12px 6px; font-weight:800; font-size:15px; line-height:1.2; transition:.2s; }
.mn-tabs .nav-link i { font-size:28px; color:#ff7a18; }
.mn-tabs .nav-link small { font-weight:600; font-size:12.5px; color:#888; }
.mn-tabs .nav-link:hover { border-color:#ff7a18; }
.mn-tabs .nav-link.active { background:linear-gradient(45deg,#ff7a18,#ffb347) !important; color:#fff !important; border-color:transparent; box-shadow:0 6px 16px rgba(255,122,24,.35); }
.mn-tabs .nav-link.active i, .mn-tabs .nav-link.active small { color:#fff; }

/* Pasos */
.mn-intro { background:#fff7ef; border-left:5px solid #ff7a18; border-radius:10px; padding:14px 16px; font-size:16.5px; color:#4a2a10; margin-bottom:20px; line-height:1.55; }
.mn-pasos { display:grid; grid-template-columns:repeat(2,1fr); gap:14px; }
.mn-paso { display:flex; gap:14px; background:#fff; border:1px solid #f0e4d4; border-radius:16px; padding:16px; box-shadow:0 3px 12px rgba(0,0,0,.05); }
.mn-paso .num { width:42px; height:42px; min-width:42px; border-radius:50%; background:#6b1021; color:#fff; font-weight:800; font-size:19px; display:flex; align-items:center; justify-content:center; }
.mn-paso h4 { font-size:17.5px; font-weight:800; color:#1a1a2e; margin:2px 0 6px; display:flex; align-items:center; gap:8px; }
.mn-paso h4 i { color:#ff7a18; font-size:20px; }
.mn-paso p { font-size:16px; color:#444; line-height:1.55; margin:0; }
.mn-paso p + p { margin-top:6px; }
.mn-paso ul { margin:6px 0 0; padding-left:20px; font-size:16px; color:#444; line-height:1.55; }
.mn-paso li { margin-bottom:3px; }
.mn-paso.ancho { grid-column:1 / -1; }

/* Consejos y avisos */
.mn-tip { display:flex; gap:12px; align-items:flex-start; border-radius:14px; padding:14px 16px; margin-top:16px; font-size:16px; line-height:1.5; }
.mn-tip i { font-size:24px; margin-top:1px; }
.mn-tip.ok { background:#eaf8ee; color:#1d5c32; border:1px solid #bfe6cb; }
.mn-tip.ojo { background:#fff4e5; color:#7a4300; border:1px solid #ffd9a3; }
.mn-tip.mal { background:#fdecee; color:#7a1424; border:1px solid #f4bcc4; }

/* Planes de anuncio */
.mn-planes { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin:6px 0 4px; }
.mn-plan { text-align:center; background:#fff; border:2px solid #ffd8ae; border-radius:16px; padding:18px 12px; }
.mn-plan.rec { border-color:#ff7a18; box-shadow:0 6px 18px rgba(255,122,24,.25); }
.mn-plan .t { font-weight:800; color:#6b1021; font-size:17px; }
.mn-plan .p { font-size:30px; font-weight:800; color:#ff7a18; line-height:1.15; margin:4px 0; }
.mn-plan .d { font-size:15.5px; color:#555; }

/* Preguntas */
.mn-faq { margin-top:38px; }
.mn-faq .accordion-item { border-radius:14px !important; border:1px solid #f0e4d4; margin-bottom:10px; overflow:hidden; }
.mn-faq .accordion-button { font-size:17px; font-weight:700; color:#1a1a2e; padding:16px 18px; gap:10px; }
.mn-faq .accordion-button i { color:#ff7a18; font-size:20px; }
.mn-faq .accordion-button:not(.collapsed) { background:#fff7ef; color:#6b1021; box-shadow:none; }
.mn-faq .accordion-body { font-size:16px; line-height:1.6; color:#444; }

/* Ayuda final */
.mn-ayuda { display:flex; align-items:center; gap:16px; background:#fdf6ee; border:2px solid #ffd8ae; border-radius:18px; padding:18px 22px; margin-top:30px; }
.mn-ayuda i { font-size:38px; color:#ff7a18; }
.mn-ayuda b { font-size:18px; color:#6b1021; display:block; margin-bottom:3px; }
.mn-ayuda span { font-size:16px; color:#555; line-height:1.5; }

@media (max-width: 991px) {
  .mn-palabras, .mn-empezar { grid-template-columns:repeat(2,1fr); }
  .mn-empezar { row-gap:24px; }
}
@media (max-width: 767px) {
  .mn-pasos { grid-template-columns:1fr; }
  .mn-planes { grid-template-columns:1fr; }
  .mn-tabs { grid-template-columns:repeat(2,1fr); }
  .mn-tabs .nav-link i { font-size:30px; }
}
@media (max-width: 576px) {
  .manual-section { padding:30px 0 20px; }
  .mn-wrap { padding:0 12px; }
  .mn-hero { flex-direction:column; text-align:center; padding:20px 16px; }
  .mn-hero h3 { font-size:19px; }
  .mn-palabras { grid-template-columns:1fr; gap:10px; }
  .mn-lema { font-size:16.5px; }
  .mn-paso { padding:14px 12px; gap:11px; }
  .mn-paso .num { width:38px; height:38px; min-width:38px; font-size:17px; }
  .mn-ayuda { flex-direction:column; text-align:center; }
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


/* ===== BOTÓN "¿POR QUÉ CONFIAR?" ===== */
.cf-barra { background: linear-gradient(#fff, #fdf6ee); padding: 14px 12px 4px; }
.cf-btn { display: flex; align-items: center; gap: 12px; width: 100%; max-width: 560px; margin: 0 auto; padding: 10px 14px 10px 10px; text-align: left;
  border-radius: 16px; border: 1.5px solid #f0d6c4; background: #fff; box-shadow: 0 6px 16px rgba(107,16,33,.10); -webkit-tap-highlight-color: transparent; transition: transform .15s; }
.cf-btn:active { transform: scale(.98); }
.cf-btn-ic { flex: 0 0 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: #fff;
  background: linear-gradient(135deg, #6b1021, #b12d25); box-shadow: 0 5px 12px rgba(107,16,33,.3); animation: cfLatido 2.8s ease-in-out infinite; }
@keyframes cfLatido { 0%,70%,100% { transform: scale(1); } 80% { transform: scale(1.12); } 90% { transform: scale(.97); } }
.cf-btn-tx { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
.cf-btn-tx strong { font-size: 15px; line-height: 1.2; color: #6b1021; font-weight: 800; }
.cf-btn-tx small { font-size: 12.5px; color: #8a7a74; line-height: 1.25; }
.cf-btn-fl { margin-left: auto; color: #d0a58c; font-size: 16px; }
.cf-modal { border: 0; border-radius: 22px; overflow: hidden; }
.cf-cab { display: flex; align-items: center; gap: 12px; padding: 16px 16px 14px; color: #fff; background: linear-gradient(135deg, #6b1021, #b12d25); }
.cf-cab-ic { flex: 0 0 46px; height: 46px; border-radius: 50%; background: rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; font-size: 23px; }
.cf-cab-tx h5 { margin: 0 0 2px; font-size: 17px; font-weight: 800; line-height: 1.2; }
.cf-cab-tx p { margin: 0; font-size: 13px; opacity: .9; line-height: 1.3; }
.cf-x { margin-left: auto; flex: 0 0 36px; height: 36px; border: 0; border-radius: 50%; background: rgba(255,255,255,.18); color: #fff; font-size: 16px; display: flex; align-items: center; justify-content: center; }
.cf-lista { padding: 14px; display: grid; gap: 10px; overflow-y: auto; background: #fdf6ee; }
.cf-item { display: flex; align-items: flex-start; gap: 12px; padding: 13px 14px; border-radius: 16px; background: #fff; border: 1px solid #f3e4d6; box-shadow: 0 3px 10px rgba(0,0,0,.05); }
.cf-ic { flex: 0 0 42px; height: 42px; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff; background: linear-gradient(135deg, #ff7a18, #ffb347); }
.cf-item h6 { margin: 0 0 3px; font-size: 15.5px; font-weight: 800; color: #1a1a2e; }
.cf-item p { margin: 0; font-size: 14px; color: #666; line-height: 1.45; }
@media (min-width: 768px) { .cf-dialog { max-width: 640px; } .cf-barra { padding-top: 18px; } }
@media (max-width: 575px) {
  .cf-dialog { margin: 0; align-items: flex-end; min-height: 100%; max-width: none; }
  .cf-modal { border-radius: 22px 22px 0 0; max-height: 88vh; }
  .modal.fade .cf-dialog { transform: translateY(40px); }
  .modal.show .cf-dialog { transform: none; }
}

/* ===== MANUAL: más bonito y directo en celular ===== */
.mn-hero { background: linear-gradient(135deg,#6b1021,#b12d25 70%,#d2531f); position: relative; overflow: hidden; }
.mn-hero::after { content: ""; position: absolute; right: -40px; top: -40px; width: 150px; height: 150px; border-radius: 50%; background: rgba(255,255,255,.08); }
.mn-tabs .nav-link > span { display: flex; flex-direction: column; align-items: center; gap: 2px; }
.mn-paso .num, .mn-e .n { box-shadow: 0 4px 10px rgba(107,16,33,.25); }
@media (max-width: 767px) {
  .manual-section { padding: 18px 0 20px; }
  .mn-wrap { display: flex; flex-direction: column; padding: 0 12px; }
  .manual-section .confianza-titulo { font-size: 23px; margin-bottom: 4px; order: 0; }
  .mn-lema { font-size: 15px; margin-bottom: 14px; order: 1; }
  .mn-accion { order: 2; }
  .mn-base { order: 3; margin-top: 8px; padding-top: 18px; border-top: 2px dashed #f0d6c4; }
  .mn-faq { order: 4; margin-top: 28px; }
  .mn-faq + .mn-faq { order: 5; margin-top: 20px; }
  .mn-ayuda { order: 6; }

  /* pestañas: 4 botones grandes, fáciles de tocar */
  .mn-bloque-t { font-size: 19px; }
  .mn-bloque-s { font-size: 14px; margin-bottom: 12px; }
  .mn-tabs { grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 14px; }
  .mn-tabs .nav-link { flex-direction: row; justify-content: flex-start; text-align: left; gap: 10px; padding: 10px 10px; font-size: 14px; border-radius: 14px; }
  .mn-tabs .nav-link i { font-size: 24px; flex: 0 0 auto; }
  .mn-tabs .nav-link > span { align-items: flex-start; }
  .mn-tabs .nav-link small { font-size: 11.5px; line-height: 1.2; }
  .mn-intro { font-size: 14.5px; padding: 11px 13px; margin-bottom: 14px; }
  .mn-pasos { gap: 10px; }
  .mn-paso { padding: 12px; gap: 10px; border-radius: 14px; }
  .mn-paso h4 { font-size: 16px; }
  .mn-paso p, .mn-paso ul { font-size: 14.5px; line-height: 1.5; }
  .mn-tip { font-size: 14.5px; padding: 12px 13px; }

  /* "Para empezar": cosas que se deslizan de lado */
  .mn-hero { padding: 16px 14px; gap: 10px; }
  .mn-hero-ico { width: 52px; height: 52px; min-width: 52px; font-size: 24px; }
  .mn-hero h3 { font-size: 17px; }
  .mn-hero p { font-size: 14.5px; }
  .mn-palabras, .mn-empezar { display: flex; overflow-x: auto; gap: 10px; margin: 0 -12px 20px; padding: 14px 12px 8px; scroll-snap-type: x mandatory; scrollbar-width: none; }
  .mn-palabras { padding-top: 2px; }
  .mn-palabras::-webkit-scrollbar, .mn-empezar::-webkit-scrollbar { display: none; }
  .mn-palabras > *, .mn-empezar > * { flex: 0 0 78%; scroll-snap-align: center; }
  .mn-palabra span { font-size: 14px; }
}
    </style>

</head>

<body>

  <!-- MODAL: ¿Por qué confiar? -->
  <div class="modal fade" id="modalConfianza" tabindex="-1" aria-labelledby="modalConfianzaTit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable cf-dialog">
      <div class="modal-content cf-modal">
        <div class="cf-cab">
          <span class="cf-cab-ic"><i class="bi bi-shield-fill-check"></i></span>
          <div class="cf-cab-tx">
            <h5 id="modalConfianzaTit">¿Por qué confiar en ¡SINTECZATE!?</h5>
            <p>Nos tomamos en serio la seguridad de nuestra comunidad</p>
          </div>
          <button type="button" class="cf-x" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="cf-lista">
          <div class="cf-item"><div class="cf-ic"><i class="bi bi-patch-check-fill"></i></div><div><h6>Identidad verificada</h6><p>Revisamos INE y selfie antes de darle la insignia de "Verificado" a cada usuario.</p></div></div>
          <div class="cf-item"><div class="cf-ic"><i class="bi bi-star-fill"></i></div><div><h6>Calificaciones reales</h6><p>Solo puede calificar quien de verdad contrató el servicio, con reseñas de la comunidad.</p></div></div>
          <div class="cf-item"><div class="cf-ic"><i class="bi bi-shield-check"></i></div><div><h6>Moderación activa</h6><p>Comentarios y reportes son revisados por un administrador para mantener todo en orden.</p></div></div>
          <div class="cf-item"><div class="cf-ic"><i class="bi bi-envelope-check"></i></div><div><h6>Todo por correo</h6><p>Confirmaciones de registro y recuperación de contraseña, directo a tu correo.</p></div></div>
          <div class="cf-item"><div class="cf-ic"><i class="bi bi-graph-up"></i></div><div><h6>Panel transparente</h6><p>Un equipo administrativo supervisa la plataforma con estadísticas en tiempo real.</p></div></div>
        </div>
      </div>
    </div>
  </div>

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

<!-- HEADER -->
<div class="header__top">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="header__left">
      <ul class="d-flex list-unstyled mb-0">
        <li class="me-3"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
        <li class="me-3"><a href="#"><i class="fab fa-instagram"></i></a></li>
        <li class="me-3"><a href="#"><i class="fab fa-twitter"></i></a></li>
        <li><a href="#"><i class="fab fa-youtube"></i></a></li>
      </ul>
    </div>
    <div class="header__right d-flex align-items-center">
      <div class="me-3">
        <i class="bi bi-telephone"></i> Línea directa: <strong>2331014306</strong>
      </div>
    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-sm navbar-dark bg-custom">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="{{ asset('img/template/logo.png') }}" width="75">
      <span class="brand-text">¡SINTECZATE!</span>
    </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/"><i class="bi bi-house-door me-1"></i> Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="/acceso"><i class="bi bi-person-circle me-1"></i> Acceso</a></li>
        <li class="nav-item"><a class="nav-link" href="/acerca-de"><i class="bi bi-info-circle me-1"></i> Acerca de</a></li>
        <li class="nav-item"><a class="nav-link active" href="/servicio-cliente"><i class="fas fa-headset me-1"></i> Servicio al cliente</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- BOTÓN: ¿POR QUÉ CONFIAR? (abre una ventana) -->
<div class="cf-barra">
  <button type="button" class="cf-btn" data-bs-toggle="modal" data-bs-target="#modalConfianza">
    <span class="cf-btn-ic"><i class="bi bi-shield-fill-check"></i></span>
    <span class="cf-btn-tx"><strong>¿Por qué confiar en ¡SINTECZATE!?</strong><small>Toca para ver cómo cuidamos a la comunidad</small></span>
    <i class="bi bi-chevron-right cf-btn-fl"></i>
  </button>
</div>

<!-- MANUAL DE USUARIO -->
<section class="manual-section" id="manual">
  <div class="mn-wrap">
    <h2 class="confianza-titulo"><i class="bi bi-journal-text"></i> Manual de usuario</h2>
    <p class="mn-lema">Aquí te explicamos, paso por paso y con palabras fáciles, <strong>todo lo que puedes hacer en ¡SINTECZATE!</strong></p>

    <div class="mn-base" id="mnBase">
    <!-- Qué es -->
    <div class="mn-hero">
      <div class="mn-hero-ico"><i class="bi bi-people-fill"></i></div>
      <div>
        <h3>¿Qué es ¡SINTECZATE!?</h3>
        <p>Es una página para la gente de <strong>Zacapoaxtla y sus comunidades</strong>. Aquí puedes <strong>ofrecer lo que sabes hacer</strong> (albañil, plomero, costurera, cocinera, mecánico...), <strong>encontrar a alguien que te ayude</strong>, <strong>buscar trabajo</strong> y hasta <strong>anunciar tu negocio</strong>. Todo es fácil y desde tu celular.</p>
      </div>
    </div>

    <!-- Palabras -->
    <div class="mn-palabras">
      <div class="mn-palabra"><b><i class="bi bi-tools"></i>Servicio</b><span>Lo que tú sabes hacer y quieres ofrecer. Por ejemplo: "Hago instalaciones eléctricas".</span></div>
      <div class="mn-palabra"><b><i class="bi bi-briefcase-fill"></i>Vacante</b><span>Un trabajo que alguien necesita. Por ejemplo: "Busco 2 ayudantes de albañil".</span></div>
      <div class="mn-palabra"><b><i class="bi bi-hand-index-thumb-fill"></i>Postularte</b><span>Decir: "Yo quiero ese trabajo". Mandas tu mensaje y esperas respuesta.</span></div>
      <div class="mn-palabra"><b><i class="bi bi-patch-check-fill" style="color:#1f9d55"></i>Verificado</b><span>Una palomita verde. Quiere decir que la página revisó que sí eres tú.</span></div>
    </div>

    <!-- Empezar -->
    <h3 class="mn-bloque-t">Para empezar: 4 pasos</h3>
    <p class="mn-bloque-s">Es gratis y se hace una sola vez</p>
    <div class="mn-empezar">
      <div class="mn-e"><span class="n">1</span><div class="ic"><i class="bi bi-box-arrow-in-right"></i></div><h4>Toca "Acceso"</h4><p>Está arriba en la página.</p></div>
      <div class="mn-e"><span class="n">2</span><div class="ic"><i class="bi bi-person-plus-fill"></i></div><h4>Crea tu cuenta</h4><p>Con tu correo, o con tu cuenta de Google.</p></div>
      <div class="mn-e"><span class="n">3</span><div class="ic"><i class="bi bi-envelope-check-fill"></i></div><h4>Confirma tu correo</h4><p>Te llega un mensaje. Ábrelo y toca el botón.</p></div>
      <div class="mn-e"><span class="n">4</span><div class="ic"><i class="bi bi-toggle-on"></i></div><h4>Elige tu modo</h4><p>Trabajador o Empleador. Puedes cambiar cuando quieras.</p></div>
    </div>

    <div class="mn-tip ojo mb-4" style="margin-top:-8px">
      <i class="bi bi-lightbulb-fill"></i>
      <div><strong>Si no te llega el correo:</strong> busca en la carpeta de <strong>"Spam"</strong> o <strong>"No deseados"</strong>. Si de plano no llega, en la pantalla que te aparece toca <strong>"Reenviar"</strong>.</div>
    </div>
    </div>

    <div class="mn-accion">
    <!-- Pestañas -->
    <h3 class="mn-bloque-t">¿Qué quieres hacer?</h3>
    <p class="mn-bloque-s">Toca una opción para ver cómo se hace</p>
    <ul class="nav nav-pills mn-tabs" id="manualTabs" role="tablist">
      <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#mnOfrecer" type="button"><i class="bi bi-tools"></i><span>Ofrecer mi trabajo<small>Modo Trabajador</small></span></button></li>
      <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#mnBuscar" type="button"><i class="bi bi-search-heart"></i><span>Buscar trabajo<small>Quiero ser contratado</small></span></button></li>
      <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#mnContratar" type="button"><i class="bi bi-briefcase-fill"></i><span>Contratar gente<small>Modo Empleador</small></span></button></li>
      <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#mnAnunciar" type="button"><i class="bi bi-megaphone-fill"></i><span>Anunciar mi negocio<small>Con pago</small></span></button></li>
    </ul>

    <div class="tab-content">

      <!-- ===== OFRECER MI TRABAJO ===== -->
      <div class="tab-pane fade show active" id="mnOfrecer">
        <div class="mn-intro"><strong>Ejemplo:</strong> sabes arreglar techos, cocinar o coser. Aquí publicas lo que haces y la gente te encuentra.</div>
        <div class="mn-pasos">
          <div class="mn-paso"><div class="num">1</div><div>
            <h4><i class="bi bi-toggle-on"></i>Pon el modo "Trabajador"</h4>
            <p>Entra a tu panel (tu página personal). Arriba o en el menú hay un interruptor con dos opciones. Toca <strong>TRABAJADOR</strong>.</p>
          </div></div>
          <div class="mn-paso"><div class="num">2</div><div>
            <h4><i class="bi bi-plus-circle-fill"></i>Publica tu servicio</h4>
            <p>Toca <strong>"Publicar empleo"</strong> y llena:</p>
            <ul><li>Cómo se llama tu trabajo</li><li>La categoría (tipo de trabajo)</li><li>Una descripción: qué haces</li><li>Cuánto cobras</li><li>Una foto de tu trabajo</li></ul>
          </div></div>
          <div class="mn-paso"><div class="num">3</div><div>
            <h4><i class="bi bi-patch-check-fill"></i>Hazte "Verificado"</h4>
            <p>Entra a <strong>Perfil</strong> y sube una foto de tu <strong>INE</strong> y una <strong>selfie</strong> (una foto de tu cara). La página las revisa y te pone la palomita. <strong>Con la palomita te tienen más confianza.</strong></p>
          </div></div>
          <div class="mn-paso"><div class="num">4</div><div>
            <h4><i class="bi bi-file-earmark-person-fill"></i>Agrega tu currículum</h4>
            <p>Es una hoja con tus datos y lo que sabes hacer. Puedes <strong>llenarlo aquí mismo</strong> o <strong>subir un archivo</strong> si ya tienes uno.</p>
          </div></div>
          <div class="mn-paso"><div class="num">5</div><div>
            <h4><i class="bi bi-inbox-fill"></i>Atiende a quien te busca</h4>
            <p>En <strong>"Solicitudes"</strong> ves quién quiere contratarte.</p>
            <p><strong>Antes de aceptar,</strong> háblale por teléfono o WhatsApp para ponerse de acuerdo: día, hora, lugar y precio. Después toca <strong>Aceptar</strong> o <strong>Rechazar</strong>.</p>
          </div></div>
          <div class="mn-paso"><div class="num">6</div><div>
            <h4><i class="bi bi-star-fill"></i>Recibe estrellas</h4>
            <p>Cuando terminas el trabajo, tu cliente te da de <strong>1 a 5 estrellas</strong> y puede escribir un comentario. Solo califica quien sí te contrató, así que son <strong>reales</strong>. Mientras más estrellas, más te buscan.</p>
          </div></div>
          <div class="mn-paso ancho"><div class="num"><i class="bi bi-gear-fill" style="font-size:18px"></i></div><div>
            <h4><i class="bi bi-pencil-square"></i>Cuida tus publicaciones</h4>
            <p>En <strong>"Mis empleos"</strong> puedes <strong>cambiar</strong> tus datos, <strong>pausar</strong> tu servicio (si no tienes tiempo y no quieres que te busquen por unos días) o <strong>borrarlo</strong>.</p>
            <p>En <strong>"Notificaciones"</strong> (la campanita) te avisamos cuando alguien te contrata o te escribe. En <strong>"Pronóstico"</strong> puedes ver qué trabajos se piden más.</p>
          </div></div>
        </div>
        <div class="mn-tip ok"><i class="bi bi-hand-thumbs-up-fill"></i><div><strong>Para que te contraten más:</strong> pon una foto clara, escribe bien lo que haces, contesta rápido y verifícate.</div></div>
      </div>

      <!-- ===== BUSCAR TRABAJO ===== -->
      <div class="tab-pane fade" id="mnBuscar">
        <div class="mn-intro"><strong>Ejemplo:</strong> no tienes trabajo y quieres que alguien te contrate. Aquí buscas las <strong>vacantes</strong> (trabajos que otras personas necesitan).</div>
        <div class="mn-pasos">
          <div class="mn-paso"><div class="num">1</div><div>
            <h4><i class="bi bi-search"></i>Busca en la página principal</h4>
            <p>En el inicio baja hasta <strong>"Trabajos Disponibles"</strong>. Escribe qué trabajo buscas, elige la categoría o el lugar, y toca <strong>"Buscar"</strong>.</p>
            <p>Para <strong>ver</strong> los trabajos <strong>no necesitas cuenta</strong>.</p>
          </div></div>
          <div class="mn-paso"><div class="num">2</div><div>
            <h4><i class="bi bi-eye-fill"></i>Abre el trabajo que te guste</h4>
            <p>Ahí ves qué piden, cuánto pagan, cuántos días dura y dónde es. Léelo con calma.</p>
          </div></div>
          <div class="mn-paso"><div class="num">3</div><div>
            <h4><i class="bi bi-hand-index-thumb-fill"></i>Toca "Postularme"</h4>
            <p>Para postularte <strong>sí necesitas tu cuenta</strong>. Escribe un mensajito corto: quién eres y por qué sabes hacer ese trabajo. Puedes agregar tu <strong>currículum</strong>.</p>
          </div></div>
          <div class="mn-paso"><div class="num">4</div><div>
            <h4><i class="bi bi-bell-fill"></i>Espera la respuesta</h4>
            <p>Si el que publicó quiere hablar contigo, te avisa en <strong>"Notificaciones"</strong>. Te puede decir: <strong>Entrevista</strong> (quiere conocerte), <strong>Contratado</strong> o <strong>Rechazado</strong>.</p>
          </div></div>
        </div>
        <div class="mn-tip ojo"><i class="bi bi-exclamation-triangle-fill"></i><div><strong>Ojo:</strong> si te piden dinero para darte el trabajo, <strong>no pagues</strong>. Mejor repórtalo (mira la parte de "Cuídate" más abajo).</div></div>
      </div>

      <!-- ===== CONTRATAR ===== -->
      <div class="tab-pane fade" id="mnContratar">
        <div class="mn-intro"><strong>Ejemplo:</strong> necesitas un plomero, una persona que te ayude en tu negocio o varios trabajadores. Aquí los encuentras.</div>
        <div class="mn-pasos">
          <div class="mn-paso"><div class="num">1</div><div>
            <h4><i class="bi bi-toggle-on"></i>Pon el modo "Empleador"</h4>
            <p>En tu panel, mueve el interruptor a <strong>EMPLEADOR</strong>. El menú cambia y te muestra lo que necesitas para contratar.</p>
          </div></div>
          <div class="mn-paso"><div class="num">2</div><div>
            <h4><i class="bi bi-search"></i>Busca a la persona</h4>
            <p>En el inicio, en <strong>"Servicios Disponibles"</strong>, elige la categoría y el lugar. También puedes usar <strong>"Buscar talento"</strong> en tu panel.</p>
            <p>Toca el <strong>corazón</strong> <i class="bi bi-heart-fill" style="color:#e0245e"></i> para guardar los que te gusten y verlos después.</p>
          </div></div>
          <div class="mn-paso"><div class="num">3</div><div>
            <h4><i class="bi bi-hand-thumbs-up-fill"></i>Mira y contrata</h4>
            <p>Abre el servicio. Ahí ves las <strong>fotos, el precio, las estrellas y los comentarios</strong> de otros clientes. Si te convence, toca <strong>"Contrátame"</strong> y le llega tu solicitud.</p>
          </div></div>
          <div class="mn-paso"><div class="num">4</div><div>
            <h4><i class="bi bi-telephone-fill"></i>Pónganse de acuerdo</h4>
            <p>Háblale por teléfono o WhatsApp. Confirmen <strong>día, hora, lugar y precio</strong> antes de empezar.</p>
          </div></div>
          <div class="mn-paso"><div class="num">5</div><div>
            <h4><i class="bi bi-plus-circle-fill"></i>Si necesitas varias personas, publica una vacante</h4>
            <p>Toca <strong>"Publicar vacante"</strong> y llena: qué trabajo es, cuántas personas necesitas, cuánto pagas, qué experiencia piden, qué día empieza, cuánto dura y tu teléfono. Se publica al momento.</p>
          </div></div>
          <div class="mn-paso"><div class="num">6</div><div>
            <h4><i class="bi bi-people-fill"></i>Revisa a los que se postulan</h4>
            <p>En <strong>"Postulantes"</strong> ves quién quiere el trabajo, su mensaje y su currículum. Toca <strong>Entrevista</strong>, <strong>Contratar</strong> o <strong>Rechazar</strong>.</p>
            <p><strong>Háblales antes de contratar</strong> para confirmar que sí pueden.</p>
          </div></div>
          <div class="mn-paso"><div class="num">7</div><div>
            <h4><i class="bi bi-folder-fill"></i>Cuida tus vacantes</h4>
            <p>En <strong>"Mis vacantes"</strong> puedes <strong>cambiarlas</strong>, <strong>cerrarlas</strong> cuando ya encontraste a la gente, <strong>abrirlas otra vez</strong> o <strong>borrarlas</strong>.</p>
          </div></div>
          <div class="mn-paso"><div class="num">8</div><div>
            <h4><i class="bi bi-star-fill"></i>Da tus estrellas</h4>
            <p>Cuando te hagan el trabajo, <strong>califícalo con estrellas</strong> y deja un comentario. Así ayudas a que otros sepan quién trabaja bien.</p>
          </div></div>
        </div>
      </div>

      <!-- ===== ANUNCIAR ===== -->
      <div class="tab-pane fade" id="mnAnunciar">
        <div class="mn-intro"><strong>Ejemplo:</strong> tienes una tienda, fonda, taller o negocio y quieres que más gente lo vea. Tu anuncio sale en la <strong>página principal</strong>, en los cuadros de publicidad.</div>
        <div class="mn-planes">
          <div class="mn-plan"><div class="t"><i class="bi bi-1-circle-fill"></i> Básico</div><div class="p">$29</div><div class="d">Dura <strong>15 días</strong></div></div>
          <div class="mn-plan rec"><div class="t"><i class="bi bi-star-fill"></i> Mensual</div><div class="p">$49</div><div class="d">Dura <strong>1 mes</strong></div></div>
          <div class="mn-plan"><div class="t"><i class="bi bi-trophy-fill"></i> Anual</div><div class="p">$490</div><div class="d">Dura <strong>1 año</strong></div></div>
        </div>
        <p class="text-center" style="font-size:14px;color:#888;margin-bottom:18px">Precios en pesos mexicanos.</p>
        <div class="mn-pasos">
          <div class="mn-paso"><div class="num">1</div><div>
            <h4><i class="bi bi-hand-index-thumb-fill"></i>Entra a "Anunciar"</h4>
            <p>Toca <strong>"Anunciar tu negocio"</strong> en la página. Ahí escoges tu plan.</p>
          </div></div>
          <div class="mn-paso"><div class="num">2</div><div>
            <h4><i class="bi bi-card-text"></i>Llena los datos</h4>
            <p>Nombre de tu negocio, una frase corta que lo describa, tu teléfono y tu imagen. Si no tienes imagen, la página te ayuda a <strong>crear una</strong>.</p>
          </div></div>
          <div class="mn-paso"><div class="num">3</div><div>
            <h4><i class="bi bi-credit-card-2-front-fill"></i>Paga seguro</h4>
            <p>El pago se hace con <strong>Mercado Pago</strong>. Puedes pagar con tarjeta u otras formas que ellos te muestren. <strong>Tus datos de tarjeta no los vemos nosotros.</strong></p>
          </div></div>
          <div class="mn-paso"><div class="num">4</div><div>
            <h4><i class="bi bi-megaphone-fill"></i>Tu anuncio sale</h4>
            <p>Cuando se confirma tu pago, revisamos tu anuncio y lo publicamos. <strong>Los días empiezan a contar desde que sale publicado.</strong></p>
          </div></div>
        </div>
        <div class="mn-tip ojo"><i class="bi bi-calendar-check-fill"></i><div><strong>Cuando se acaban tus días,</strong> tu anuncio se quita solito. Si quieres seguir, solo vuelve a pedir uno nuevo.</div></div>
      </div>

    </div>
    </div>

    <!-- CUÍDATE -->
    <div class="mn-faq">
      <h3 class="mn-bloque-t">Cuídate y cuida a los demás</h3>
      <p class="mn-bloque-s">Estas reglas te protegen a ti y a tu dinero</p>
      <div class="mn-pasos">
        <div class="mn-paso"><div class="num"><i class="bi bi-shield-check" style="font-size:20px"></i></div><div>
          <h4>Haz esto</h4>
          <ul>
            <li>Busca la palomita <strong>"Verificado"</strong>.</li>
            <li>Lee las <strong>estrellas y comentarios</strong>.</li>
            <li>Reúnete en un <strong>lugar con gente</strong>.</li>
            <li>Ponte de acuerdo en el <strong>precio antes</strong> de empezar.</li>
          </ul>
        </div></div>
        <div class="mn-paso"><div class="num" style="background:#b12d25"><i class="bi bi-x-octagon-fill" style="font-size:20px"></i></div><div>
          <h4>No hagas esto</h4>
          <ul>
            <li>No des tu <strong>contraseña</strong> a nadie. Nunca te la pedimos.</li>
            <li>No mandes dinero a alguien que <strong>no conoces</strong>.</li>
            <li>No pagues por que te den un trabajo.</li>
            <li>No compartas tu <strong>número de tarjeta</strong>.</li>
          </ul>
        </div></div>
        <div class="mn-paso ancho"><div class="num" style="background:#ff7a18"><i class="bi bi-flag-fill" style="font-size:19px"></i></div><div>
          <h4>¿Viste algo malo? Repórtalo</h4>
          <p>Si una publicación es falsa, te quiere engañar o dice cosas feas, toca el botón <strong>"Reportar"</strong> que sale en esa publicación. <strong>Una persona de ¡SINTECZATE! lo revisa</strong> y, si es cierto, la quita.</p>
        </div></div>
      </div>
    </div>

    <!-- PREGUNTAS -->
    <div class="mn-faq">
      <h3 class="mn-bloque-t">Dudas que todos tenemos</h3>
      <p class="mn-bloque-s">Toca la pregunta para ver la respuesta</p>
      <div class="accordion" id="mnPreguntas">

        <div class="accordion-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mq1"><i class="bi bi-cash-coin"></i> ¿Cuesta dinero usar la página?</button></h2>
          <div id="mq1" class="accordion-collapse collapse" data-bs-parent="#mnPreguntas"><div class="accordion-body">No. Crear tu cuenta, publicar tu servicio, buscar trabajo y contratar es <strong>gratis</strong>. Solo se paga si quieres <strong>anunciar tu negocio</strong> en la página principal.</div></div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mq2"><i class="bi bi-key-fill"></i> Se me olvidó mi contraseña</button></h2>
          <div id="mq2" class="accordion-collapse collapse" data-bs-parent="#mnPreguntas"><div class="accordion-body">En la pantalla de <strong>"Acceso"</strong> toca <strong>"¿Olvidaste tu contraseña?"</strong>. Escribe tu correo y te mandamos un mensaje con un botón para poner una contraseña nueva.</div></div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mq3"><i class="bi bi-door-open-fill"></i> La página me sacó sola</button></h2>
          <div id="mq3" class="accordion-collapse collapse" data-bs-parent="#mnPreguntas"><div class="accordion-body">Si pasas un buen rato sin tocar nada, la página cierra tu sesión para <strong>cuidar tu cuenta</strong>. No pasa nada: entra otra vez con tu correo y contraseña.</div></div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mq4"><i class="bi bi-person-lines-fill"></i> ¿Puedo ser trabajador y empleador a la vez?</button></h2>
          <div id="mq4" class="accordion-collapse collapse" data-bs-parent="#mnPreguntas"><div class="accordion-body"><strong>Sí.</strong> Con una sola cuenta puedes ofrecer tu trabajo y también contratar a otros. Solo mueve el interruptor <strong>Trabajador / Empleador</strong>.</div></div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mq5"><i class="bi bi-pencil-fill"></i> Me equivoqué en lo que publiqué</button></h2>
          <div id="mq5" class="accordion-collapse collapse" data-bs-parent="#mnPreguntas"><div class="accordion-body">No te preocupes, se puede arreglar. Entra a <strong>"Mis empleos"</strong> (si es un servicio) o a <strong>"Mis vacantes"</strong> (si es un trabajo) y toca <strong>Editar</strong>. También puedes pausarlo o borrarlo.</div></div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#mq6"><i class="bi bi-chat-heart-fill"></i> ¿Puedo contar mi experiencia?</button></h2>
          <div id="mq6" class="accordion-collapse collapse" data-bs-parent="#mnPreguntas"><div class="accordion-body">¡Claro! Si la página te ayudó, escribe tu <strong>testimonio</strong> desde tu panel. Así otras personas se animan a usarla.</div></div>
        </div>

      </div>
    </div>

    <!-- AYUDA -->
    <div class="mn-ayuda">
      <i class="bi bi-chat-dots-fill"></i>
      <div>
        <b>¿Sigues con dudas? Pregúntanos.</b>
        <span>Toca la burbuja <strong>"¿Necesitas ayuda? ¡Háblame!"</strong> que aparece en la página, o escríbenos en el formulario de aquí abajo.</span>
      </div>
    </div>

  </div>
</section>

<!-- SERVICIO AL CLIENTE -->
<section class="container my-5">
  <div class="row g-4">

    <!-- FORMULARIO -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-custom text-white">
          <h5 class="mb-0"><i class="fas fa-headset me-2"></i> Servicio al Cliente</h5>
        </div>
        <div class="card-body">
          <form>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-user me-1"></i> Nombre</label>
              <input type="text" class="form-control" placeholder="Tu nombre completo">
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-envelope me-1"></i> Correo</label>
              <input type="email" class="form-control" placeholder="ejemplo@correo.com">
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-comment-dots me-1"></i> Mensaje</label>
              <textarea class="form-control" rows="4" placeholder="Escribe tu consulta"></textarea>
            </div>
            <button class="btn bg-custom text-white w-100">
              <i class="fas fa-paper-plane me-1"></i> Enviar
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- FAQ + IMAGEN ABAJO -->
    <div class="col-md-6">
      <div class="card shadow-sm mb-3">
        <div class="card-header bg-custom text-white">
          <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i> Preguntas Frecuentes</h5>
        </div>
        <div class="card-body">
          <div class="accordion" id="faq">
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#f1">
                  ¿Cómo recuperar mi contraseña?
                </button>
              </h2>
              <div id="f1" class="accordion-collapse collapse show">
                <div class="accordion-body">
                  Usa la opción <strong>"Olvidé mi contraseña"</strong> en la página de acceso.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f2">
                  ¿Dónde ver mis documentos?
                </button>
              </h2>
              <div id="f2" class="accordion-collapse collapse">
                <div class="accordion-body">
                  Accede a la sección <strong>"Gestión de archivos"</strong> desde tu cuenta.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f3">
                  ¿Cómo contactar soporte técnico?
                </button>
              </h2>
              <div id="f3" class="accordion-collapse collapse">
                <div class="accordion-body">
                  Puedes escribirnos desde el formulario o llamar a la línea directa <strong>2331014306</strong>.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f4">
                  ¿Qué horarios de atención tienen?
                </button>
              </h2>
              <div id="f4" class="accordion-collapse collapse">
                <div class="accordion-body">
                  Nuestro horario de atención es de <strong>9:00 AM a 6:00 PM</strong>, de lunes a viernes.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>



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
          © 2026 ¡SINTECZATE! | Todos los derechos reservados
        </div>

      </div>

      <div class="container my-4">
        @include('partials.anuncio-negocio')
      </div>

    </footer>

  </div>


<!-- SCRIPT ACTIVO AUTOMÁTICO -->
<script>
  const current = window.location.pathname.split("/").pop();
  document.querySelectorAll(".nav-link").forEach(link => {
    if (link.getAttribute("href") === current) {
      link.classList.add("active");
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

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
