<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inicio</title>
  <meta name="description" content="¡SINTECZATE! Plataforma de servicios y empleos en Zacapoaxtla, Puebla.
  Ofrece tus servicios, encuentra profesionales o publica oportunidades de trabajo y conecta con personas de tu comunidad.">
  <!-- Font Awesome para iconos (alternativa a los iconos personalizados) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!-- Estilos de bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Estilos propios -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/anuncio-negocio.css') }}">
  <!-- Para Android/Chrome -->
  <link rel="icon" href="{{ asset('img/template/logo.png') }}" type="image/png" sizes="192x192">
  <!-- jQuery (OBLIGATORIO antes de tu JS) -->


  <style>
    /* ===== TARJETAS DE "SERVICIOS DISPONIBLES" (mismo diseño que el dashboard del usuario) =====
       Van aquí, junto a la página, para no depender de que style.css esté al día.
       Todo está limitado a #listProducts (servicios); las vacantes no se tocan. */
    :root { --tc-vino:#8a1232; --tc-vino-osc:#6a0d26; --tc-precio:#a10f33; }

    #listProducts .products-grid .product { position:relative; display:flex; flex-direction:column; overflow:hidden; border-radius:18px; background:#fff;
      box-shadow:0 6px 18px rgba(0,0,0,.08); transition:transform .2s, box-shadow .2s; cursor:pointer; }
    #listProducts .products-grid .product:hover { transform:translateY(-4px); box-shadow:0 14px 28px rgba(110,12,38,.18); }
    #listProducts .tc-foto { position:relative; flex:0 0 auto; height:170px; overflow:hidden; background:#fbe9dc; }
    #listProducts .tc-foto img { display:block; width:100%; height:100%; margin:0; object-fit:cover; border-radius:0; }
    #listProducts .tc-estado { position:absolute; left:10px; top:10px; z-index:1; display:inline-flex; align-items:center; gap:5px; padding:4px 11px;
      border-radius:999px; font-size:12px; font-weight:700; color:#fff; background:#16a34a; box-shadow:0 2px 6px rgba(0,0,0,.25); }
    #listProducts .products-grid .product-info { flex:1 1 auto; display:flex; flex-direction:column; padding:14px 16px 16px; }
    #listProducts .tc-titulo { margin:0 0 6px; font-size:17px; font-weight:800; line-height:1.25; color:#222; }
    #listProducts .tc-titulo a.tc-link { color:inherit; text-decoration:none; }
    #listProducts .tc-titulo a.tc-link::after { content:""; position:absolute; inset:0; z-index:1; }
    #listProducts .tc-titulo a.tc-link:focus-visible { outline:none; }
    #listProducts .tc-titulo a.tc-link:focus-visible::after { outline:3px solid #ffb347; outline-offset:-3px; border-radius:18px; }
    #listProducts .tc-lugar { display:flex; align-items:center; gap:4px; margin:0 0 8px; font-size:12.5px; color:#777; }
    #listProducts .tc-lugar i { color:#ff7a18; }
    #listProducts .tc-lugar span { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    #listProducts .products-grid .tc-desc { margin:0 0 8px; font-size:13.5px; line-height:1.45; color:#555; flex:0 0 auto;
      display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
    #listProducts .products-grid .rating { display:flex; flex-wrap:wrap; align-items:center; gap:3px; margin-bottom:0; }
    #listProducts .tc-pie { margin-top:auto; padding-top:6px; }
    #listProducts .tc-precio { display:flex; align-items:baseline; justify-content:space-between; gap:6px; margin:6px 0 10px; }
    #listProducts .tc-precio small { font-size:13px; color:#888; }
    #listProducts .tc-precio strong { font-size:22px; font-weight:800; color:var(--tc-precio); }
    #listProducts .tc-precio strong em { font-size:12px; font-style:normal; font-weight:700; color:#888; }
    #listProducts .products-grid .product-acciones { display:flex; align-items:center; gap:10px; width:100%; }
    #listProducts a.tc-contratame { position:relative; z-index:2; flex:1 1 auto; display:inline-flex; align-items:center; justify-content:center; gap:8px;
      padding:11px 12px; border-radius:999px; background:linear-gradient(45deg,#ff7a18,#ffb347); color:#fff; font-size:14px; font-weight:700; white-space:nowrap;
      text-decoration:none; box-shadow:0 4px 12px rgba(255,122,24,.35); transition:filter .2s, transform .15s; }
    #listProducts a.tc-contratame:hover { filter:brightness(.95); color:#fff; transform:translateY(-1px); }
    #listProducts a.tc-contratame i { font-size:17px; line-height:1; }
    #listProducts .products-grid .btn-fav { position:relative; z-index:2; flex:0 0 auto; width:auto; height:auto; border:none; background:none; box-shadow:none;
      border-radius:0; padding:4px 8px; font-size:1.4rem; line-height:1; color:var(--tc-vino); cursor:pointer; transition:color .2s; }
    #listProducts .products-grid .btn-fav:hover,
    #listProducts .products-grid .btn-fav.activo { color:#e63946; background:none; transform:none; }

    /* Celular (2 columnas): tarjeta compacta, botón a todo el ancho y corazón sobre la foto */
    @media (max-width: 576px) {
      #listProducts .tc-foto { height:112px; }
      #listProducts .tc-estado { left:6px; top:6px; padding:3px 8px; font-size:11px; gap:3px; }
      #listProducts .products-grid .product-info { padding:10px 10px 12px; }
      #listProducts .tc-titulo { margin-bottom:4px; font-size:14px; line-height:1.2; }
      #listProducts .tc-lugar { margin-bottom:5px; font-size:11px; }
      #listProducts .products-grid .tc-desc { margin-bottom:6px; font-size:12px; line-height:1.35; -webkit-line-clamp:2; }
      #listProducts .products-grid .rating { gap:1px; }
      #listProducts .products-grid .rating .icon-star { font-size:11px; }
      #listProducts .products-grid .rating small { display:none; }
      #listProducts .tc-precio { flex-direction:column; align-items:flex-start; gap:0; margin:6px 0 8px; }
      #listProducts .tc-precio small { font-size:11px; }
      #listProducts .tc-precio strong { font-size:18px; white-space:nowrap; }
      #listProducts .tc-precio strong em { font-size:10px; }
      #listProducts .products-grid .product-acciones { display:block; }
      #listProducts a.tc-contratame { box-sizing:border-box; display:block; width:100%; min-width:0; padding:9px 8px; font-size:12.5px; line-height:1.2;
        text-align:center; white-space:normal; box-shadow:0 3px 8px rgba(138,18,50,.28); }
      /* El icono va pegado al texto (no en la orilla del botón) */
      #listProducts a.tc-contratame i { display:inline; margin-right:5px; font-size:14px; vertical-align:-1px; }
      #listProducts .products-grid .product-acciones .btn-fav { position:absolute; top:6px; right:6px; z-index:3; width:30px; height:30px; padding:0;
        border-radius:50%; background:rgba(255,255,255,.94); box-shadow:0 2px 6px rgba(0,0,0,.25); font-size:1.05rem;
        display:inline-flex; align-items:center; justify-content:center; }
    }

    /* ===== CONTENIDO ===== */
    .contenido {
      margin-left: 10px;
      margin-right: 230px;
      padding: 0;
      background: #fff;
      min-height: 100vh;
    }

    /* ===== COLUMNA DE ANUNCIOS (solo derecha) ===== */
    .anuncio-der {
      position: fixed;
      top: 10px;
      width: 210px;
      display: flex;
      flex-direction: column;
      gap: 15px;
      z-index: 999;
      right: 10px;
    }

    /* ===== TARJETAS ===== */
    .ad-box {
      height: 210px;
      border-radius: 15px;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 4px 15px rgba(0, 0, 0, .15);
    }

    .ad-box img {
      width: 100%;
      height: 210px;
      object-fit: cover;
      cursor: zoom-in;
    }

    /* ===== BANNER INFERIOR ===== */
    .banner-publicidad {
      margin-top: 40px;
      margin-bottom: 20px;
    }

    .banner-publicidad img {
      width: 100%;
      height: 140px;
      object-fit: cover;
      border-radius: 15px;
    }

    /* ===== FRANJA DE ANUNCIOS PARA MÓVIL (oculta en escritorio) ===== */
    .anuncios-mobile {
      display: none;
    }

    .anuncios-mobile .ad-titulo {
      margin: 10px 15px 0;
    }

    .anuncios-mobile-cols {
      display: flex;
      justify-content: center;
      padding: 10px 15px 15px;
    }

    .ad-box-mobile {
      width: 100%;
      max-width: 320px;
      aspect-ratio: 10 / 9;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, .15);
    }

    .ad-box-mobile .carousel,
    .ad-box-mobile .carousel-inner,
    .ad-box-mobile .carousel-item {
      height: 100%;

    }

    .ad-box-mobile img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      cursor: zoom-in;
    }

    /* ===== RESPONSIVE ===== */

    /* Pantallas medianas (laptops 14"-15", ~1201px a 1600px):
       la columna se achica en vez de verse igual de grande que en
       un monitor de escritorio de 1920px. */
    @media (min-width: 1201px) and (max-width: 1600px) {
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

    @media(max-width:1200px) {

      .anuncio-der {
        display: none;
      }

      .contenido {
        margin-left: 0;
        margin-right: 0;
      }

      .anuncios-mobile {
        display: block;
      }
    }

    /* ===== TITULO DE PUBLICIDAD ===== */

    .ad-titulo {
      background: #fff;
      border-radius: 12px;
      padding: 15px 10px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, .10);
    }

    .ad-titulo h5 {
      margin: 0;
      font-size: 20px;
      font-weight: 800;
      color: #333;
    }

    .linea-titulo {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-top: 5px;
    }

    .linea-titulo span {
      width: 40px;
      height: 2px;
      background: #f39c12;
    }

    .linea-titulo small {
      font-size: 13px;
      color: #555;
      font-weight: 600;
    }

    /* ===== CONTADOR DE VISITAS ===== */
    .contador-visitas {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      background: linear-gradient(90deg, #6b1021, #8f1d2f, #b12d25);
      color: #fff;
      border-radius: 30px;
      padding: 10px 24px;
      max-width: fit-content;
      margin: 18px auto;
      box-shadow: 0 4px 12px rgba(0,0,0,.12);
      font-weight: 600;
      font-size: 14px;
    }

    .contador-visitas i {
      font-size: 18px;
      color: #ffcf33;
    }

    .contador-visitas strong {
      color: #ffcf33;
      font-size: 16px;
    }

    /* ===== CÓMO FUNCIONA ===== */
    .como-funciona-section {
      padding: 40px 0 10px;
    }

    .como-funciona-titulo {
      text-align: center;
      font-weight: 800;
      font-size: 28px;
      color: #1a1a2e;
      margin-bottom: 4px;
    }

    .como-funciona-subtitulo {
      text-align: center;
      color: #888;
      font-size: 14px;
      margin-bottom: 0;
    }

    .como-funciona-card {
      background: #fff;
      border-radius: 16px;
      padding: 24px 16px;
      text-align: center;
      height: 100%;
      box-shadow: 0 4px 15px rgba(0,0,0,.06);
      border: 1px solid #f0f0f0;
      position: relative;
      transition: 0.25s;
    }

    .como-funciona-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(0,0,0,.10);
      border-color: #ffd8ae;
    }

    .como-funciona-numero {
      position: absolute;
      top: 10px;
      left: 14px;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: linear-gradient(135deg, #6b1021, #b12d25);
      color: #fff;
      font-weight: 800;
      font-size: 13px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .como-funciona-icono {
      font-size: 34px;
      color: #ff7a18;
      margin: 10px 0 12px;
      display: block;
    }

    .como-funciona-card h5 {
      font-weight: 700;
      font-size: 15px;
      color: #1a1a2e;
      margin-bottom: 6px;
    }

    .como-funciona-card p {
      font-size: 12.5px;
      color: #777;
      margin: 0;
      line-height: 1.5;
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

    /* ===== SELECT DE COMUNIDAD EN EL BUSCADOR ===== */
    .select-comunidad {
      border: 1.5px solid #e5e7eb;
      border-radius: 0;
      padding: 8px 14px;
      font-size: 14px;
      background: #fff;
      max-width: 190px;
    }
    .select-comunidad:focus {
      outline: none;
      border-color: #ff7a18;
      box-shadow: none;
    }

    /* ===== SECCIÓN DE VACANTES (mismo estilo que servicios) ===== */
    .vacantes-section {
      padding-top: 10px;
    }
    .vacante-card {
      display: flex;
      background: #fff;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,.07);
      border: 1px solid #eee;
      transition: 0.2s;
    }
    .vacante-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0,0,0,.10);
    }
    /* Toda la tarjeta de trabajo es clicable (igual que en servicios) */
    .vacante-card { position: relative; cursor: pointer; }
    .vacante-card h5 a.vc-link { color: inherit; text-decoration: none; }
    .vacante-card h5 a.vc-link::after { content: ""; position: absolute; inset: 0; z-index: 1; }
    .vacante-card h5 a.vc-link:focus-visible { outline: none; }
    .vacante-card h5 a.vc-link:focus-visible::after { outline: 3px solid #ffb347; outline-offset: -3px; border-radius: 14px; }
    .vacante-card a.btn-add { position: relative; z-index: 2; }
    .vacante-card img {
      width: 110px;
      height: 100%;
      min-height: 150px;
      object-fit: cover;
      flex-shrink: 0;
    }
    .vacante-card .vacante-info {
      padding: 14px 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      flex: 1;
    }
    .vacante-card h5 {
      font-size: 15px;
      font-weight: 700;
      color: #1a1a2e;
      margin: 0 0 4px;
    }
    .vacante-card .vacante-meta {
      font-size: 12px;
      color: #777;
      margin-bottom: 6px;
    }
    .vacante-card .vacante-desc {
      font-size: 12.5px;
      color: #555;
      margin-bottom: 10px;
    }
    .vacante-badges span {
      display: inline-block;
      font-size: 10.5px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 20px;
      margin-right: 6px;
      margin-bottom: 6px;
    }
    .badge-salario { background: #e6f4ea; color: #1e7e34; }
    .badge-contrato { background: #fef7e0; color: #e37400; }
    /* Botón de las tarjetas de trabajos: naranja (igual que el de servicios) */
    .vacante-card a.btn-add { background: linear-gradient(45deg,#ff7a18,#ffb347); color:#fff; border:none; border-radius:999px; padding:9px 18px; font-weight:700; font-size:13.5px;
      box-shadow:0 4px 12px rgba(255,122,24,.35); transition:filter .2s, transform .15s; }
    .vacante-card a.btn-add:hover { filter:brightness(.95); color:#fff; transform:translateY(-1px); }

    /* Botón de empleos: icono + mejor acomodo */
    .vacante-card a.btn-add { display:inline-flex; align-items:center; justify-content:center; gap:8px; }
    .vacante-card a.btn-add i { font-size:16px; line-height:1; }
    .vacante-card .vacante-desc { display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }

    /* Celular: la tarjeta de empleo se apila (foto arriba, datos abajo, botón a todo el ancho) */
    @media (max-width: 576px) {
      .vacante-card { flex-direction:column; border-radius:16px; }
      .vacante-card img { width:100%; height:150px; min-height:0; }
      .vacante-card .vacante-info { padding:14px 14px 16px; gap:10px; }
      .vacante-card h5 { font-size:16.5px; line-height:1.25; margin-bottom:6px; }
      .vacante-card .vacante-meta { font-size:12.5px; line-height:1.5; margin-bottom:8px; }
      .vacante-card .vacante-desc { font-size:13.5px; line-height:1.4; margin-bottom:10px; -webkit-line-clamp:3; }
      .vacante-badges span { font-size:11.5px; padding:4px 11px; }
      .vacante-card a.btn-add { align-self:stretch !important; width:100%; box-sizing:border-box; padding:13px 16px; font-size:15px; }
    }

    /* ===== ENCABEZADO DE SECCIÓN + BUSCADOR "PRO" COMPACTO (Servicios y Trabajos) ===== */
    section.products .sec-cab {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin: 0 auto 12px;
      text-align: left;
    }
    section.products .sec-cab .sec-icono {
      width: 46px; height: 46px; flex-shrink: 0;
      border-radius: 14px;
      background: linear-gradient(110deg, #5e0a20, #8a1232 55%, #a3173d);
      color: #fff; font-size: 22px;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 6px 16px rgba(138,18,50,.35);
    }
    section.products .sec-cab h2 {
      margin: 0; padding: 0;
      font-size: 1.7rem; line-height: 1.1; font-weight: 800;
    }
    section.products .sec-cab p {
      margin: 3px 0 0; font-size: 13px; color: #888; line-height: 1.2;
    }
    .buscador-pro {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,.07);
      border: 1px solid #f2f2f2;
      border-top: 3px solid #8a1232;
      padding: 8px 10px;
      display: flex;
      align-items: center;
      gap: 8px;
      max-width: 940px;
      margin: 0 auto 14px;
      flex-wrap: wrap;
    }
    .buscador-pro .campo-input {
      flex: 1 1 220px;
      display: flex;
      align-items: center;
      gap: 8px;
      border: 1.5px solid #ececec;
      border-radius: 12px;
      padding: 8px 14px;
      background: #fafafa;
      transition: 0.2s;
    }
    .buscador-pro .campo-input:focus-within {
      border-color: #8a1232;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(138,18,50,.12);
    }
    .buscador-pro .campo-input i { color: #8a1232; font-size: 16px; flex-shrink: 0; }
    .buscador-pro .campo-input input {
      border: none; outline: none; background: transparent;
      flex: 1; font-size: 14px; min-width: 0;
    }
    .buscador-pro select {
      border: 1.5px solid #ececec;
      border-radius: 12px;
      padding: 9px 12px;
      font-size: 14px;
      background: #fafafa;
      flex: 1 1 150px;
      max-width: 215px;
      color: #444;
      text-overflow: ellipsis;
    }
    .buscador-pro select:focus { outline: none; border-color: #8a1232; background: #fff; }
    .buscador-pro button {
      background: linear-gradient(110deg, #5e0a20, #8a1232 55%, #a3173d);
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 10px 22px;
      font-weight: 700;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
      transition: 0.2s;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(138,18,50,.30);
    }
    .buscador-pro button:hover { opacity: .92; transform: translateY(-1px); }
    .buscador-pro-resultados {
      text-align: center;
      color: #777;
      font-size: 13px;
      max-width: 940px;
      margin: 0 auto 12px;
    }
    .buscador-pro-resultados a { color: #8a1232; font-weight: 700; }

    @media (max-width: 576px) {
      /* Celular: letra cómoda de leer; fila 1 = buscador + botón; fila 2 = categoría y comunidad */
      #listProducts, #listVacantes { padding-top: 8px; }
      section.products .sec-cab { gap: 10px; margin: 0 auto 12px; padding: 0 6px; }
      section.products .sec-cab .sec-icono { width: 42px; height: 42px; font-size: 20px; border-radius: 12px; }
      section.products .sec-cab h2 { font-size: 1.55rem; }
      section.products .sec-cab p { font-size: 13px; margin-top: 3px; line-height: 1.25; }
      .buscador-pro { display: grid; grid-template-columns: repeat(4, 1fr); padding: 10px; gap: 8px; border-radius: 14px; margin: 0 auto 12px; }
      .buscador-pro .campo-input { order: 1; grid-column: span 3; min-width: 0; padding: 9px 12px; }
      .buscador-pro .campo-input input { font-size: 16px; }
      .buscador-pro .campo-input i { font-size: 17px; }
      .buscador-pro button { order: 2; grid-column: span 1; width: 100%; padding: 11px 0; font-size: 15px; justify-content: center; }
      .buscador-pro select { order: 3; grid-column: span 2; max-width: none; min-width: 0; width: 100%; padding: 10px 10px; font-size: 14.5px; }
      .buscador-pro select:only-of-type { grid-column: 1 / -1; }
    }


/*!-- ===== BANNER: Crea tu cuenta / Acceder (arriba del slider) ===== --**/

    .cta-cuenta {
        background: linear-gradient(90deg, #6b1021, #8f1d2f, #b12d25);
        border-radius: 12px;
        padding: 10px 22px;
        margin: 12px auto 16px;
        max-width: 1300px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        box-shadow: 0 4px 14px rgba(0,0,0,.10);
      }
      .cta-cuenta-texto h3 {
        color: #fff;
        font-weight: 800;
        font-size: 14.5px;
        margin: 0 0 1px;
      }
      .cta-cuenta-texto p {
        color: #f0d5d5;
        font-size: 11.5px;
        margin: 0;
      }
      .cta-cuenta-boton {
        background: linear-gradient(45deg, #ff7a18, #ffb347);
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        font-size: 15px;
        padding: 7px 18px;
        border-radius: 999px;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(255,122,24,.35);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
      }
      .cta-cuenta-boton:hover {
        color: #fff;
        opacity: .92;
        transform: translateY(-1px);
      }
      @media (max-width: 576px) {
        .cta-cuenta {
          flex-direction: column;
          text-align: center;
          padding: 14px 16px;
        }
        .cta-cuenta-boton {
          width: 100%;
          justify-content: center;
        }
      }




    /* ===== PRESENTACIÓN: ¿QUÉ ES SINTECZATE? (lo primero que ve el visitante) ===== */
    .intro-hero {
      position: relative;
      overflow: hidden;
      max-width: 1300px;
      margin: 10px auto 12px;
      padding: 18px 20px;
      border-radius: 16px;
      color: #fff;
      background: linear-gradient(120deg, #6b1021 0%, #8f1d2f 55%, #b12d25 100%);
      box-shadow: 0 6px 20px rgba(0, 0, 0, .14);
    }

    .intro-hero::before {
      content: "";
      position: absolute;
      right: -120px;
      top: -140px;
      width: 420px;
      height: 420px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255, 255, 255, .14), rgba(255, 255, 255, 0) 70%);
      pointer-events: none;
    }

    .intro-hero-grid {
      position: relative;
      display: grid;
      grid-template-columns: 1.15fr 1fr;
      gap: 28px;
      align-items: center;
    }

    .intro-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: .6px;
      text-transform: uppercase;
      color: #ffd9a8;
      margin-bottom: 10px;
    }

    .intro-hero h1 {
      font-size: clamp(1.45rem, 2.6vw, 2.1rem);
      font-weight: 800;
      line-height: 1.15;
      margin: 0 0 12px;
    }

    .intro-hero .intro-sub {
      font-size: clamp(.95rem, 1.2vw, 1.05rem);
      line-height: 1.55;
      color: #f6e3e3;
      margin: 0 0 16px;
      max-width: 560px;
    }

    .intro-acciones {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 12px 18px;
    }

    .intro-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #fff;
      color: #6b1021;
      font-weight: 800;
      font-size: 15px;
      text-decoration: none;
      padding: 11px 24px;
      border-radius: 999px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, .20);
      transition: .2s;
    }

    .intro-btn:hover {
      color: #6b1021;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, .28);
    }

    /* botón "Crear mi cuenta gratis": mismo efecto que "¡Regístrate ahora mismo!" */
    .intro-btn { position: relative; overflow: hidden; font-weight: 900; animation: introPulso 2.6s ease-in-out infinite; }
    .intro-btn::after { content: ""; position: absolute; top: 0; bottom: 0; width: 46px; left: -80px; transform: skewX(-22deg);
      background: linear-gradient(90deg, transparent, rgba(243,143,58,.45), transparent); animation: introBrillo 3.8s ease-in-out infinite; }
    .intro-btn:hover { animation-play-state: paused; }
    @keyframes introPulso { 0%,100% { box-shadow: 0 8px 22px rgba(50,8,20,.35), 0 0 0 0 rgba(255,255,255,.55); } 50% { box-shadow: 0 8px 22px rgba(50,8,20,.35), 0 0 0 13px rgba(255,255,255,0); } }
    @keyframes introBrillo { 0%,55% { left: -80px; } 100% { left: 120%; } }
    @media (prefers-reduced-motion: reduce) { .intro-btn, .intro-btn::after { animation: none; } }

    .intro-link {
      color: #fff;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      opacity: .92;
    }

    .intro-link:hover {
      color: #fff;
      opacity: 1;
      text-decoration: underline;
    }

    .intro-cards {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .intro-card {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 16px;
      border-radius: 14px;
      color: #fff;
      text-decoration: none;
      background: rgba(255, 255, 255, .10);
      border: 1px solid rgba(255, 255, 255, .20);
      -webkit-backdrop-filter: blur(6px);
      backdrop-filter: blur(6px);
      transition: .2s;
    }

    .intro-card:hover {
      color: #fff;
      background: rgba(255, 255, 255, .18);
      border-color: rgba(255, 255, 255, .40);
      transform: translateY(-2px);
    }

    .intro-card-icono {
      flex-shrink: 0;
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 21px;
      color: #ffd36b;
      background: rgba(255, 255, 255, .14);
    }

    .intro-card h3 {
      font-size: 15px;
      font-weight: 700;
      margin: 0 0 2px;
    }

    .intro-card p {
      font-size: 12.5px;
      line-height: 1.4;
      color: #f0d5d5;
      margin: 0;
    }

    .intro-card .intro-card-flecha {
      margin-left: auto;
      font-size: 16px;
      opacity: .7;
    }

    /* ===== TIMBRE: los 3 botones del hero llaman la atención ===== */
    .intro-card {
      animation: introTimbre 4.2s ease-in-out infinite;
      transform-origin: 50% 50%;
      border-color: rgba(255, 211, 107, .55);
      background: rgba(255, 255, 255, .16);
    }
    .intro-card:nth-child(2) { animation-delay: .45s; }
    .intro-card:nth-child(3) { animation-delay: .9s; }
    .intro-card .intro-card-icono {
      animation: introIcono 4.2s ease-in-out infinite;
      transform-origin: 50% 15%;
    }
    .intro-card:nth-child(2) .intro-card-icono { animation-delay: .45s; }
    .intro-card:nth-child(3) .intro-card-icono { animation-delay: .9s; }
    .intro-card:hover,
    .intro-card:active,
    .intro-card:focus-visible {
      animation: none;
      box-shadow: 0 8px 22px rgba(0, 0, 0, .25);
    }
    .intro-card:hover .intro-card-icono { animation: none; }

    @keyframes introTimbre {
      0%, 38%, 100% { transform: translateX(0) rotate(0); box-shadow: 0 0 0 0 rgba(255, 211, 107, 0); }
      4%  { transform: translateX(-5px) rotate(-1.2deg); box-shadow: 0 0 0 0 rgba(255, 211, 107, .55); }
      8%  { transform: translateX(5px) rotate(1.2deg); }
      12% { transform: translateX(-5px) rotate(-1deg); box-shadow: 0 0 0 9px rgba(255, 211, 107, 0); }
      16% { transform: translateX(4px) rotate(1deg); }
      20% { transform: translateX(-3px) rotate(-.7deg); }
      24% { transform: translateX(3px) rotate(.7deg); }
      28% { transform: translateX(-1.5px) rotate(-.3deg); }
      32% { transform: translateX(1px) rotate(.2deg); }
    }
    @keyframes introIcono {
      0%, 38%, 100% { transform: rotate(0) scale(1); }
      4%  { transform: rotate(-16deg) scale(1.12); }
      8%  { transform: rotate(14deg) scale(1.12); }
      12% { transform: rotate(-12deg) scale(1.08); }
      16% { transform: rotate(10deg) scale(1.06); }
      20% { transform: rotate(-7deg); }
      24% { transform: rotate(5deg); }
      28% { transform: rotate(-3deg); }
      32% { transform: rotate(2deg); }
    }
    @media (prefers-reduced-motion: reduce) {
      .intro-card, .intro-card .intro-card-icono { animation: none !important; }
    }

    @media (max-width: 991px) {
      .intro-hero-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
    }

    @media (max-width: 576px) {
      .intro-hero {
        padding: 22px 16px;
        border-radius: 14px;
      }
      .intro-hero .intro-sub { margin-bottom: 16px; }
      .intro-btn { width: 100%; justify-content: center; }
      .intro-acciones { flex-direction: column; align-items: stretch; text-align: center; }
      .intro-card { padding: 10px 12px; gap: 12px; }
      .intro-card-icono { width: 38px; height: 38px; font-size: 18px; }
    }


    /* ===== MITAD IZQUIERDA DEL ENCABEZADO: el slider va de fondo ===== */
    .intro-izq {
      position: relative;
      overflow: hidden;
      border-radius: 14px;
      padding: 22px 24px;
      background: #6b1021;
      box-shadow: 0 4px 16px rgba(0, 0, 0, .25);
    }
    .intro-bg {
      position: absolute;
      inset: 0;
      z-index: 0;
    }
    .intro-bg .carousel,
    .intro-bg .carousel-inner,
    .intro-bg .carousel-item {
      height: 100%;
    }
    .intro-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    /* capa vino encima de las fotos para que el texto blanco se lea bien */
    .intro-izq::after {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 1;
      background: linear-gradient(100deg, rgba(60, 6, 18, .72) 0%, rgba(107, 16, 33, .40) 50%, rgba(107, 16, 33, .04) 100%);
      pointer-events: none;
    }
    .intro-contenido {
      position: relative;
      z-index: 2;
    }
    .intro-contenido h1,
    .intro-contenido .intro-sub,
    .intro-contenido .intro-eyebrow,
    .intro-contenido .intro-link {
      text-shadow: 0 1px 3px rgba(0, 0, 0, .55), 0 2px 12px rgba(0, 0, 0, .45);
    }
    .intro-visitas {
      position: absolute;
      top: 12px;
      right: 12px;
      z-index: 3;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 11px;
      border-radius: 999px;
      background: rgba(0, 0, 0, .38);
      border: 1px solid rgba(255, 255, 255, .25);
      -webkit-backdrop-filter: blur(4px);
      backdrop-filter: blur(4px);
      color: #fff;
      font-size: 12px;
      font-weight: 600;
      box-sizing: border-box;
    }
    .intro-visitas i { color: #ffcf33; }
    .intro-visitas strong { color: #ffcf33; font-size: 13px; }

    /* ===== CÓMO FUNCIONA: oculto hasta tocar el enlace ===== */
    .como-funciona-section { display: none; }
    .como-funciona-section.abierto {
      display: block;
      animation: cfAparece .3s ease-out;
    }
    @keyframes cfAparece {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: none; }
    }
    .intro-link[aria-expanded="true"] .bi-arrow-down-circle { transform: rotate(180deg); }
    .intro-link .bi-arrow-down-circle { display: inline-block; transition: .25s; }

    @media (max-width: 576px) {
      .intro-hero { margin: 8px 8px 10px; padding: 10px; }
      .intro-hero-grid { gap: 10px; }
      .intro-izq { padding: 16px 14px; }
      /* en celular la foto va más cubierta porque el texto ocupa todo el ancho */
      .intro-izq::after {
        background: linear-gradient(180deg, rgba(60, 6, 18, .68) 0%, rgba(107, 16, 33, .48) 100%);
      }
      .intro-sub-extra { display: none; }
      .intro-hero .intro-sub { font-size: .92rem; margin-bottom: 12px; }
      .intro-hero h1 { font-size: 1.35rem; margin-bottom: 8px; }
      .intro-acciones { gap: 8px 14px; }
      .intro-btn { padding: 10px 18px; font-size: 14px; }

      /* las 3 tarjetas pasan a 3 botones chicos en una sola fila */
      .intro-cards { flex-direction: row; gap: 8px; }
      .intro-cards .intro-card {
        flex: 1 1 0;
        flex-direction: column;
        justify-content: center;
        text-align: center;
        gap: 6px;
        padding: 10px 6px;
      }
      .intro-cards .intro-card p,
      .intro-cards .intro-card-flecha { display: none; }
      .intro-cards .intro-card h3 { font-size: 12px; line-height: 1.2; margin: 0; }
      .intro-cards .intro-card-icono { width: 34px; height: 34px; font-size: 17px; }
    }

    /* ===== BURBUJA FLOTANTE DE NEGOCIOS (celular/tablet; igual que en el dashboard) ===== */
    .burbuja-anuncio {
      position: fixed;
      left: 12px;
      bottom: calc(78px + env(safe-area-inset-bottom, 0px));
      max-width: 240px;
      background: linear-gradient(135deg, #6b1021, #b12d25);
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(107, 16, 33, .45);
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px 10px 10px;
      z-index: 9998;
      cursor: pointer;
      transform: translateY(20px) scale(.92);
      opacity: 0;
      transition: transform .3s ease, opacity .3s ease;
    }
    .burbuja-anuncio::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 28px;
      width: 16px;
      height: 16px;
      background: #b12d25;
      clip-path: polygon(0 0, 100% 0, 50% 100%);
    }
    .burbuja-anuncio.mostrar { transform: none; opacity: 1; }
    .burbuja-anuncio img {
      width: 50px;
      height: 50px;
      border-radius: 10px;
      object-fit: cover;
      flex-shrink: 0;
      border: 2px solid rgba(255, 255, 255, .5);
      cursor: pointer;
    }
    .burbuja-anuncio-texto { display: flex; flex-direction: column; min-width: 0; }
    .burbuja-anuncio-texto small {
      font-size: 10px;
      color: #ffcf33;
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: .03em;
    }
    .burbuja-anuncio-texto strong {
      font-size: 13px;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 150px;
    }
    .burbuja-anuncio-cerrar {
      position: absolute;
      top: -8px;
      right: -8px;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #fff;
      color: #6b1021;
      border: 2px solid #6b1021;
      font-size: 14px;
      line-height: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      padding: 0;
    }
    @media (min-width: 1201px) { .burbuja-anuncio { display: none; } }


    /* ===== PESTAÑAS: Servicios | Trabajos (una sola lista a la vez, sin scroll enorme) ===== */
    .tabs-home {
      position: sticky;
      top: 0;
      z-index: 50;
      display: flex;
      gap: 6px;
      max-width: 940px;
      margin: 14px auto 10px;
      padding: 6px;
      background: rgba(255, 255, 255, .96);
      -webkit-backdrop-filter: blur(6px);
      backdrop-filter: blur(6px);
      border: 1px solid #f0e4e4;
      border-radius: 999px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, .10);
    }
    .tabs-home .tab-home {
      flex: 1 1 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 11px 10px;
      border: none;
      border-radius: 999px;
      background: transparent;
      color: #6b1021;
      font-weight: 800;
      font-size: 15px;
      cursor: pointer;
      transition: background .2s, color .2s, box-shadow .2s;
    }
    .tabs-home .tab-home .tab-n {
      min-width: 24px;
      padding: 1px 8px;
      border-radius: 999px;
      background: #f6e3e3;
      color: #6b1021;
      font-size: 12.5px;
      font-weight: 800;
      line-height: 1.5;
    }
    .tabs-home .tab-home.activo {
      background: linear-gradient(110deg, #5e0a20, #8a1232 55%, #a3173d);
      color: #fff;
      box-shadow: 0 4px 12px rgba(138, 18, 50, .30);
    }
    .tabs-home .tab-home.activo .tab-n { background: rgba(255, 255, 255, .22); color: #fff; }
    .tabs-home .tab-home:focus-visible { outline: 3px solid #ffb347; outline-offset: 2px; }
    .panel-home { display: none; }
    .panel-home.activo { display: block; animation: cfAparece .25s ease-out; }
    @media (max-width: 576px) {
      .tabs-home { margin: 10px 8px 8px; }
      .tabs-home .tab-home { font-size: 14px; padding: 10px 6px; gap: 6px; }
    }

    /* ===== "TIMBRE" EN LA TARJETA COMPLETA: se mece de lado a lado, suave, cada pocos segundos ===== */
    #listProducts .products-grid .product { --sb: 0 6px 18px rgba(0,0,0,.08); }
    .vacante-card { --sb: 0 2px 10px rgba(0,0,0,.07); }
    @keyframes tarjetaTimbre {
      0%, 58%, 100% { transform: translateX(0) rotate(0); box-shadow: var(--sb); }
      62% { transform: translateX(-5px) rotate(-.7deg); box-shadow: 0 10px 26px rgba(255,122,24,.30); }
      66% { transform: translateX(5px)  rotate(.7deg);  box-shadow: 0 10px 26px rgba(255,122,24,.30); }
      70% { transform: translateX(-4px) rotate(-.5deg); box-shadow: 0 10px 26px rgba(255,122,24,.26); }
      74% { transform: translateX(4px)  rotate(.5deg);  box-shadow: 0 8px 22px rgba(255,122,24,.22); }
      78% { transform: translateX(-2px) rotate(-.2deg); box-shadow: 0 8px 20px rgba(255,122,24,.16); }
      82% { transform: translateX(0) rotate(0); box-shadow: var(--sb); }
    }
    #listProducts .products-grid .product,
    .vacante-card {
      animation: tarjetaTimbre 6s ease-in-out infinite;
      will-change: transform;
    }
    /* escalonado: así no se mueven todas al mismo tiempo */
    #listProducts .products-grid .product:nth-child(4n+2) { animation-delay: 1.5s; }
    #listProducts .products-grid .product:nth-child(4n+3) { animation-delay: 3s; }
    #listProducts .products-grid .product:nth-child(4n+4) { animation-delay: 4.5s; }
    .vacante-card-col:nth-child(2n) .vacante-card { animation-delay: 3s; }
    /* al pasar el cursor o tocar, se detiene y queda el efecto de elevar que ya tenías */
    #listProducts .products-grid .product:hover,
    #listProducts .products-grid .product:active,
    .vacante-card:hover,
    .vacante-card:active { animation: none; }
    @media (prefers-reduced-motion: reduce) {
      #listProducts .products-grid .product,
      .vacante-card { animation: none; }
    }

    /* ===== BLOQUE FINAL "HOY OFRECES, MAÑANA CONTRATAS" ===== */
    .sx-bloque { position:relative; overflow:hidden; isolation:isolate; margin-top:44px; padding:64px 0 58px; color:#fff;
      background:
        radial-gradient(700px 320px at 12% 0%, rgba(255,122,24,.38), transparent 62%),
        radial-gradient(640px 300px at 92% 100%, rgba(255,179,71,.30), transparent 60%),
        linear-gradient(135deg,#4a0816 0%,#7a0f2b 48%,#a82533 100%); }
    /* puntitos de fondo */
    .sx-bloque::before { content:""; position:absolute; inset:0; z-index:-1; opacity:.5;
      background-image:radial-gradient(rgba(255,255,255,.16) 1.2px, transparent 1.6px); background-size:26px 26px;
      -webkit-mask-image:linear-gradient(180deg, transparent, #000 25%, #000 75%, transparent); mask-image:linear-gradient(180deg, transparent, #000 25%, #000 75%, transparent); }
    .sx-orb { position:absolute; z-index:-1; border-radius:50%; filter:blur(2px); pointer-events:none; }
    .sx-orb1 { width:320px; height:320px; left:-110px; top:-90px; background:radial-gradient(circle at 30% 30%, rgba(255,179,71,.35), rgba(255,179,71,0) 68%); }
    .sx-orb2 { width:380px; height:380px; right:-130px; bottom:-150px; background:radial-gradient(circle at 60% 40%, rgba(255,122,24,.38), rgba(255,122,24,0) 68%); }

    .sx-cab { text-align:center; max-width:780px; margin:0 auto 42px; }
    .sx-sello { display:inline-flex; align-items:center; gap:8px; padding:7px 18px; border-radius:999px; font-size:13px; font-weight:800; letter-spacing:.6px; text-transform:uppercase;
      background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.30); -webkit-backdrop-filter:blur(6px); backdrop-filter:blur(6px); }
    .sx-sello i { color:#ffb347; }
    .sx-cab h2 { margin:18px 0 12px; font-size:clamp(30px,6.4vw,56px); font-weight:900; line-height:1.08; letter-spacing:-.5px; color:#fff; text-shadow:0 4px 18px rgba(0,0,0,.25); }
    .sx-cab h2 em { position:relative; display:inline-block; font-style:normal;
      background:linear-gradient(90deg,#ffb347,#ffe08a 60%,#ffb347); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; text-shadow:none; }
    .sx-cab h2 em::after { content:""; position:absolute; left:2%; right:2%; bottom:-6px; height:6px; border-radius:6px; background:linear-gradient(90deg,#ff7a18,#ffb347); opacity:.95; }
    .sx-cab p { margin:18px auto 0; max-width:560px; font-size:clamp(15px,2.6vw,18.5px); line-height:1.5; color:rgba(255,255,255,.9); }

    .sx-card { position:relative; height:100%; padding:30px 20px 24px; border-radius:24px; text-align:center;
      background:linear-gradient(160deg, rgba(255,255,255,.17), rgba(255,255,255,.06)); border:1px solid rgba(255,255,255,.22);
      -webkit-backdrop-filter:blur(10px); backdrop-filter:blur(10px); box-shadow:0 18px 40px rgba(20,0,8,.30); transition:transform .25s, border-color .25s, box-shadow .25s; }
    .sx-card::after { content:""; position:absolute; left:20%; right:20%; top:0; height:3px; border-radius:0 0 6px 6px; background:linear-gradient(90deg,transparent,#ffb347,transparent); opacity:.9; }
    .sx-card:hover { transform:translateY(-8px); border-color:rgba(255,179,71,.65); box-shadow:0 26px 50px rgba(20,0,8,.42), 0 0 0 1px rgba(255,179,71,.25); }
    .sx-ico { position:relative; display:flex; align-items:center; justify-content:center; width:76px; height:76px; margin:0 auto 18px; border-radius:50%;
      font-size:34px; color:#fff; background:linear-gradient(135deg,#ff7a18,#ffb347); box-shadow:0 10px 24px rgba(255,122,24,.50), inset 0 -4px 10px rgba(150,50,0,.25);
      animation:sxFlota 4.5s ease-in-out infinite; }
    .sx-ico::before { content:""; position:absolute; inset:-9px; border-radius:50%; border:2px solid rgba(255,179,71,.45); animation:sxOnda 3s ease-out infinite; }
    .sx-ico i { line-height:1; display:block; }
    .sx-col:nth-child(2) .sx-ico, .sx-col:nth-child(2) .sx-ico::before { animation-delay:.6s; }
    .sx-col:nth-child(3) .sx-ico, .sx-col:nth-child(3) .sx-ico::before { animation-delay:1.2s; }
    .sx-col:nth-child(4) .sx-ico, .sx-col:nth-child(4) .sx-ico::before { animation-delay:1.8s; }
    .sx-card:hover .sx-ico { animation-play-state:paused; transform:scale(1.08) rotate(-6deg); }
    .sx-card h4 { margin:0 0 8px; font-size:19px; font-weight:800; line-height:1.2; color:#fff; }
    .sx-card p { margin:0; font-size:14.5px; line-height:1.5; color:rgba(255,255,255,.84); }
    @keyframes sxFlota { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-6px); } }
    @keyframes sxOnda { 0% { transform:scale(.92); opacity:.8; } 70%,100% { transform:scale(1.28); opacity:0; } }

    .sx-cta { margin-top:46px; text-align:center; }
    .sx-btn { position:relative; overflow:hidden; display:inline-flex; align-items:center; justify-content:center; gap:12px; padding:18px 44px; border-radius:999px;
      font-size:20px; font-weight:900; letter-spacing:.2px; color:#6a0d26; text-decoration:none;
      background:linear-gradient(45deg,#ffb347,#ffe08a); box-shadow:0 14px 34px rgba(0,0,0,.35), 0 0 0 0 rgba(255,179,71,.6); animation:sxPulso 2.6s ease-in-out infinite; transition:transform .2s; }
    .sx-btn::after { content:""; position:absolute; top:0; bottom:0; width:60px; left:-90px; transform:skewX(-22deg); background:linear-gradient(90deg,transparent,rgba(255,255,255,.75),transparent); animation:sxBrillo 3.8s ease-in-out infinite; }
    .sx-btn i { font-size:22px; }
    .sx-btn:hover { color:#6a0d26; transform:translateY(-3px) scale(1.04); animation-play-state:paused; }
    @keyframes sxPulso { 0%,100% { box-shadow:0 14px 34px rgba(0,0,0,.35), 0 0 0 0 rgba(255,179,71,.55); } 50% { box-shadow:0 14px 34px rgba(0,0,0,.35), 0 0 0 16px rgba(255,179,71,0); } }
    @keyframes sxBrillo { 0%,55% { left:-90px; } 100% { left:120%; } }
    .sx-cta small { display:inline-flex; align-items:center; gap:7px; margin-top:16px; font-size:14px; color:rgba(255,255,255,.88); }
    .sx-cta small i { color:#ffb347; font-size:16px; }
    @media (prefers-reduced-motion: reduce) { .sx-ico, .sx-ico::before, .sx-btn, .sx-btn::after { animation:none !important; } }
    @media (max-width:575px) {
      .sx-bloque { padding:44px 0 42px; margin-top:32px; }
      .sx-cab { margin-bottom:30px; }
      .sx-card { padding:22px 12px 18px; border-radius:20px; }
      .sx-ico { width:60px; height:60px; font-size:27px; margin-bottom:14px; }
      .sx-ico::before { inset:-7px; }
      .sx-card h4 { font-size:15.5px; }
      .sx-card p { font-size:12.8px; }
      .sx-cta { margin-top:34px; }
      .sx-btn { width:100%; padding:16px 18px; font-size:17.5px; }
    }

    /* ===== BLOQUE FINAL: mismo degradado del pie de página, más bajito ===== */
    .sx-bloque { margin-top:36px; padding:38px 0 36px; background:linear-gradient(135deg,#F38F3A,#712333); }
    .sx-bloque::before { opacity:.35; }
    .sx-orb { display:none; }
    .sx-cab { margin-bottom:24px; }
    .sx-sello { background:rgba(113,35,51,.35); border-color:rgba(255,255,255,.35); }
    .sx-sello i { color:#fff; }
    .sx-cab h2 { margin:12px 0 8px; font-size:clamp(26px,5vw,40px); text-shadow:0 3px 14px rgba(70,15,25,.35); }
    .sx-cab h2 em { background:none; -webkit-text-fill-color:#fff; color:#fff; }
    .sx-cab h2 em::after { height:5px; bottom:-5px; background:#712333; opacity:.9; }
    .sx-cab p { margin-top:12px; font-size:clamp(14.5px,2.4vw,17px); text-shadow:0 1px 8px rgba(70,15,25,.35); }
    .sx-card { padding:20px 16px 16px; border-radius:20px; background:rgba(70,12,28,.30); border:1px solid rgba(255,255,255,.22); box-shadow:0 12px 28px rgba(50,8,20,.28); }
    .sx-card::after { background:linear-gradient(90deg,transparent,#fff,transparent); opacity:.7; }
    .sx-card:hover { transform:translateY(-5px); border-color:rgba(255,255,255,.55); box-shadow:0 18px 36px rgba(50,8,20,.38); }
    .sx-ico { width:56px; height:56px; font-size:26px; margin-bottom:12px; color:#712333; background:#fff; box-shadow:0 8px 18px rgba(50,8,20,.30); }
    .sx-ico::before { inset:-6px; border-color:rgba(255,255,255,.6); }
    .sx-card h4 { font-size:17px; margin-bottom:6px; }
    .sx-card p { font-size:14px; color:rgba(255,255,255,.92); }
    .sx-cta { margin-top:26px; }
    .sx-btn { padding:14px 38px; font-size:18px; color:#712333; background:#fff; box-shadow:0 10px 26px rgba(50,8,20,.35), 0 0 0 0 rgba(255,255,255,.6); animation-name:sxPulso2; }
    .sx-btn:hover { color:#712333; }
    @keyframes sxPulso2 { 0%,100% { box-shadow:0 10px 26px rgba(50,8,20,.35), 0 0 0 0 rgba(255,255,255,.55); } 50% { box-shadow:0 10px 26px rgba(50,8,20,.35), 0 0 0 14px rgba(255,255,255,0); } }
    .sx-cta small { margin-top:12px; font-size:13.5px; }
    .sx-cta small i { color:#fff; }
    @media (max-width:575px) {
      .sx-bloque { padding:28px 0 26px; margin-top:26px; }
      .sx-cab { margin-bottom:16px; }
      .sx-cab h2 { font-size:25px; }
      .sx-cab p { font-size:14px; margin-top:8px; }
      .sx-card { padding:14px 9px 12px; border-radius:16px; }
      .sx-ico { width:44px; height:44px; font-size:21px; margin-bottom:8px; }
      .sx-ico::before { inset:-5px; }
      .sx-card h4 { font-size:14.5px; margin-bottom:4px; }
      .sx-card p { font-size:12.2px; line-height:1.4; }
      .sx-cta { margin-top:18px; }
      .sx-btn { padding:13px 16px; font-size:16.5px; }
    }

    /* ===== FAVORITOS (cajita de computadora y panel de celular) ===== */
    #favBox.fav-box { width:390px; max-width:92vw; min-width:0; padding:0; overflow:hidden; border-radius:20px; top:calc(100% + 14px);
      border:1px solid rgba(138,18,50,.12); box-shadow:0 22px 50px rgba(60,10,25,.28); text-align:left; }
    .fav-head { display:flex; align-items:center; gap:12px; padding:16px 18px; color:#fff;
      background:linear-gradient(135deg,#5a0c1b 0%,#8a1232 60%,#b12d25 100%); }
    .fav-head-ico { flex:0 0 auto; display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:12px;
      font-size:19px; color:#fff; background:linear-gradient(135deg,#ff7a18,#ffb347); box-shadow:0 4px 10px rgba(0,0,0,.25); }
    .fav-head strong { display:block; font-size:17px; font-weight:800; line-height:1.1; }
    .fav-head small { display:block; margin-top:2px; font-size:12.5px; opacity:.85; }
    .fav-tabla { margin:0; display:block; }
    #favItems, #favItemsMobile table tbody { display:block; max-height:340px; overflow-y:auto; padding:12px 12px 4px; }
    #favItemsMobile { padding:12px 12px 4px; }
    #favItemsMobile table { display:block; margin:0; }
    #favItemsMobile table tbody { max-height:none; padding:0; }
    #favItems tr, #favItemsMobile tr { display:grid; grid-template-columns:62px 1fr 34px; grid-template-areas:"img tit btn" "img des btn";
      column-gap:12px; row-gap:2px; align-items:center; margin-bottom:10px; padding:10px; border-radius:16px; background:#fff;
      border:1px solid #f1e3e6; box-shadow:0 2px 8px rgba(0,0,0,.05); transition:box-shadow .2s, transform .2s; }
    #favItems tr:hover, #favItemsMobile tr:hover { transform:translateY(-1px); box-shadow:0 8px 18px rgba(138,18,50,.15); }
    #favItems td, #favItemsMobile td { display:block; border:0 !important; padding:0 !important; max-width:none !important; background:none !important; }
    #favItems td:nth-child(1), #favItemsMobile td:nth-child(1) { grid-area:img; }
    #favItems td:nth-child(2), #favItemsMobile td:nth-child(2) { grid-area:tit; align-self:end; }
    #favItems td:nth-child(3), #favItemsMobile td:nth-child(3) { grid-area:des; align-self:start; }
    #favItems td:nth-child(4), #favItemsMobile td:nth-child(4) { grid-area:btn; }
    #favItems td img, #favItemsMobile td img { display:block; width:62px !important; height:62px !important; border-radius:12px; object-fit:cover; background:#fbe9dc; }
    #favItems td a, #favItemsMobile td a { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
      color:#6a0d26; font-size:14.5px; font-weight:800 !important; line-height:1.2; text-decoration:none; }
    #favItems td a:hover, #favItemsMobile td a:hover { color:#ff7a18; }
    #favItems td span, #favItemsMobile td span { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
      font-size:12.5px; line-height:1.35; color:#6b5d5d; }
    #favItems .btn-remove, #favItemsMobile .btn-remove { width:32px; height:32px; padding:0; border:0; border-radius:50%; font-size:0; line-height:1;
      display:inline-flex; align-items:center; justify-content:center; color:#d9304f; background:#fdecef; box-shadow:none; transition:background .2s, color .2s, transform .2s; }
    #favItems .btn-remove::before, #favItemsMobile .btn-remove::before { content:"\2715"; font-size:14px; font-weight:700; }
    #favItems .btn-remove:hover, #favItemsMobile .btn-remove:hover { background:#d9304f; color:#fff; transform:scale(1.08); box-shadow:none; }
    /* Sin favoritos */
    #favItems tr:has(td[colspan]), #favItemsMobile:empty { display:block; text-align:center; border:0; box-shadow:none; background:none; padding:22px 10px 14px; }
    #favItems td[colspan] { font-size:14px; color:#8a7a7a !important; }
    #favItems td[colspan]::before { content:"\2661"; display:block; margin-bottom:6px; font-size:38px; line-height:1; color:#e3a3b2; }
    .fav-pie { padding:10px 14px 14px; }
    .fav-vaciar { display:flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:11px 14px; border-radius:999px; border:1.5px solid #f0c9d1;
      background:#fff; color:#b3203e; font-size:14.5px; font-weight:700; cursor:pointer; transition:background .2s, color .2s, border-color .2s; }
    .fav-vaciar:hover { background:#b3203e; border-color:#b3203e; color:#fff; }
    .fav-off { width:min(92vw,400px); }
    .fav-off .offcanvas-body { background:#fbf6f6; }
    .fav-off .fav-pie { background:#fbf6f6; border-top:1px solid #f1e3e6; }
    @media (max-width:420px) {
      #favItems tr, #favItemsMobile tr { grid-template-columns:56px 1fr 32px; column-gap:10px; padding:9px; }
      #favItems td img, #favItemsMobile td img { width:56px !important; height:56px !important; }
    }

    /* ===== PANEL DE CATEGORÍAS (celular): Servicios | Empleos ===== */
    .cat-off { width:min(92vw,420px); background:#fff8f6; }
    .cat-head { display:flex; align-items:center; gap:12px; padding:16px 18px; color:#fff; background:linear-gradient(135deg,#5a0c1b 0%,#8a1232 60%,#b12d25 100%); }
    .cat-head-ico { flex:0 0 auto; display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:12px; font-size:19px; color:#fff;
      background:linear-gradient(135deg,#ff7a18,#ffb347); box-shadow:0 4px 10px rgba(0,0,0,.25); }
    .cat-head strong { display:block; font-size:17px; font-weight:800; line-height:1.1; }
    .cat-head small { display:block; margin-top:2px; font-size:12.5px; opacity:.85; }
    .cat-tabs { display:flex; gap:6px; padding:12px 14px 6px; background:#fff; }
    .cat-tab { flex:1; display:inline-flex; align-items:center; justify-content:center; gap:7px; padding:10px 8px; border:1.5px solid #f0dcd9; border-radius:999px;
      background:#fff; color:#7a3b46; font-size:14.5px; font-weight:800; cursor:pointer; transition:.2s; }
    .cat-tab span { padding:1px 8px; border-radius:999px; font-size:12px; background:#f7e6e8; color:#8a1232; }
    .cat-tab.activo { color:#fff; border-color:transparent; background:linear-gradient(135deg,#8a1232,#b12d25); box-shadow:0 6px 14px rgba(138,18,50,.30); }
    .cat-tab.activo span { background:rgba(255,255,255,.25); color:#fff; }
    .cat-buscar { position:relative; padding:6px 14px 12px; background:#fff; border-bottom:1px solid #f3e3e1; }
    .cat-buscar i { position:absolute; left:28px; top:50%; transform:translateY(-62%); color:#b08a90; }
    .cat-buscar input { width:100%; padding:10px 14px 10px 38px; border:1.5px solid #f0dcd9; border-radius:999px; background:#fdf6f5; font-size:14.5px; outline:none; transition:.2s; }
    .cat-buscar input:focus { border-color:#ff7a18; background:#fff; box-shadow:0 0 0 3px rgba(255,122,24,.18); }
    .cat-body { padding:14px; }
    .cat-lista { display:none; grid-template-columns:1fr 1fr; gap:10px; }
    .cat-lista.activo { display:grid; }
    .cat-item { position:relative; display:flex; flex-direction:column; align-items:center; text-align:center; gap:8px; padding:16px 10px 14px; border-radius:18px; background:#fff;
      border:1px solid #f3e3e1; box-shadow:0 2px 8px rgba(0,0,0,.05); color:#3a2a2a; text-decoration:none; transition:transform .2s, box-shadow .2s, border-color .2s; }
    .cat-item:hover, .cat-item:active { transform:translateY(-2px); border-color:#ffc994; box-shadow:0 10px 20px rgba(255,122,24,.20); color:#3a2a2a; }
    .cat-ico { display:inline-flex; align-items:center; justify-content:center; width:50px; height:50px; border-radius:16px; font-size:24px; color:#fff;
      background:linear-gradient(135deg,#8a1232,#b12d25); box-shadow:0 6px 14px rgba(138,18,50,.28); }
    .cat-nom { font-size:13.5px; font-weight:700; line-height:1.2; min-height:32px; display:flex; align-items:center; }
    .cat-n { position:absolute; top:8px; right:8px; min-width:24px; padding:2px 7px; border-radius:999px; font-size:11.5px; font-weight:800; color:#fff; background:#ff7a18; }
    .cat-item.vacia { opacity:.55; }
    .cat-item.vacia .cat-n { background:#c9b3b6; }
    .cat-item.actual { border-color:#ff7a18; box-shadow:0 0 0 2px rgba(255,122,24,.35), 0 10px 20px rgba(255,122,24,.20); }
    .cat-todas { grid-column:1 / -1; flex-direction:row; justify-content:flex-start; gap:14px; padding:12px 16px; text-align:left;
      background:linear-gradient(135deg,#fff1e0,#ffe2c2); border-color:#ffd2a8; }
    .cat-todas .cat-ico { width:44px; height:44px; font-size:21px; background:linear-gradient(135deg,#ff7a18,#ffb347); box-shadow:0 6px 14px rgba(255,122,24,.40); }
    .cat-todas .cat-nom { min-height:0; font-size:15px; font-weight:800; flex:1; }
    .cat-todas .cat-n { position:static; font-size:13px; padding:3px 10px; }
    .cat-sin { margin:30px 0; text-align:center; color:#8a7a7a; }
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
    PRELOADER
    ======================================-->


    <div class="lds-dual-ring loader" id="loader"></div>


    <!--=====================================
    Header TOP (solo para escritorio)
======================================-->
    <div class="header__top">
      <div class="container d-flex justify-content-between align-items-center">
        <!-- Social -->
        <div class="header__left justify-content-start">
          <ul class="d-flex list-unstyled mb-0">
            <li class="me-3"><a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a>
            </li>
            <li class="me-3"><a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
            </li>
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
          <img src="{{ asset('img/template/logo.png') }}" alt="Logo" width="75" height="75" class="d-inline-block align-text-center">
          <span class="brand-text">¡SINTECZATE!</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu navbar top -->
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">

            <li class="nav-item">
              <a class="nav-link active" href="/">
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

            <!-- SOLO COMPUTADORA ------------------------------------- -->
            <!-- FAVORITOS -->
            <li class="nav-item d-none d-lg-block position-relative"> <a class="nav-link position-relative" href="#"
                id="btnFavorites"> <i class="bi bi-heart" style="font-size: 1.3rem;"></i> <span id="favCount"
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"> 0 </span>
              </a>
              <!-- DROPDOWN FAVORITOS -->
              <div class="cart-box fav-box" id="favBox" style="display: none;">
                <div class="fav-head">
                  <span class="fav-head-ico"><i class="bi bi-heart-fill"></i></span>
                  <div><strong>Mis favoritos</strong><small>Los servicios que guardaste</small></div>
                </div>
                <table class="table fav-tabla">
                  <tbody id="favItems"></tbody>
                </table>
                <div class="fav-pie">
                  <button type="button" class="fav-vaciar" id="clearFavorites"><i class="bi bi-trash3"></i> Vaciar favoritos</button>
                </div>
              </div>
            </li>

          </ul>
        </div>

      </div>
    </nav>

    @php
      $iconosCategoria = [
        'Construcción' => ['icon' => 'bi-hammer', 'color' => 'text-warning'],
        'Hogar y limpieza' => ['icon' => 'bi-house-door', 'color' => 'text-success'],
        'Talleres y mecánica' => ['icon' => 'bi-tools', 'color' => 'text-secondary'],
        'Educación y clases' => ['icon' => 'bi-mortarboard', 'color' => 'text-info'],
        'Campo y jardinería' => ['icon' => 'bi-flower1', 'color' => 'text-success'],
        'Eventos y celebraciones' => ['icon' => 'bi-balloon-heart', 'color' => 'text-danger'],
        'Servicios Profecionales' => ['icon' => 'bi-briefcase-fill', 'color' => 'text-primary'],
        'Oficios y Tradiciones' => ['icon' => 'bi-palette2', 'color' => 'text-warning'],
        'Compra y Venta Local' => ['icon' => 'bi-shop', 'color' => 'text-info'],
        'Salud y belleza' => ['icon' => 'bi-heart-pulse', 'color' => 'text-danger'],
        'Tecnología y electrónica' => ['icon' => 'bi-laptop', 'color' => 'text-primary'],
        'Transporte y mensajería' => ['icon' => 'bi-truck', 'color' => 'text-secondary'],
        'Mascotas' => ['icon' => 'bi-heart', 'color' => 'text-warning'],
      ];
    @endphp

    <!--=====================================
    PRESENTACIÓN: qué es SINTECZATE y para quién es
======================================-->
    <section class="intro-hero" aria-labelledby="introTitulo">
      <div class="intro-hero-grid">

        <div class="intro-izq">

          <div class="intro-visitas" title="Visitas a la página">
            <i class="bi bi-eye-fill"></i>
            <span><strong>{{ number_format($totalVisitas) }}</strong> visitas</span>
          </div>

          <!-- Slider de fondo -->
          <div class="intro-bg" aria-hidden="true">
            <div id="introBgCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="4000">
                  <img src="{{ asset('img/slider/horizontal/img1.png') }}" alt="">
                </div>
                <div class="carousel-item" data-bs-interval="4000">
                  <img src="{{ asset('img/slider/horizontal/img2.png') }}" alt="">
                </div>
                <div class="carousel-item" data-bs-interval="4000">
                  <img src="{{ asset('img/slider/horizontal/img3.png') }}" alt="">
                </div>
                <div class="carousel-item" data-bs-interval="4000">
                  <img src="{{ asset('img/slider/horizontal/img4.png') }}" alt="">
                </div>
              </div>
            </div>
          </div>

          <div class="intro-contenido">
          <span class="intro-eyebrow"><i class="bi bi-geo-alt-fill"></i> Zacapoaxtla, Puebla</span>
          <h1 id="introTitulo">Servicios y empleos de tu comunidad, en un solo lugar</h1>
          <p class="intro-sub">
            ¡SINTECZATE! es una plataforma digital gratuita que conecta a las personas
            de Zacapoaxtla y sus alrededores.
            <span class="intro-sub-extra">Aquí puedes ofrecer y encontrar servicios
            y oficios, consultar oportunidades de empleo, publicar trabajos y postularte
            a ellos. Explora opciones, conoce las calificaciones de otros usuarios y
            contacta directamente para generar nuevas oportunidades.</span>
         </p>
          <div class="intro-acciones">
            <a href="/acceso?modo=registro" class="intro-btn"><i class="bi bi-person-plus-fill"></i> Crear mi cuenta gratis</a>
            <a href="/acceso?modo=login" class="intro-link">¿Ya tienes cuenta? Inicia sesión</a>
            <a href="#comoFunciona" class="intro-link" id="btnComoFunciona" role="button" aria-expanded="false" aria-controls="comoFunciona"><i class="bi bi-arrow-down-circle"></i> ¿Cómo funciona?</a>
          </div>
          </div>
        </div>

        <div class="intro-cards">
          <a href="#listProducts" class="intro-card">
            <span class="intro-card-icono"><i class="bi bi-search"></i></span>
            <div>
              <h3>Busco un servicio</h3>
              <p>Encuentra a la persona que necesitas, cerca de tu comunidad.</p>
            </div>
            <i class="bi bi-chevron-right intro-card-flecha"></i>
          </a>
          <a href="#listVacantes" class="intro-card">
            <span class="intro-card-icono"><i class="bi bi-briefcase-fill"></i></span>
            <div>
              <h3>Busco trabajo</h3>
              <p>Revisa los empleos publicados y postúlate.</p>
            </div>
            <i class="bi bi-chevron-right intro-card-flecha"></i>
          </a>
          <a href="/acceso?modo=registro" class="intro-card">
            <span class="intro-card-icono"><i class="bi bi-megaphone-fill"></i></span>
            <div>
              <h3>Ofrezco servicios o contrato</h3>
              <p>Crea tu cuenta y publica tu servicio o un trabajo.</p>
            </div>
            <i class="bi bi-chevron-right intro-card-flecha"></i>
          </a>
        </div>

      </div>
    </section>

    <!--=====================================
    CÓMO FUNCIONA
======================================-->
    <div class="como-funciona-section" id="comoFunciona">
      <div class="container">
        <h2 class="como-funciona-titulo">¿Cómo funciona?</h2>
        <p class="como-funciona-subtitulo">En 4 pasos sencillos, sin complicaciones</p>

        <div class="row g-4 mt-2">
          <div class="col-6 col-md-3">
            <div class="como-funciona-card">
              <div class="como-funciona-numero">1</div>
              <i class="bi bi-search como-funciona-icono"></i>
              <h5>Busca o publica</h5>
              <p>Encuentra el servicio que necesitas, o publica el tuyo si tienes algo que ofrecer.</p>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="como-funciona-card">
              <div class="como-funciona-numero">2</div>
              <i class="bi bi-person-check como-funciona-icono"></i>
              <h5>Regístrate gratis</h5>
              <p>Crea tu cuenta en un minuto para ver los datos de contacto y hablar directo.</p>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="como-funciona-card">
              <div class="como-funciona-numero">3</div>
              <i class="bi bi-whatsapp como-funciona-icono"></i>
              <h5>Contacta y contrata</h5>
              <p>Revisa la insignia de verificado y las calificaciones antes de ponerte de acuerdo.</p>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="como-funciona-card">
              <div class="como-funciona-numero">4</div>
              <i class="bi bi-star como-funciona-icono"></i>
              <h5>Califica</h5>
              <p>Cuando termine el trabajo, deja tu reseña para ayudar a toda la comunidad.</p>
            </div>
          </div>
        </div>
      </div>
    </div>



    <!-- ANUNCIOS EN CELULAR: ya no hay franja fija; salen como burbuja flotante (ver script al final) -->
    @php
      $imgsDerecha = $anunciosDerecha->flatMap(fn($a) => $a->imagenes);
      $anunciosBurbuja = [];
      foreach ($imgsDerecha as $im) {
        $anunciosBurbuja[] = [
          'imagen'    => $im->imagen,
          'nombre'    => optional($im->solicitud)->nombre_negocio ?? '',
          'eslogan'   => $im->eslogan,
          'link'      => $im->link_externo,
          'ubicacion' => $im->link_ubicacion,
        ];
      }
    @endphp

    <!-- Ancla para que el buscador te traiga directo aquí -->
    <div id="resultados"></div>

    <!-- PESTAÑAS: se ve una lista a la vez (Servicios o Trabajos). Si se está buscando
         trabajos (filtros de vacantes), abre directo en Trabajos. -->
    @php
      $categoriaVacanteId = $categoriaVacanteId ?? null;
      $conteoVacantes = $conteoVacantes ?? collect();
      $tabInicial = ($qVacante || $localidadVacanteId || $categoriaVacanteId) ? 'listVacantes' : 'listProducts';
      $totalServicios = method_exists($servicios, 'total') ? $servicios->total() : count($servicios);
      $totalVacantes  = method_exists($vacantes, 'total')  ? $vacantes->total()  : count($vacantes);
    @endphp
    <div class="tabs-home" id="tabsHome" role="tablist" aria-label="Servicios y empleos">
      <button type="button" class="tab-home {{ $tabInicial === 'listProducts' ? 'activo' : '' }}" role="tab"
        data-target="listProducts" aria-selected="{{ $tabInicial === 'listProducts' ? 'true' : 'false' }}">
        <i class="bi bi-tools"></i> Servicios <span class="tab-n">{{ $totalServicios }}</span>
      </button>
      <button type="button" class="tab-home {{ $tabInicial === 'listVacantes' ? 'activo' : '' }}" role="tab"
        data-target="listVacantes" aria-selected="{{ $tabInicial === 'listVacantes' ? 'true' : 'false' }}">
        <i class="bi bi-briefcase-fill"></i> Empleos <span class="tab-n">{{ $totalVacantes }}</span>
      </button>
    </div>

    <!--=====================================
    SERVICIOS DESTACADOS (reales, de toda la plataforma)
======================================-->
    <main>
      <section class="products panel-home {{ $tabInicial === 'listProducts' ? 'activo' : '' }}" id="listProducts" role="tabpanel">
        <div class="sec-cab">
          <span class="sec-icono"><i class="bi bi-tools"></i></span>
          <div>
            <h2>Servicios Disponibles</h2>
            <p>Encuentra a la persona que necesitas, cerca de tu comunidad</p>
          </div>
        </div>

        <form action="/#resultados" method="GET" class="buscador-pro">
          <div class="campo-input">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ $q }}" placeholder="¿Qué servicio buscas?">
          </div>

          <select name="categoria_id">
            <option value="">Categorías</option>
            @foreach ($categorias as $cat)
              <option value="{{ $cat->id }}" {{ (string) $categoriaId === (string) $cat->id ? 'selected' : '' }}>
                {{ $cat->nombre }} ({{ $cat->servicios_count }})
              </option>
            @endforeach
          </select>

          <select name="localidad_id">
            <option value="">Toda Zacapoaxtla</option>
            @foreach ($localidades as $loc)
              <option value="{{ $loc->id }}" {{ (string) $localidadId === (string) $loc->id ? 'selected' : '' }}>
                {{ $loc->nombre }}
              </option>
            @endforeach
          </select>

          <button type="submit"><i class="bi bi-search"></i> Buscar</button>
        </form>

        @if ($q || $categoriaId || $localidadId)
          <p class="buscador-pro-resultados">
            Resultados
            @if ($q) para "<strong>{{ $q }}</strong>" @endif
            @if ($categoriaId) en <strong>{{ $categorias->firstWhere('id', $categoriaId)->nombre ?? '' }}</strong> @endif
            @if ($localidadId) en <strong>{{ $localidades->firstWhere('id', $localidadId)->nombre ?? '' }}</strong> @endif
            &nbsp;·&nbsp; <a href="/">Quitar filtros</a>
          </p>
        @endif

        <div class="products-grid container">

          @forelse ($servicios as $s)
            <div class="product" data-id="{{ $s->id }}" data-titulo="{{ $s->titulo }}">
              <div class="tc-foto">
                <img src="{{ $s->imagen ?? asset('img/services/plomero.jpg') }}" alt="{{ $s->titulo }}" loading="lazy">
                <span class="tc-estado"><i class="bi bi-check-circle-fill"></i> Disponible</span>
              </div>

              <div class="product-info">
                <h4 class="tc-titulo"><a href="/servicio/{{ $s->id }}" class="tc-link">{{ $s->titulo }}</a>
                  @if ($s->usuario && $s->usuario->verificacion_estado === 'aprobado')
                    <span title="Identidad verificada" style="background:#dcfce7; color:#16a34a; padding:1px 8px; border-radius:20px; font-size:.65rem; font-weight:700; display:table; margin:6px 0 0 0; white-space:nowrap;">
                      <i class="bi bi-patch-check-fill"></i> Verificado
                    </span>
                  @endif
                </h4>

                @if (trim((string) $s->ubicacion) !== '')
                  <p class="tc-lugar" title="{{ $s->ubicacion }}"><i class="bi bi-geo-alt-fill"></i> <span>{{ $s->ubicacion }}</span></p>
                @endif

                <p class="product-text tc-desc">
                  {{ \Illuminate\Support\Str::limit($s->descripcion, 140) }}
                </p>

                <div class="rating">
                  @php $prom = round($s->calificaciones_avg_estrellas ?? 0); @endphp
                  @for ($i = 1; $i <= 5; $i++)
                    <i class="fa-solid fa-star icon-star" style="color:{{ $i <= $prom ? '#ffb347' : '#ddd' }};"></i>
                  @endfor
                  <small style="color:#999; margin-left:4px;">
                    {{ $s->calificaciones_avg_estrellas ? number_format($s->calificaciones_avg_estrellas, 1) : 'Sin reseñas' }}
                    @if ($s->calificaciones_count) ({{ $s->calificaciones_count }}) @endif
                  </small>
                </div>

                <div class="tc-pie">
                  <div class="tc-precio">
                    <small>Desde</small>
                    <strong>${{ number_format($s->precio, 0) }} <em>MXN</em></strong>
                  </div>

                  <div class="product-acciones">
                    <a href="/servicio/{{ $s->id }}" class="tc-contratame"><i class="fas fa-handshake"></i> ¡Ver más / Contactar!</a>
                    <button type="button" class="btn-fav" title="Agregar a favoritos" aria-label="Agregar a favoritos" aria-pressed="false">
                      <i class="bi bi-heart"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          @empty
            <p class="has-text-grey text-center" style="grid-column: 1 / -1;">Todavía no hay servicios publicados. ¡Sé el primero en <a href="/acceso?modo=registro">unirte</a>!</p>
          @endforelse

        </div>
      </section>
    </main>

    <!--=====================================
    TRABAJOS DISPONIBLES (empleos publicados por empleadores)
======================================-->
    <section class="products vacantes-section panel-home {{ $tabInicial === 'listVacantes' ? 'activo' : '' }}" id="listVacantes" role="tabpanel">
      <div class="sec-cab">
        <span class="sec-icono"><i class="bi bi-briefcase-fill"></i></span>
        <div>
          <h2>Empleos Disponibles</h2>
          <p>Oportunidades de empleo en tu comunidad. ¡Postúlate!</p>
        </div>
      </div>

      <form action="/#listVacantes" method="GET" class="buscador-pro">
        <div class="campo-input">
          <i class="bi bi-search"></i>
          <input type="text" name="q_vacante" value="{{ $qVacante }}" placeholder="¿Qué trabajo buscas?">
        </div>

        <select name="localidad_vacante_id">
          <option value="">Toda Zacapoaxtla</option>
          @foreach ($localidades as $loc)
            <option value="{{ $loc->id }}" {{ (string) $localidadVacanteId === (string) $loc->id ? 'selected' : '' }}>
              {{ $loc->nombre }}
            </option>
          @endforeach
        </select>

        <button type="submit"><i class="bi bi-search"></i> Buscar</button>
      </form>

      @if ($qVacante || $localidadVacanteId || $categoriaVacanteId)
        <p class="buscador-pro-resultados">
          Resultados
          @if ($qVacante) para "<strong>{{ $qVacante }}</strong>" @endif
          @if ($categoriaVacanteId) en <strong>{{ $categorias->firstWhere('id', $categoriaVacanteId)->nombre ?? '' }}</strong> @endif
          @if ($localidadVacanteId) en <strong>{{ $localidades->firstWhere('id', $localidadVacanteId)->nombre ?? '' }}</strong> @endif
          &nbsp;·&nbsp; <a href="/#listVacantes">Quitar filtros</a>
        </p>
      @endif

      <div class="container">
        <div class="row g-3">
          @forelse ($vacantes as $v)
            <div class="col-12 col-md-6 vacante-card-col">
              <div class="vacante-card">
                <img src="{{ $v->imagen ?? asset('img/services/plomero.jpg') }}" alt="{{ $v->titulo }}">
                <div class="vacante-info">
                  <div>
                    <h5><a href="/vacante/{{ $v->id }}" class="vc-link">{{ $v->titulo }}</a></h5>
                    <div class="vacante-meta">
                      <i class="bi bi-person"></i> {{ $v->publicante ?? 'Empleador' }}
                      &nbsp;·&nbsp; <i class="bi bi-geo-alt"></i> {{ $v->ubicacion }}
                    </div>
                    @if ($v->empleador && $v->empleador->verificacion_estado === 'aprobado')
                      <span title="Identidad verificada" style="background:#dcfce7; color:#16a34a; padding:1px 8px; border-radius:20px; font-size:.7rem; font-weight:700; display:table; margin:-2px 0 8px 0; white-space:nowrap;"><i class="bi bi-patch-check-fill"></i> Usuario verificado</span>
                    @endif
                    <p class="vacante-desc">{{ \Illuminate\Support\Str::limit($v->descripcion, 100) }}</p>
                    <div class="vacante-badges">
                      <span class="badge-salario"><i class="bi bi-currency-dollar"></i> {{ $v->salario }}</span>
                      <span class="badge-contrato"><i class="bi bi-file-earmark-text"></i> {{ $v->contrato }}</span>
                    </div>
                  </div>
                  <a href="/vacante/{{ $v->id }}" class="btn-add" style="text-decoration:none; text-align:center; align-self:flex-start;"><i class="fas fa-handshake"></i> Ver más / Postularme</a>
                </div>
              </div>
            </div>
          @empty
            <p class="has-text-grey text-center" style="grid-column: 1 / -1;">Todavía no hay empleos publicados. ¡Sé el primero en <a href="/acceso?modo=registro">publicar uno</a>!</p>
          @endforelse
        </div>
      </div>
    </section>

    <!--=====================================
    BLOQUE FINAL: invitación a unirse
=====================================-->
    <section class="sx-bloque">
      <span class="sx-orb sx-orb1" aria-hidden="true"></span>
      <span class="sx-orb sx-orb2" aria-hidden="true"></span>
      <div class="container">

        <div class="sx-cab">
          <span class="sx-sello"><i class="bi bi-geo-alt-fill"></i> Hecho en Zacapoaxtla</span>
          <h2>“Hoy ofreces, <em>mañana contratas</em>”</h2>
          <p>Todos tenemos algo que dar y algo que recibir. Entra a tu comunidad y empieza hoy.</p>
        </div>

        <div class="row g-3 g-lg-4">
          <div class="col-6 col-lg-3 sx-col">
            <div class="sx-card">
              <span class="sx-ico"><i class="bi bi-rocket-takeoff-fill"></i></span>
              <h4>¿Listo para empezar?</h4>
              <p>Únete a la comunidad: ofrece tu servicio o encuentra al profesional que necesitas.</p>
            </div>
          </div>
          <div class="col-6 col-lg-3 sx-col">
            <div class="sx-card">
              <span class="sx-ico"><i class="bi bi-patch-check-fill"></i></span>
              <h4>Confianza garantizada</h4>
              <p>Conoce a quién contratas gracias a los perfiles verificados.</p>
            </div>
          </div>
          <div class="col-6 col-lg-3 sx-col">
            <div class="sx-card">
              <span class="sx-ico"><i class="bi bi-search-heart-fill"></i></span>
              <h4>Encuentra a quien necesitas</h4>
              <p>Contrata servicios y personal cerca de tu comunidad, sin vueltas.</p>
            </div>
          </div>
          <div class="col-6 col-lg-3 sx-col">
            <div class="sx-card">
              <span class="sx-ico"><i class="bi bi-arrow-repeat"></i></span>
              <h4>Hoy das, mañana recibes</h4>
              <p>Publica lo que sabes hacer y contrata lo que te hace falta, todo en un solo lugar.</p>
            </div>
          </div>
        </div>

        <div class="sx-cta">
          <a href="/acceso?modo=registro" class="sx-btn"><i class="bi bi-person-plus-fill"></i> ¡Regístrate ahora mismo!</a>
          <div><small><i class="bi bi-lightning-charge-fill"></i> Es rápido y lo haces desde tu celular.</small></div>
        </div>

      </div>
    </section>

    <!-- MENÚ INFERIOR SOLO PARA CELULAR -->
    <div class="menu-movil d-lg-none">

      <a class="item" data-bs-toggle="offcanvas" href="#panelCategorias">
        <i class="bi bi-grid"></i>
        <span>Categorías</span>
      </a>

      <a class="item" data-bs-toggle="offcanvas" href="#panelFavoritos">
        <i class="bi bi-heart"></i>
        <span>Favoritos</span>
      </a>

    </div>

    <!--=====================================
	Paneles de menu de celular de la parte de abajo---------
	======================================-->

    <!-- CATEGORIAS (celular): Servicios y Empleos -->
    @php
      $totalServiciosCat = $categorias->sum('servicios_count');
      $totalEmpleosCat = $conteoVacantes->sum();
      $panelInicial = $categoriaVacanteId ? 'empleos' : 'servicios';
    @endphp
    <div class="offcanvas offcanvas-end cat-off" tabindex="-1" id="panelCategorias">

      <div class="offcanvas-header cat-head">
        <span class="cat-head-ico"><i class="bi bi-grid-fill"></i></span>
        <div class="flex-grow-1"><strong>Categorías</strong><small>Encuentra lo que buscas más rápido</small></div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
      </div>

      <div class="cat-tabs" role="tablist">
        <button type="button" class="cat-tab {{ $panelInicial === 'servicios' ? 'activo' : '' }}" data-cat="servicios" role="tab">
          <i class="bi bi-tools"></i> Servicios <span>{{ $totalServiciosCat }}</span>
        </button>
        <button type="button" class="cat-tab {{ $panelInicial === 'empleos' ? 'activo' : '' }}" data-cat="empleos" role="tab">
          <i class="bi bi-briefcase-fill"></i> Empleos <span>{{ $totalEmpleosCat }}</span>
        </button>
      </div>

      <div class="cat-buscar">
        <i class="bi bi-search"></i>
        <input type="text" id="catBuscar" placeholder="Buscar categoría…" autocomplete="off">
      </div>

      <div class="offcanvas-body cat-body">

        <!-- Categorías de SERVICIOS -->
        <div class="cat-lista {{ $panelInicial === 'servicios' ? 'activo' : '' }}" data-lista="servicios">
          <a href="/#resultados" class="cat-item cat-todas {{ !$categoriaId ? 'actual' : '' }}">
            <span class="cat-ico"><i class="bi bi-grid-3x3-gap-fill"></i></span>
            <span class="cat-nom">Todos los servicios</span>
            <span class="cat-n">{{ $totalServiciosCat }}</span>
          </a>
          @foreach ($categorias as $cat)
            @php $icono = $iconosCategoria[$cat->nombre] ?? ['icon' => 'bi-briefcase-fill']; @endphp
            <a href="/?categoria_id={{ $cat->id }}#resultados"
              class="cat-item {{ (string) $categoriaId === (string) $cat->id ? 'actual' : '' }} {{ $cat->servicios_count ? '' : 'vacia' }}"
              data-nombre="{{ \Illuminate\Support\Str::lower($cat->nombre) }}">
              <span class="cat-ico"><i class="bi {{ $icono['icon'] }}"></i></span>
              <span class="cat-nom">{{ $cat->nombre }}</span>
              <span class="cat-n">{{ $cat->servicios_count }}</span>
            </a>
          @endforeach
        </div>

        <!-- Categorías de EMPLEOS -->
        <div class="cat-lista {{ $panelInicial === 'empleos' ? 'activo' : '' }}" data-lista="empleos">
          <a href="/#listVacantes" class="cat-item cat-todas {{ !$categoriaVacanteId ? 'actual' : '' }}">
            <span class="cat-ico"><i class="bi bi-grid-3x3-gap-fill"></i></span>
            <span class="cat-nom">Todos los empleos</span>
            <span class="cat-n">{{ $totalEmpleosCat }}</span>
          </a>
          @foreach ($categorias as $cat)
            @php
              $icono = $iconosCategoria[$cat->nombre] ?? ['icon' => 'bi-briefcase-fill'];
              $nEmpleos = (int) ($conteoVacantes[$cat->id] ?? 0);
            @endphp
            <a href="/?categoria_vacante_id={{ $cat->id }}#listVacantes"
              class="cat-item {{ (string) $categoriaVacanteId === (string) $cat->id ? 'actual' : '' }} {{ $nEmpleos ? '' : 'vacia' }}"
              data-nombre="{{ \Illuminate\Support\Str::lower($cat->nombre) }}">
              <span class="cat-ico"><i class="bi {{ $icono['icon'] }}"></i></span>
              <span class="cat-nom">{{ $cat->nombre }}</span>
              <span class="cat-n">{{ $nEmpleos }}</span>
            </a>
          @endforeach
        </div>

        <p class="cat-sin" id="catSin" hidden>No encontramos esa categoría.</p>
      </div>
    </div>

    <script>
      (function () {
        var panel = document.getElementById('panelCategorias');
        if (!panel) return;
        var tabs = panel.querySelectorAll('.cat-tab');
        var listas = panel.querySelectorAll('.cat-lista');
        var buscar = document.getElementById('catBuscar');
        var sin = document.getElementById('catSin');

        function filtrar() {
          var t = (buscar.value || '').toLowerCase().trim();
          var hay = 0;
          panel.querySelectorAll('.cat-lista.activo .cat-item[data-nombre]').forEach(function (a) {
            var ok = !t || a.getAttribute('data-nombre').indexOf(t) !== -1;
            a.style.display = ok ? '' : 'none';
            if (ok) hay++;
          });
          panel.querySelectorAll('.cat-lista.activo .cat-todas').forEach(function (a) { a.style.display = t ? 'none' : ''; });
          sin.hidden = !(t && hay === 0);
        }

        tabs.forEach(function (tab) {
          tab.addEventListener('click', function () {
            var cual = tab.getAttribute('data-cat');
            tabs.forEach(function (x) { x.classList.toggle('activo', x === tab); });
            listas.forEach(function (l) { l.classList.toggle('activo', l.getAttribute('data-lista') === cual); });
            filtrar();
          });
        });
        buscar.addEventListener('input', filtrar);
      })();
    </script>

      <!-- FAVORITOS MOBILE -->
      <div class="offcanvas offcanvas-end fav-off" tabindex="-1" id="panelFavoritos">
        <div class="offcanvas-header fav-head">
          <span class="fav-head-ico"><i class="bi bi-heart-fill"></i></span>
          <div class="flex-grow-1"><strong>Mis favoritos</strong><small>Los servicios que guardaste</small></div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>
        <div class="offcanvas-body" id="favItemsMobile">
          No tienes favoritos aún.
        </div>
        <div class="fav-pie">
          <button type="button" class="fav-vaciar" id="clearFavoritesMobile"><i class="bi bi-trash3"></i> Vaciar favoritos</button>
        </div>
      </div>


      <footer class="footer-pro mt-5">
        <div class="container py-5">

          <div class="row g-4">

            <!-- Marca -->
            <div class="col-md-4 text-center text-md-start">
              <h4 class="fw-bold text-white">¡SINTECZATE!</h4>
              <p class="text-light">
                Conectamos personas que ofrecen y buscan servicios de forma rápida y segura aqui en Zacapoaxtla.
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
          <div class="text-center text-light small py-3">
            © 2026 ¡SINTECZATE! | Todos los derechos reservados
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


    <!--=====================================
	JS PERSONALIZADO
	======================================-->
    <script src="{{ asset('js/main.js') }}"></script>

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


    <script>
      // ===== "¿Cómo funciona?": oculto hasta que se toca el enlace =====
      document.addEventListener('DOMContentLoaded', function () {
        const seccion = document.getElementById('comoFunciona');
        if (!seccion) return;
        const enlaces = document.querySelectorAll('a[href="#comoFunciona"]');

        function alternar(abrir) {
          seccion.classList.toggle('abierto', abrir);
          enlaces.forEach(function (a) { a.setAttribute('aria-expanded', abrir ? 'true' : 'false'); });
          if (abrir) seccion.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        enlaces.forEach(function (a) {
          a.addEventListener('click', function (e) {
            e.preventDefault();
            alternar(!seccion.classList.contains('abierto'));
          });
        });

        // siempre empieza oculto; si la dirección trae #comoFunciona, se limpia
        if (location.hash === '#comoFunciona' && window.history && history.replaceState) {
          history.replaceState(null, '', location.pathname + location.search);
        }
      });
    </script>


    <script>
      // ===== Burbuja flotante de negocios (celular/tablet): aparece de rato en rato =====
      document.addEventListener('DOMContentLoaded', function () {
        const anuncios = @json($anunciosBurbuja);

        if (!anuncios.length) return;
        if (!window.matchMedia('(max-width: 1200px)').matches) return;

        let indice = 0;
        try { indice = parseInt(localStorage.getItem('burbujaAnuncioIndice') || '0', 10) || 0; } catch (e) {}

        function abrirModal(a) {
          const modal = document.getElementById('modalAnuncio');
          if (!modal) return;
          document.getElementById('modalAnuncioImg').src = a.imagen;
          const n = document.getElementById('modalAnuncioNombre');
          n.textContent = a.nombre || ''; n.style.display = a.nombre ? 'block' : 'none';
          const e = document.getElementById('modalAnuncioEslogan');
          e.textContent = a.eslogan || ''; e.style.display = a.eslogan ? 'block' : 'none';
          const l = document.getElementById('modalAnuncioBotonLink');
          if (a.link) { l.href = a.link; l.style.display = 'inline-flex'; } else { l.style.display = 'none'; }
          const u = document.getElementById('modalAnuncioBotonUbicacion');
          if (a.ubicacion) { u.href = a.ubicacion; u.style.display = 'inline-flex'; } else { u.style.display = 'none'; }
          modal.classList.add('activo');
        }

        function mostrarBurbuja() {
          if (document.getElementById('burbujaAnuncio')) return;
          // si el visitante ya tiene el anuncio ampliado abierto, no se encima otra burbuja
          const modal = document.getElementById('modalAnuncio');
          if (modal && modal.classList.contains('activo')) return;

          const a = anuncios[indice % anuncios.length];
          indice++;
          try { localStorage.setItem('burbujaAnuncioIndice', indice); } catch (e) {}

          const b = document.createElement('div');
          b.id = 'burbujaAnuncio';
          b.className = 'burbuja-anuncio';

          const cerrar = document.createElement('button');
          cerrar.type = 'button'; cerrar.className = 'burbuja-anuncio-cerrar';
          cerrar.setAttribute('aria-label', 'Cerrar'); cerrar.innerHTML = '&times;';

          const img = document.createElement('img');
          img.src = a.imagen; img.alt = 'Negocio destacado';

          const txt = document.createElement('div');
          txt.className = 'burbuja-anuncio-texto';
          const small = document.createElement('small'); small.textContent = 'Negocio destacado';
          const strong = document.createElement('strong'); strong.textContent = a.nombre || 'Conoce este negocio';
          txt.appendChild(small); txt.appendChild(strong);

          b.appendChild(cerrar); b.appendChild(img); b.appendChild(txt);
          document.body.appendChild(b);
          requestAnimationFrame(function () { b.classList.add('mostrar'); });

          function quitar() { b.classList.remove('mostrar'); setTimeout(function () { b.remove(); }, 300); }
          const auto = setTimeout(quitar, 15000);

          cerrar.addEventListener('click', function (ev) { ev.stopPropagation(); clearTimeout(auto); quitar(); });
          b.addEventListener('click', function () { clearTimeout(auto); quitar(); abrirModal(a); });
        }

        // la primera a los 6 s de entrar; luego cada 60 s
        setTimeout(mostrarBurbuja, 6000);
        setInterval(mostrarBurbuja, 60000);
      });
    </script>

    <script>
      // ===== Pestañas Servicios | Trabajos =====
      document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.tab-home');
        const barra = document.getElementById('tabsHome');
        if (!tabs.length || !barra) return;

        function activar(id, irArriba) {
          tabs.forEach(function (t) {
            const on = t.dataset.target === id;
            t.classList.toggle('activo', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
          });
          document.querySelectorAll('.panel-home').forEach(function (p) {
            p.classList.toggle('activo', p.id === id);
          });
          try { sessionStorage.setItem('tabHome', id); } catch (e) {}
          if (irArriba === true) barra.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        tabs.forEach(function (t) {
          t.addEventListener('click', function () { activar(t.dataset.target, false); });
        });

        // las tarjetas "Busco un servicio" / "Busco trabajo" del encabezado abren su pestaña
        document.querySelectorAll('a[href="#listProducts"], a[href="#listVacantes"]').forEach(function (a) {
          a.addEventListener('click', function (e) {
            e.preventDefault();
            activar(a.getAttribute('href').slice(1), true);
          });
        });

        // si la dirección trae #listVacantes (o #listProducts / #resultados), abre esa pestaña
        if (location.hash === '#listVacantes') {
          activar('listVacantes', false);
          barra.scrollIntoView({ block: 'start' });
        } else if (location.hash === '#listProducts' || location.hash === '#resultados') {
          activar('listProducts', false);
        }

        // ===== Al REGRESAR desde un servicio o trabajo: vuelve a la misma pestaña y a la misma altura =====
        var nav = performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
        if (nav && nav.type === 'back_forward') {
          try {
            var tabGuardada = sessionStorage.getItem('tabHome');
            if (tabGuardada && !location.hash) activar(tabGuardada, false);
            var y = parseInt(sessionStorage.getItem('scrollHome') || '0', 10);
            if (y > 0) {
              if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
              window.scrollTo(0, y);
              requestAnimationFrame(function () { window.scrollTo(0, y); });
              window.addEventListener('load', function () { window.scrollTo(0, y); });
              setTimeout(function () { window.scrollTo(0, y); }, 400);
            }
          } catch (e) {}
        }
        // guarda la altura al salir de la página
        window.addEventListener('pagehide', function () {
          try { sessionStorage.setItem('scrollHome', String(window.scrollY || 0)); } catch (e) {}
        });
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"></script>

    <script src="{{ asset('assets/usuario/js/asistente-voz.js') }}" defer></script>
</body>

</html>
