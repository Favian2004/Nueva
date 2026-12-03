<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Acerca de</title>
  <!-- Font Awesome para iconos (alternativa a los iconos personalizados) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Estilos propios -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/anuncio-negocio.css') }}">
  <!-- Para Android/Chrome -->
  <link rel="icon" href="{{ asset('img/template/acer.png') }}" type="image/png" sizes="192x192">

  <style>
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

    /* ===== ACERCA DE (diseño nuevo) ===== */
    .ab-hero { position: relative; overflow: hidden; color: #fff; text-align: center; padding: 64px 0 56px;
      background: radial-gradient(circle at 15% 20%, rgba(255,179,71,.35), transparent 45%),
                  radial-gradient(circle at 90% 80%, rgba(255,122,24,.30), transparent 40%),
                  linear-gradient(120deg, #5e0a20, #8a1232 55%, #a3173d); }
    .ab-hero .chip { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.3);
      padding: 6px 16px; border-radius: 30px; font-weight: 600; font-size: 14px; margin-bottom: 16px; }
    .ab-hero h1 { font-weight: 800; font-size: clamp(30px, 5vw, 46px); margin-bottom: 10px; }
    .ab-hero p.lead { font-size: clamp(16px, 2.4vw, 20px); max-width: 640px; margin: 0 auto 22px; opacity: .95; }
    .ab-hero .btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    .ab-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 30px; font-weight: 700; font-size: 16px; text-decoration: none; transition: .2s; }
    .ab-btn.claro { background: #fff; color: #6b1021; }
    .ab-btn.claro:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,.25); color: #6b1021; }
    .ab-btn-reg { position: relative; overflow: hidden; font-weight: 900; box-shadow: 0 10px 26px rgba(50,8,20,.35), 0 0 0 0 rgba(255,255,255,.6); animation: abPulso 2.6s ease-in-out infinite; }
    .ab-btn-reg::after { content: ""; position: absolute; top: 0; bottom: 0; width: 50px; left: -80px; transform: skewX(-22deg); background: linear-gradient(90deg, transparent, rgba(243,143,58,.45), transparent); animation: abBrillo 3.8s ease-in-out infinite; }
    .ab-btn-reg:hover { animation-play-state: paused; }
    @keyframes abPulso { 0%,100% { box-shadow: 0 10px 26px rgba(50,8,20,.35), 0 0 0 0 rgba(255,255,255,.55); } 50% { box-shadow: 0 10px 26px rgba(50,8,20,.35), 0 0 0 14px rgba(255,255,255,0); } }
    @keyframes abBrillo { 0%,55% { left: -80px; } 100% { left: 120%; } }
    @media (prefers-reduced-motion: reduce) { .ab-btn-reg, .ab-btn-reg::after { animation: none; } }
    .ab-btn.borde { border: 2px solid rgba(255,255,255,.7); color: #fff; }
    .ab-btn.borde:hover { background: rgba(255,255,255,.15); color: #fff; }
    .ab-btn.naranja { background: linear-gradient(45deg, #ff7a18, #ffb347); color: #fff; box-shadow: 0 4px 14px rgba(255,122,24,.35); }
    .ab-btn.naranja:hover { transform: translateY(-2px); color: #fff; }
    .ab-pills { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-top: 28px; }
    .ab-pills span { background: rgba(0,0,0,.22); border-radius: 30px; padding: 7px 16px; font-size: 14px; font-weight: 600; }
    .ab-pills i { color: #ffb347; margin-right: 6px; }

    .ab-sec { padding: 56px 0; }
    .ab-sec.crema { background: #fdf6ee; }
    .ab-tit { text-align: center; font-weight: 800; font-size: clamp(24px, 3.6vw, 32px); color: #1a1a2e; margin-bottom: 6px; }
    .ab-tit::after { content: ""; display: block; width: 64px; height: 4px; border-radius: 4px; background: linear-gradient(45deg, #ff7a18, #ffb347); margin: 10px auto 0; }
    .ab-sub { text-align: center; color: #777; font-size: 16px; max-width: 640px; margin: 12px auto 34px; }

    .ab-historia p { font-size: 17px; line-height: 1.7; color: #444; text-align: justify; }
    .ab-historia .resalte { border-left: 5px solid #ff7a18; background: #fff7ef; border-radius: 0 12px 12px 0; padding: 14px 18px; font-weight: 600; color: #6b1021; }
    .ab-foto { position: relative; }
    .ab-foto img { border-radius: 22px; box-shadow: 0 12px 30px rgba(0,0,0,.18); width: 100%; }
    .ab-foto .sello { position: absolute; left: -10px; bottom: -14px; background: linear-gradient(45deg, #ff7a18, #ffb347); color: #fff; border-radius: 16px; padding: 10px 16px; font-weight: 800; box-shadow: 0 8px 20px rgba(255,122,24,.4); }

    .ab-problemas { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .ab-prob { background: #fff; border-radius: 18px; padding: 24px 20px; box-shadow: 0 6px 20px rgba(0,0,0,.07); border-top: 5px solid #8a1232; }
    .ab-prob .ic { width: 52px; height: 52px; border-radius: 14px; background: #fdecee; color: #8a1232; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 12px; }
    .ab-prob h4 { font-size: 18px; font-weight: 800; color: #1a1a2e; margin-bottom: 6px; }
    .ab-prob p { font-size: 15.5px; color: #555; margin: 0 0 10px; line-height: 1.55; }
    .ab-prob .sol { display: flex; gap: 8px; align-items: flex-start; background: #eaf8ee; color: #1d5c32; border-radius: 10px; padding: 9px 12px; font-size: 14.5px; font-weight: 600; line-height: 1.4; }
    .ab-prob .sol i { margin-top: 2px; }

    .ab-mvv { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .ab-card { background: #fff; border-radius: 18px; padding: 28px 22px; text-align: center; box-shadow: 0 6px 20px rgba(0,0,0,.07); transition: .25s; height: 100%; }
    .ab-card:hover { transform: translateY(-5px); box-shadow: 0 12px 28px rgba(0,0,0,.12); }
    .ab-card .ic { width: 66px; height: 66px; border-radius: 50%; margin: 0 auto 14px; background: linear-gradient(135deg, #ff7a18, #ffb347); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 30px; }
    .ab-card h3 { font-weight: 800; font-size: 21px; color: #6b1021; margin-bottom: 8px; }
    .ab-card p { font-size: 16px; color: #555; line-height: 1.6; margin: 0; }

    .ab-pasos { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; position: relative; }
    .ab-paso { background: #fff; border-radius: 18px; padding: 30px 20px 22px; text-align: center; box-shadow: 0 6px 20px rgba(0,0,0,.07); position: relative; }
    .ab-paso .n { position: absolute; top: -16px; left: 50%; transform: translateX(-50%); width: 36px; height: 36px; border-radius: 50%; background: #6b1021; color: #fff; font-weight: 800; display: flex; align-items: center; justify-content: center; border: 4px solid #fdf6ee; }
    .ab-paso .ic { font-size: 40px; color: #ff7a18; margin-bottom: 8px; }
    .ab-paso h4 { font-weight: 800; font-size: 19px; color: #1a1a2e; }
    .ab-paso p { font-size: 15.5px; color: #555; margin: 0; line-height: 1.55; }

    .ab-feat { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .ab-f { display: flex; gap: 14px; background: #fff; border: 1px solid #f0e4d4; border-radius: 16px; padding: 18px 16px; transition: .25s; }
    .ab-f:hover { border-color: #ff7a18; box-shadow: 0 8px 22px rgba(255,122,24,.15); transform: translateY(-3px); }
    .ab-f .ic { min-width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, #8a1232, #a3173d); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 21px; }
    .ab-f h5 { font-size: 16.5px; font-weight: 800; color: #1a1a2e; margin: 0 0 4px; }
    .ab-f p { font-size: 14.5px; color: #666; margin: 0; line-height: 1.5; }

    .ab-dos { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .ab-oferta { display: flex; gap: 18px; background: #fff; border-radius: 20px; padding: 28px 24px; box-shadow: 0 6px 22px rgba(0,0,0,.08); border-left: 6px solid #ff7a18; }
    .ab-oferta.v { border-left-color: #8a1232; }
    .ab-oferta .ic { font-size: 44px; color: #ff7a18; }
    .ab-oferta.v .ic { color: #8a1232; }
    .ab-oferta h4 { font-weight: 800; font-size: 20px; color: #1a1a2e; }
    .ab-oferta p { font-size: 16px; color: #555; line-height: 1.6; }

    .ab-itst { display: flex; align-items: center; gap: 22px; background: linear-gradient(135deg, #6b1021, #b12d25); color: #fff; border-radius: 22px; padding: 28px 30px; box-shadow: 0 10px 28px rgba(107,16,33,.25); }
    .ab-itst .ic { font-size: 54px; opacity: .9; }
    .ab-itst h4 { font-weight: 800; margin-bottom: 6px; }
    .ab-itst p { margin: 0; font-size: 16px; line-height: 1.6; opacity: .95; }

    @media (max-width: 991px) {
      .ab-problemas, .ab-mvv, .ab-pasos, .ab-feat { grid-template-columns: repeat(2, 1fr); }
      .ab-pasos { row-gap: 30px; }
    }
    @media (max-width: 640px) {
      .ab-sec { padding: 40px 0; }
      .ab-hero { padding: 46px 0 40px; }
      .ab-problemas, .ab-mvv, .ab-pasos, .ab-feat, .ab-dos { grid-template-columns: 1fr; }
      .ab-historia p { text-align: left; font-size: 16.5px; }
      .ab-foto .sello { left: 8px; }
      .ab-oferta { flex-direction: column; gap: 8px; }
      .ab-itst { flex-direction: column; text-align: center; padding: 24px 18px; }
      .ab-btn { width: 100%; justify-content: center; }
    }

    /* ===== CELULAR: globitos + una sección a la vez (menos scroll) ===== */
    .ab-lanz, .ab-hint, .ab-fdet { display: none; }

    @media (max-width: 768px) {
      /* Cabecera más compacta */
      .ab-hero { padding: 30px 0 26px; }
      .ab-hero .chip { font-size: 12.5px; padding: 5px 13px; margin-bottom: 10px; }
      .ab-hero h1 { font-size: 27px; margin-bottom: 8px; }
      .ab-hero p.lead { font-size: 14.5px; line-height: 1.45; margin-bottom: 16px; }
      .ab-hero .btns { flex-wrap: nowrap; gap: 8px; }
      .ab-hero .ab-btn { width: auto; flex: 1 1 0; justify-content: center; padding: 11px 10px; font-size: 13.5px; white-space: nowrap; }
      .ab-pills { flex-wrap: nowrap; justify-content: flex-start; overflow-x: auto; gap: 8px; margin: 16px -12px 0; padding: 2px 12px 4px; scrollbar-width: none; }
      .ab-pills::-webkit-scrollbar { display: none; }
      .ab-pills span { flex: 0 0 auto; padding: 6px 13px; font-size: 12.5px; white-space: nowrap; }

      /* Menú de globitos: toca uno y se abre esa sección desde abajo */
      .ab-tabs-on .ab-lanz { display: block; padding: 18px 12px 26px; background: linear-gradient(#fff, #fdf6ee); }
      .ab-lanz-tit { text-align: center; font-size: 19px; font-weight: 900; color: #6b1021; margin: 0 0 2px; }
      .ab-lanz-sub { text-align: center; font-size: 13.5px; color: #8a6a5a; margin: 0 0 14px; }
      .ab-lanz-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
      .ab-lz { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 3px; text-align: left; padding: 14px 12px 12px;
        border-radius: 18px; border: 1.5px solid #f3e2d6; background: #fff; box-shadow: 0 6px 16px rgba(107,16,33,.08);
        opacity: 0; animation: abLz .45s ease-out forwards; -webkit-tap-highlight-color: transparent; transition: transform .15s; }
      .ab-lz:active { transform: scale(.96); }
      .ab-lz:nth-child(1){animation-delay:.03s} .ab-lz:nth-child(2){animation-delay:.08s} .ab-lz:nth-child(3){animation-delay:.13s}
      .ab-lz:nth-child(4){animation-delay:.18s} .ab-lz:nth-child(5){animation-delay:.23s} .ab-lz:nth-child(6){animation-delay:.28s} .ab-lz:nth-child(7){animation-delay:.33s}
      @keyframes abLz { from { opacity: 0; transform: translateY(14px) scale(.96); } to { opacity: 1; transform: none; } }
      .ab-lz .ic { width: 42px; height: 42px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff;
        background: linear-gradient(135deg, #8a1232, #b12d25); margin-bottom: 6px; box-shadow: 0 5px 12px rgba(138,18,50,.28); }
      .ab-lz:nth-child(even) .ic { background: linear-gradient(135deg, #ff7a18, #ffa94d); box-shadow: 0 5px 12px rgba(255,122,24,.32); }
      .ab-lz strong { font-size: 15px; line-height: 1.15; color: #2b1a1f; font-weight: 800; }
      .ab-lz small { font-size: 12.5px; line-height: 1.25; color: #8a7a74; }
      .ab-lz .go { position: absolute; top: 14px; right: 12px; font-size: 14px; color: #d9b9a8; }
      .ab-lz.ancho { grid-column: 1 / -1; flex-direction: row; align-items: center; gap: 12px; padding: 12px 14px; }
      .ab-lz.ancho .ic { margin: 0; flex: 0 0 42px; }
      .ab-lz.ancho .tx { display: flex; flex-direction: column; gap: 2px; }
      .ab-lz.ancho .go { top: 50%; transform: translateY(-50%); }

      /* Las secciones se esconden y se muestran dentro de la ventana inferior */
      .ab-tabs-on .ab-panel { display: none; }
      .ab-sheet-body .ab-panel { display: block !important; }

      .ab-sec { padding: 24px 0 28px; }
      .ab-tit { font-size: 22px; }
      .ab-sub { font-size: 14px; margin: 8px auto 16px; }

      /* Historia: corta, con "leer más" */
      .ab-historia h2 { font-size: 21px; }
      .ab-historia p { font-size: 15.5px; line-height: 1.6; }
      .ab-foto img { height: 190px; object-fit: cover; }

      /* Tarjetas que se deslizan de lado (en vez de apilarse) */
      .ab-hint { display: block; margin: -4px 0 10px; text-align: center; font-size: 12.5px; font-weight: 700; color: #a56a45; }
      .ab-problemas, .ab-mvv { display: flex !important; overflow-x: auto; gap: 12px; margin: 0 -12px; padding: 4px 12px 14px; scroll-snap-type: x mandatory; scrollbar-width: none; }
      .ab-problemas::-webkit-scrollbar, .ab-mvv::-webkit-scrollbar { display: none; }
      .ab-problemas > *, .ab-mvv > * { flex: 0 0 84%; scroll-snap-align: center; }
      .ab-prob, .ab-card { padding: 20px 16px; }
      .ab-prob h4 { font-size: 17px; }
      .ab-prob p, .ab-card p { font-size: 14.5px; }
      .ab-card .ic { width: 56px; height: 56px; font-size: 26px; }

      /* Pasos: lista corta */
      .ab-pasos { grid-template-columns: 1fr !important; gap: 10px; row-gap: 10px; }
      .ab-paso { display: flex; align-items: flex-start; gap: 12px; text-align: left; padding: 14px; }
      .ab-paso .n { position: static; transform: none; flex: 0 0 34px; width: 34px; height: 34px; border: 0; background: linear-gradient(135deg,#ff7a18,#ffb347); }
      .ab-paso .ic { display: none; }
      .ab-paso h4 { font-size: 16.5px; margin-bottom: 2px; }
      .ab-paso p { font-size: 14px; }

      /* Qué incluye: 3 globitos por fila, el texto se muestra al tocar */
      .ab-feat { grid-template-columns: repeat(3, 1fr) !important; gap: 8px; }
      .ab-f { flex-direction: column; align-items: center; text-align: center; gap: 6px; padding: 12px 4px 10px; cursor: pointer; border-radius: 16px; }
      .ab-f .ic { min-width: 44px; width: 44px; height: 44px; font-size: 20px; }
      .ab-f h5 { font-size: 11.5px; line-height: 1.2; margin: 0; }
      .ab-f > div:last-child p { display: none; }
      .ab-f.sel { border-color: #ff7a18; box-shadow: 0 0 0 2px rgba(255,122,24,.30); background: #fff7ef; }
      .ab-fdet { display: block; margin-top: 12px; padding: 14px 16px; border-radius: 16px; background: #fff; border: 1.5px solid #ffd2a8; box-shadow: 0 6px 16px rgba(255,122,24,.14); }
      .ab-fdet strong { display: block; font-size: 16px; color: #6b1021; margin-bottom: 4px; }
      .ab-fdet span { font-size: 14.5px; color: #555; line-height: 1.5; }

      /* Para quién + proyecto */
      .ab-dos { gap: 12px; }
      .ab-oferta { flex-direction: row !important; gap: 12px; padding: 16px 14px; }
      .ab-oferta .ic { font-size: 32px; }
      .ab-oferta h4 { font-size: 17px; }
      .ab-oferta p { font-size: 14.5px; line-height: 1.5; }
      .ab-oferta .ab-btn { width: auto; padding: 9px 16px; font-size: 14px; }
      .ab-itst { flex-direction: row !important; text-align: left !important; gap: 14px; padding: 16px; }
      .ab-itst .ic { font-size: 34px; }
      .ab-itst h4 { font-size: 16px; }
      .ab-itst p { font-size: 13.5px; line-height: 1.5; }
    }

    /* ===== Ventana inferior (celular) ===== */
    .ab-sheet-fondo { position: fixed; inset: 0; z-index: 2000; background: rgba(20,5,10,.55); opacity: 0; visibility: hidden; transition: opacity .25s, visibility .25s; }
    .ab-sheet { position: fixed; left: 0; right: 0; bottom: 0; z-index: 2001; height: 92vh; height: 92dvh; display: flex; flex-direction: column; background: #fff;
      border-radius: 22px 22px 0 0; box-shadow: 0 -10px 40px rgba(0,0,0,.35); transform: translateY(105%); visibility: hidden;
      transition: transform .32s cubic-bezier(.22,.8,.3,1), visibility .32s; }
    .ab-sheet-abierta .ab-sheet-fondo { opacity: 1; visibility: visible; }
    .ab-sheet-abierta .ab-sheet { transform: none; visibility: visible; }
    .ab-sheet-cab { flex: 0 0 auto; padding: 8px 14px 10px; border-bottom: 1px solid #f1e6df; touch-action: none; cursor: grab; }
    .ab-sheet-asa { width: 44px; height: 5px; border-radius: 3px; background: #d8c9c2; margin: 0 auto 8px; }
    .ab-sheet-fila { display: flex; align-items: center; gap: 10px; }
    .ab-sheet-fila .ic { width: 34px; height: 34px; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; background: linear-gradient(135deg,#8a1232,#b12d25); }
    .ab-sheet-fila h3 { flex: 1; margin: 0; font-size: 17px; font-weight: 900; color: #6b1021; }
    .ab-sheet-x { width: 36px; height: 36px; border: 0; border-radius: 50%; background: #f6ece6; color: #6b1021; font-size: 18px; display: flex; align-items: center; justify-content: center; }
    .ab-sheet-body { flex: 1 1 auto; overflow-y: auto; -webkit-overflow-scrolling: touch; overscroll-behavior: contain; }
    .ab-sheet-body .ab-sec:first-child { padding-top: 18px; }
    .ab-sheet-pie { flex: 0 0 auto; display: flex; align-items: center; gap: 8px; padding: 10px 12px calc(10px + env(safe-area-inset-bottom)); border-top: 1px solid #f1e6df; background: #fff; }
    .ab-sheet-pie button { flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 11px 8px; border-radius: 14px; font-weight: 800; font-size: 14px; border: 1.5px solid #f0dcd9; background: #fff; color: #7a3b46; }
    .ab-sheet-pie button.sig { color: #fff; border-color: transparent; background: linear-gradient(135deg,#8a1232,#b12d25); box-shadow: 0 6px 14px rgba(138,18,50,.28); }
    .ab-sheet-pie button:disabled { opacity: .35; box-shadow: none; }
    .ab-sheet-pie .cnt { flex: 0 0 auto; font-size: 12.5px; font-weight: 800; color: #a08880; }
    body.ab-bloq { overflow: hidden; }
    @media (min-width: 769px) { .ab-sheet, .ab-sheet-fondo { display: none !important; } }
    @media (prefers-reduced-motion: reduce) { .ab-lz { animation: none; opacity: 1; } .ab-sheet, .ab-sheet-fondo { transition: none; } }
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

    <!-- Barra de navegación Menu1 -->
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
              <a class="nav-link active" href="/acerca-de">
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



    <!-- CONTENIDO DE ACERCA DE -->

    <!-- Hero -->
    <section class="ab-hero">
      <div class="container">
        <span class="chip"><i class="bi bi-geo-alt-fill"></i> Hecho en Zacapoaxtla, Puebla</span>
        <h1>Acerca de ¡SINTECZATE!</h1>
        <p class="lead">Una plataforma web para que la gente de Zacapoaxtla ofrezca y contrate servicios y oficios, y encuentre oportunidades de trabajo sin salir de su comunidad.</p>
        <div class="btns">
          <a href="/acceso?modo=registro" class="ab-btn claro ab-btn-reg"><i class="bi bi-person-plus-fill"></i> Crear mi cuenta gratis</a>
          <a href="#como-funciona" class="ab-btn borde"><i class="bi bi-play-circle"></i> ¿Cómo funciona?</a>
        </div>
        <div class="ab-pills">
          <span><i class="bi bi-patch-check-fill"></i>Perfiles verificados</span>
          <span><i class="bi bi-star-fill"></i>Calificaciones reales</span>
          <span><i class="bi bi-arrow-left-right"></i>Modo Trabajador y Empleador</span>
          <span><i class="bi bi-shield-check"></i>Contenido moderado</span>
        </div>
      </div>
    </section>

    <!-- Menú de globitos (solo celular): cada uno abre su sección en una ventana desde abajo -->
    <nav class="ab-lanz" id="abLanz" aria-label="Secciones de Acerca de">
      <h2 class="ab-lanz-tit">¿Qué quieres conocer?</h2>
      <p class="ab-lanz-sub">Toca una opción</p>
      <div class="ab-lanz-grid">
        <button type="button" class="ab-lz" data-tab="historia"><span class="ic"><i class="bi bi-book-fill"></i></span><strong>Historia</strong><small>Cómo y por qué nació</small><i class="bi bi-chevron-right go"></i></button>
        <button type="button" class="ab-lz" data-tab="cambiamos"><span class="ic"><i class="bi bi-lightbulb-fill"></i></span><strong>Lo que cambiamos</strong><small>3 problemas, 3 soluciones</small><i class="bi bi-chevron-right go"></i></button>
        <button type="button" class="ab-lz" data-tab="define"><span class="ic"><i class="bi bi-bullseye"></i></span><strong>Misión y visión</strong><small>Lo que buscamos</small><i class="bi bi-chevron-right go"></i></button>
        <button type="button" class="ab-lz" data-tab="funciona"><span class="ic"><i class="bi bi-rocket-takeoff-fill"></i></span><strong>Cómo funciona</strong><small>En 3 pasos</small><i class="bi bi-chevron-right go"></i></button>
        <button type="button" class="ab-lz" data-tab="incluye"><span class="ic"><i class="bi bi-stars"></i></span><strong>Qué incluye</strong><small>9 herramientas</small><i class="bi bi-chevron-right go"></i></button>
        <button type="button" class="ab-lz" data-tab="paraquien"><span class="ic"><i class="bi bi-people-fill"></i></span><strong>¿Para quién?</strong><small>Ofrece o contrata</small><i class="bi bi-chevron-right go"></i></button>
        <button type="button" class="ab-lz ancho" data-tab="opiniones"><span class="ic"><i class="bi bi-chat-heart-fill"></i></span><span class="tx"><strong>Opiniones</strong><small>Lo que dicen usuarios</small></span><i class="bi bi-chevron-right go"></i></button>
      </div>
    </nav>

    <!-- Historia -->
    <section class="ab-sec ab-historia ab-panel" data-panel="historia">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <h2 class="fw-bold mb-3" style="color:#1a1a2e;">¿Cómo y por qué nació esta página?</h2>
            <p>En Zacapoaxtla hay mucha gente que sabe hacer cosas valiosas: albañiles, plomeros, costureras, cocineras, mecánicos, artesanos y profesionistas. Pero <strong>muchos no tenían un espacio digital donde darse a conocer</strong>, y quienes necesitaban contratar a alguien <strong>no siempre sabían a quién recurrir</strong> dentro de su propia comunidad.</p>
            <p class="ab-mas">Esa conexión se daba de manera informal: sin un lugar donde comparar opciones, leer opiniones de otros clientes o confirmar quién es la otra persona. Y las plataformas de empleo que existen están pensadas para ciudades grandes, sin distinguir los <strong>oficios tradicionales</strong> de los servicios profesionales.</p>
            <p class="resalte">Por eso nació ¡SINTECZATE!: un punto de encuentro digital entre quien ofrece un servicio y quien lo necesita, dentro del propio municipio.</p>
          </div>
          <div class="col-lg-6">
            <div class="ab-foto">
              <img src="{{ asset('img/about/CAMPESINOS.jpg') }}" alt="Nuestra historia"
                onerror="this.src='https://via.placeholder.com/600x400?text=Nuestra+Historia'">
              <div class="sello"><i class="bi bi-heart-fill"></i> Talento local</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Problemas que resolvemos -->
    <section class="ab-sec crema ab-panel" data-panel="cambiamos">
      <div class="container">
        <h2 class="ab-tit">Lo que cambiamos</h2>
        <p class="ab-sub">Tres problemas reales de nuestra comunidad y cómo los resolvemos</p>
        <p class="ab-hint"><i class="bi bi-hand-index-thumb"></i> Desliza para ver más <i class="bi bi-arrow-right"></i></p>
        <div class="ab-problemas">
          <div class="ab-prob">
            <div class="ic"><i class="bi bi-megaphone"></i></div>
            <h4>No había dónde darse a conocer</h4>
            <p>Quien ofrece un oficio dependía del "voz a voz" para conseguir clientes.</p>
            <div class="sol"><i class="bi bi-check-circle-fill"></i> Publicas tu servicio y aparece en la página principal.</div>
          </div>
          <div class="ab-prob">
            <div class="ic"><i class="bi bi-shield-exclamation"></i></div>
            <h4>Faltaba confianza</h4>
            <p>Dejar entrar a alguien a tu casa o a tu negocio exige saber quién es y cómo trabaja.</p>
            <div class="sol"><i class="bi bi-check-circle-fill"></i> Verificación de identidad, calificaciones y reportes.</div>
          </div>
          <div class="ab-prob">
            <div class="ic"><i class="bi bi-people"></i></div>
            <h4>No se podía comparar</h4>
            <p>Muchas veces se contrataba a la única persona que se conocía, aunque hubiera otras mejores.</p>
            <div class="sol"><i class="bi bi-check-circle-fill"></i> Búsqueda y filtros para comparar opciones y precios.</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Misión, Visión, Valores -->
    <section class="ab-sec ab-panel" data-panel="define">
      <div class="container">
        <h2 class="ab-tit">Lo que nos define</h2>
        <p class="ab-sub">Lo que buscamos y en lo que creemos</p>
        <p class="ab-hint"><i class="bi bi-hand-index-thumb"></i> Desliza para ver más <i class="bi bi-arrow-right"></i></p>
        <div class="ab-mvv">
          <div class="ab-card">
            <div class="ic"><i class="bi bi-bullseye"></i></div>
            <h3>Misión</h3>
            <p>Que los habitantes de Zacapoaxtla puedan ofrecer y contratar servicios profesionales y oficios tradicionales de forma sencilla y segura, facilitando la vinculación laboral local y dando visibilidad a los oficios característicos de la región.</p>
          </div>
          <div class="ab-card">
            <div class="ic"><i class="bi bi-eye"></i></div>
            <h3>Visión</h3>
            <p>Ser la plataforma de referencia para encontrar empleo y servicios locales, ayudando a que la economía de Zacapoaxtla y sus alrededores crezca desde adentro.</p>
          </div>
          <div class="ab-card">
            <div class="ic"><i class="bi bi-heart"></i></div>
            <h3>Valores</h3>
            <p>Confianza, transparencia, calidad y compromiso con nuestra comunidad, con orgullo por los oficios y tradiciones de nuestra región.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Cómo funciona -->
    <section class="ab-sec crema ab-panel" data-panel="funciona" id="como-funciona">
      <div class="container">
        <h2 class="ab-tit">¿Cómo funciona?</h2>
        <p class="ab-sub">Con una sola cuenta puedes ofrecer tu trabajo y también contratar a otros</p>
        <div class="ab-pasos">
          <div class="ab-paso"><span class="n">1</span><div class="ic"><i class="bi bi-person-plus-fill"></i></div><h4>Crea tu cuenta</h4><p>Regístrate gratis con tu correo o con Google y confirma tu correo electrónico.</p></div>
          <div class="ab-paso"><span class="n">2</span><div class="ic"><i class="bi bi-toggle-on"></i></div><h4>Elige tu modo</h4><p><strong>Trabajador</strong> para publicar tus servicios, o <strong>Empleador</strong> para buscar y contratar. Puedes cambiar cuando quieras.</p></div>
          <div class="ab-paso"><span class="n">3</span><div class="ic"><i class="bi bi-handshake"></i></div><h4>Conecta y califica</h4><p>Ponte de acuerdo con la otra persona y, al terminar el trabajo, deja tu calificación.</p></div>
        </div>
        <div class="text-center mt-4"><a href="/servicio-cliente#manual" class="ab-btn naranja"><i class="bi bi-journal-text"></i> Ver el manual de usuario</a></div>
      </div>
    </section>

    <!-- Qué incluye -->
    <section class="ab-sec ab-panel" data-panel="incluye">
      <div class="container">
        <h2 class="ab-tit">Lo que incluye la plataforma</h2>
        <p class="ab-sub">Todo en un mismo lugar, pensado para Zacapoaxtla</p>
        <div class="ab-feat">
          <div class="ab-f"><div class="ic"><i class="bi bi-arrow-left-right"></i></div><div><h5>Una cuenta, dos modos</h5><p>Ofrece tus servicios y contrata a alguien más sin necesitar dos cuentas.</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-search"></i></div><div><h5>Búsqueda y filtros</h5><p>Encuentra rápido por categoría, subcategoría o palabra clave.</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-briefcase"></i></div><div><h5>Servicios y vacantes</h5><p>Publica lo que sabes hacer o el trabajo que necesitas cubrir.</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-patch-check"></i></div><div><h5>Verificación de identidad</h5><p>Sube tu INE y una selfie, y obtén la insignia "Verificado".</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-star"></i></div><div><h5>Calificaciones reales</h5><p>Solo califican quienes de verdad contrataron el servicio, para evitar opiniones falsas.</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-file-earmark-person"></i></div><div><h5>Currículum y solicitud de empleo</h5><p>Se genera por cada servicio publicado o postulación enviada, en ambos modos.</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-flag"></i></div><div><h5>Reportes y moderación</h5><p>Un panel de administración revisa publicaciones y reportes para mantener todo confiable.</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-graph-up-arrow"></i></div><div><h5>Pronóstico de demanda</h5><p>Muestra qué categorías y oficios se piden más, y en qué días.</p></div></div>
          <div class="ab-f"><div class="ic"><i class="bi bi-shop"></i></div><div><h5>Anuncios para negocios</h5><p>Los negocios de la región pueden destacar en la página principal.</p></div></div>
        </div>
        <div class="ab-fdet" id="abFDet" aria-live="polite"></div>
      </div>
    </section>

    <!-- Qué ofrecemos -->
    <section class="ab-sec crema ab-panel" data-panel="paraquien">
      <div class="container">
        <h2 class="ab-tit">¿Para quién es?</h2>
        <p class="ab-sub">Si vives o trabajas en Zacapoaxtla y sus alrededores, es para ti</p>
        <div class="ab-dos">
          <div class="ab-oferta">
            <i class="bi bi-person-workspace ic"></i>
            <div>
              <h4>Para quienes ofrecen su trabajo</h4>
              <p>Publica tus servicios u oficios, date a conocer y encuentra clientes que necesitan justo lo que tú sabes hacer. Gana reputación con cada trabajo bien hecho.</p>
              <a href="/acceso" class="ab-btn naranja">Quiero ofrecer servicios</a>
            </div>
          </div>
          <div class="ab-oferta v">
            <i class="bi bi-people ic"></i>
            <div>
              <h4>Para quienes buscan contratar</h4>
              <p>Encuentra personas de tu zona, compara opciones, revisa sus calificaciones y contrata con confianza. También puedes publicar una vacante y recibir postulaciones.</p>
              <a href="/acceso" class="ab-btn naranja">Quiero contratar</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Proyecto institucional -->
    <section class="ab-sec ab-panel" data-panel="paraquien" style="padding-top:40px;">
      <div class="container">
        <div class="ab-itst">
          <i class="bi bi-mortarboard-fill ic"></i>
          <div>
            <h4>Un proyecto desarrollado en nuestra región</h4>
            <p>¡SINTECZATE! se desarrolla como proyecto de Residencia Profesional de Ingeniería Informática en el Instituto Tecnológico Superior de Zacapoaxtla, y se construye y mejora por etapas, probando cada función con personas reales de la comunidad.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonios -->
    <section class="ab-sec ab-panel" data-panel="opiniones" id="testimonios">
      <div class="container">
        <h2 class="ab-tit">Lo que dicen de nosotros</h2>
        <p class="ab-sub">Reseñas reales, escritas por quienes ya usan ¡SINTECZATE!</p>

        @if ($testimonios->count())
          <div class="row">
            @foreach ($testimonios as $t)
              <div class="col-md-6 mb-4">
                <div class="card border-0 shadow p-4 h-100">
                  <i class="bi bi-quote display-1 text-info opacity-25"></i>
                  @if ($t->estrellas)
                    <div class="mb-2">
                      @for ($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $t->estrellas ? '-fill' : '' }}" style="color:#ffb347;"></i>
                      @endfor
                    </div>
                  @endif
                  <p class="fs-5">"{{ $t->texto }}"</p>
                  <div class="d-flex align-items-center mt-3">
                    <i class="bi bi-person-circle fs-1 me-3 text-secondary"></i>
                    <div>
                      <h6 class="mb-0 fw-bold">{{ $t->usuario->nombre ?? 'Usuario' }}</h6>
                      <small class="text-success">Usuario de ¡SINTECZATE!</small>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="text-center text-muted mb-5">
            <i class="bi bi-chat-quote display-4 d-block mb-2 opacity-50"></i>
            Todavía no hay reseñas publicadas. ¡Sé de los primeros en dejar la tuya!
          </div>
        @endif

        <!-- Formulario para dejar tu testimonio (una sola vez, no editable) -->
        <div class="row justify-content-center mt-4">
          <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4" style="background:#fafafa;">
              @auth
                @if ($miTestimonio)
                  <h5 class="text-center fw-bold mb-3">Tu reseña</h5>
                  @if ($miTestimonio->estrellas)
                    <div class="text-center mb-2" style="font-size:1.3rem;">
                      @for ($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $miTestimonio->estrellas ? '-fill' : '' }}" style="color:#ffb347;"></i>
                      @endfor
                    </div>
                  @endif
                  <p class="text-center fst-italic">"{{ $miTestimonio->texto }}"</p>
                  <p class="text-center mb-0">
                    @if ($miTestimonio->estado === 'pendiente')
                      <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> En revisión</span>
                    @elseif ($miTestimonio->estado === 'aprobado')
                      <span class="badge bg-success"><i class="bi bi-check-circle"></i> Publicada</span>
                    @else
                      <span class="badge bg-danger"><i class="bi bi-x-circle"></i> No aprobada</span>
                    @endif
                  </p>
                  <p class="text-center text-muted small mt-2 mb-0">Ya enviaste tu reseña — no se puede editar ni eliminar.</p>
                @else
                  <h5 class="text-center fw-bold mb-3">Deja tu reseña de ¡SINTECZATE!</h5>
                  <p class="text-center text-muted small">Solo puedes enviarla una vez, así que revísala bien antes de mandarla.</p>

                  <div id="testimonioEstrellas" class="text-center mb-3" style="font-size: 1.8rem; color: #ddd; cursor: pointer;">
                    <span data-val="1">★</span><span data-val="2">★</span><span data-val="3">★</span><span data-val="4">★</span><span data-val="5">★</span>
                  </div>

                  <textarea id="testimonioTexto" class="form-control mb-3" rows="3" minlength="10" maxlength="500" placeholder="Cuéntanos tu experiencia con la plataforma (mínimo 10 caracteres)..."></textarea>

                  <div class="text-center">
                    <button type="button" class="btn dropdown-categorias" onclick="enviarTestimonio()">
                      <i class="bi bi-send"></i> Enviar reseña
                    </button>
                  </div>
                @endif
              @else
                <p class="text-center mb-2"><i class="bi bi-lock"></i> Inicia sesión para dejar tu reseña real de la plataforma.</p>
                <div class="text-center">
                  <a href="/acceso" class="btn dropdown-categorias">Iniciar sesión</a>
                </div>
              @endauth
            </div>
          </div>
        </div>
      </div>
    </section>

    @auth
    @if (!$miTestimonio)
    <script>
      let testimonioEstrellasVal = 0;

      function pintarEstrellasTestimonio(valor) {
        document.querySelectorAll('#testimonioEstrellas span').forEach(span => {
          span.style.color = parseInt(span.dataset.val) <= valor ? '#ffb347' : '#ddd';
        });
      }
      document.querySelectorAll('#testimonioEstrellas span').forEach(span => {
        span.addEventListener('click', function () {
          testimonioEstrellasVal = parseInt(this.dataset.val);
          pintarEstrellasTestimonio(testimonioEstrellasVal);
        });
      });

      function enviarTestimonio() {
        const texto = document.getElementById('testimonioTexto').value.trim();
        if (texto.length < 10) { alert('Escribe al menos 10 caracteres.'); return; }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        fetch('/usuario/testimonios', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ texto: texto, estrellas: testimonioEstrellasVal || null }),
        })
          .then(res => res.json().then(data => ({ ok: res.ok, data })))
          .then(({ ok, data }) => {
            if (!ok) { alert('❌ ' + (data.message || 'Ocurrió un error.')); return; }
            alert('✅ ¡Gracias! Tu reseña quedó en revisión y se publicará en cuanto la aprobemos.');
            location.reload();
          })
          .catch(() => alert('❌ Ocurrió un error de conexión.'));
      }
    </script>
    @endif
    @endauth

    <!-- Llamado a la acción -->
    <section class="py-5" style="background: #F38F3A;">
      <div class="container text-center text-white">
        <h2 class="fw-bold mb-4">¿Listo para empezar?</h2>
        <p class="lead mb-4">Únete a nuestra comunidad y encuentra lo que necesitas</p>
        <a href="/acceso" class="btn dropdown-categorias btn-lg px-4 me-2">Ofrecer Servicio</a>
        <a href="/acceso" class="btn dropdown-categorias btn-lg px-4">Contratar</a>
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

  <!-- Ventana inferior de "Acerca de" (celular) -->
  <div class="ab-sheet-fondo" id="abFondo"></div>
  <div class="ab-sheet" id="abSheet" role="dialog" aria-modal="true" aria-labelledby="abSheetTit">
    <div class="ab-sheet-cab" id="abSheetCab">
      <div class="ab-sheet-asa"></div>
      <div class="ab-sheet-fila">
        <span class="ic"><i class="bi bi-stars" id="abSheetIc"></i></span>
        <h3 id="abSheetTit">Acerca de</h3>
        <button type="button" class="ab-sheet-x" id="abSheetX" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
      </div>
    </div>
    <div class="ab-sheet-body" id="abSheetBody"></div>
    <div class="ab-sheet-pie">
      <button type="button" id="abPrev"><i class="bi bi-chevron-left"></i> Anterior</button>
      <span class="cnt" id="abCnt">1 / 7</span>
      <button type="button" class="sig" id="abNext">Siguiente <i class="bi bi-chevron-right"></i></button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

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
    // ===== Celular: menú de globitos + ventana inferior =====
    (function () {
      var cont = document.querySelector('.contenido');
      var lanz = document.getElementById('abLanz');
      var hero = document.querySelector('.ab-hero');
      var sheet = document.getElementById('abSheet');
      var fondo = document.getElementById('abFondo');
      var cuerpo = document.getElementById('abSheetBody');
      if (!cont || !lanz || !sheet) return;
      var mq = window.matchMedia('(max-width: 768px)');
      var orden = ['historia','cambiamos','define','funciona','incluye','paraquien','opiniones'];
      var info = {
        historia: ['Historia','bi-book-fill'], cambiamos: ['Lo que cambiamos','bi-lightbulb-fill'], define: ['Misión y visión','bi-bullseye'],
        funciona: ['Cómo funciona','bi-rocket-takeoff-fill'], incluye: ['Qué incluye','bi-stars'], paraquien: ['¿Para quién?','bi-people-fill'],
        opiniones: ['Opiniones','bi-chat-heart-fill']
      };
      var hashes = { '#como-funciona': 'funciona', '#testimonios': 'opiniones' };
      var actual = null, movidos = [], empujado = false, ultimoFoco = null;

      function devolver() {
        movidos.forEach(function (m) { m.marca.parentNode.insertBefore(m.el, m.marca); m.marca.parentNode.removeChild(m.marca); });
        movidos = [];
      }
      function cargar(id) {
        devolver();
        document.querySelectorAll('.ab-panel[data-panel="' + id + '"]').forEach(function (p) {
          var marca = document.createComment('ab');
          p.parentNode.insertBefore(marca, p);
          cuerpo.appendChild(p);
          movidos.push({ el: p, marca: marca });
        });
        actual = id;
        var i = orden.indexOf(id);
        document.getElementById('abSheetTit').textContent = info[id][0];
        document.getElementById('abSheetIc').className = 'bi ' + info[id][1];
        document.getElementById('abCnt').textContent = (i + 1) + ' / ' + orden.length;
        document.getElementById('abPrev').disabled = i === 0;
        var sig = document.getElementById('abNext');
        sig.disabled = i === orden.length - 1;
        cuerpo.scrollTop = 0;
      }
      function abrir(id) {
        if (!mq.matches || !info[id]) return;
        var estabaAbierta = document.body.classList.contains('ab-bloq');
        cargar(id);
        if (!estabaAbierta) {
          ultimoFoco = document.activeElement;
          document.body.classList.add('ab-bloq');
          document.documentElement.classList.add('ab-sheet-abierta');
          try { history.pushState({ ab: id }, ''); empujado = true; } catch (e) { empujado = false; }
        } else {
          try { history.replaceState({ ab: id }, ''); } catch (e) {}
        }
        try { sessionStorage.setItem('abTab', id); } catch (e) {}
      }
      function cerrarVisual() {
        document.documentElement.classList.remove('ab-sheet-abierta');
        document.body.classList.remove('ab-bloq');
        setTimeout(function () { if (!document.documentElement.classList.contains('ab-sheet-abierta')) devolver(); }, 340);
        if (ultimoFoco && ultimoFoco.focus) { try { ultimoFoco.focus({ preventScroll: true }); } catch (e) {} }
      }
      function cerrar() {
        if (!document.body.classList.contains('ab-bloq')) return;
        if (empujado) { empujado = false; try { history.back(); return; } catch (e) {} }
        cerrarVisual();
      }
      window.addEventListener('popstate', function () {
        if (document.body.classList.contains('ab-bloq')) { empujado = false; cerrarVisual(); }
      });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') cerrar(); });

      function modo() {
        cont.classList.toggle('ab-tabs-on', mq.matches);
        if (!mq.matches) { document.documentElement.classList.remove('ab-sheet-abierta'); document.body.classList.remove('ab-bloq'); devolver(); }
      }

      lanz.querySelectorAll('.ab-lz').forEach(function (b) { b.addEventListener('click', function () { abrir(b.getAttribute('data-tab')); }); });
      fondo.addEventListener('click', cerrar);
      document.getElementById('abSheetX').addEventListener('click', cerrar);
      document.getElementById('abPrev').addEventListener('click', function () { var i = orden.indexOf(actual); if (i > 0) abrir(orden[i - 1]); });
      document.getElementById('abNext').addEventListener('click', function () { var i = orden.indexOf(actual); if (i < orden.length - 1) abrir(orden[i + 1]); });

      // Deslizar hacia abajo desde la cabecera cierra la ventana
      var cab = document.getElementById('abSheetCab'), y0 = null;
      cab.addEventListener('touchstart', function (e) { y0 = e.touches[0].clientY; sheet.style.transition = 'none'; }, { passive: true });
      cab.addEventListener('touchmove', function (e) {
        if (y0 === null) return;
        var d = Math.max(0, e.touches[0].clientY - y0);
        sheet.style.transform = 'translateY(' + d + 'px)';
      }, { passive: true });
      cab.addEventListener('touchend', function (e) {
        if (y0 === null) return;
        var d = e.changedTouches[0].clientY - y0; y0 = null;
        sheet.style.transition = ''; sheet.style.transform = '';
        if (d > 90) cerrar();
      });

      // "¿Cómo funciona?" del encabezado y los enlaces con # abren su ventana
      document.querySelectorAll('a[href="#como-funciona"], a[href="#testimonios"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
          if (!mq.matches) return;
          e.preventDefault();
          abrir(hashes[a.getAttribute('href')]);
        });
      });
      window.addEventListener('hashchange', function () { if (mq.matches && hashes[location.hash]) abrir(hashes[location.hash]); });

      // "Qué incluye": al tocar un globito se muestra su explicación
      var det = document.getElementById('abFDet');
      var items = document.querySelectorAll('.ab-f');
      function mostrar(it) {
        items.forEach(function (x) { x.classList.toggle('sel', x === it); });
        var h = it.querySelector('h5'), p = it.querySelector('p');
        det.innerHTML = '';
        var st = document.createElement('strong'); st.textContent = h ? h.textContent : '';
        var sp = document.createElement('span'); sp.textContent = p ? p.textContent : '';
        det.appendChild(st); det.appendChild(sp);
      }
      if (det && items.length) {
        items.forEach(function (it) { it.addEventListener('click', function () { mostrar(it); }); });
        mostrar(items[0]);
      }

      if (mq.addEventListener) mq.addEventListener('change', modo); else if (mq.addListener) mq.addListener(modo);
      modo();
      if (mq.matches && hashes[location.hash]) setTimeout(function () { abrir(hashes[location.hash]); }, 50);
    })();
  </script>
</body>

</html>
