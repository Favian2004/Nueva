<!DOCTYPE html>
<html lang="es" class="has-aside-left has-aside-mobile-transition has-navbar-fixed-top has-aside-expanded">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Buscar Trabajo · Empleador</title>

  <link rel="stylesheet" href="{{ asset('assets/usuario/css/main.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/usuario/css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/usuario/css/switch.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/usuario/css/employer-dashboard.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.9.95/css/materialdesignicons.min.css">
  <link rel="icon" type="img/" href="{{ asset('assets/usuario/img/icono.png') }}">

  <style>
    /* =====================================================
       BUSCAR TRABAJO (modo empleador): filtro y resultados
       (estilos solo de esta página; todo empieza con "bt-")
       ===================================================== */

    /* ---------- Tarjeta del filtro ---------- */
    .bt-card {
      margin: 0 0 14px;
      padding: 24px 28px 26px;
      background: #fff;
      border: 1px solid #f1f1f1;
      border-radius: 24px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, .07);
    }

    .bt-head h3 {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0 0 4px;
      font-size: 21px;
      font-weight: 700;
      color: #ff7a18;
    }

    .bt-head p {
      margin: 0 0 18px;
      font-size: 14px;
      color: #777;
    }

    .bt-label {
      display: block;
      margin: 0 0 6px;
      font-size: 13px;
      font-weight: 700;
      color: #444;
    }

    .bt-input,
    .bt-select {
      display: block;
      width: 100%;
      height: 46px;
      padding: 0 14px;
      font-size: 15px;
      color: #333;
      background-color: #fff;
      border: 2px solid #f0f0f0;
      border-radius: 12px;
      box-shadow: none;
      transition: border-color .2s, box-shadow .2s;
    }

    .bt-input:focus,
    .bt-select:focus {
      outline: none;
      border-color: #ff7a18;
      box-shadow: 0 0 0 4px rgba(255, 122, 24, .15);
    }

    .bt-input::placeholder {
      color: #b5b5b5;
    }

    .bt-select {
      -webkit-appearance: none;
      appearance: none;
      padding-right: 38px;
      text-overflow: ellipsis;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5l5 5 5-5' fill='none' stroke='%23ff7a18' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      cursor: pointer;
    }

    .bt-icono-campo {
      position: relative;
    }

    .bt-icono-campo>i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 20px;
      color: #ff7a18;
      pointer-events: none;
    }

    .bt-icono-campo .bt-input {
      padding-left: 44px;
    }

    /* Fila de arriba: buscador + botones */
    .bt-top {
      display: grid;
      grid-template-columns: 1fr auto;
      grid-template-areas: "q buscar";
      gap: 12px;
      align-items: end;
      margin-bottom: 16px;
    }

    .bt-q {
      grid-area: q;
      min-width: 0;
    }

    .bt-btn-buscar {
      grid-area: buscar;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      height: 46px;
      min-width: 140px;
      padding: 0 22px;
      font-size: 15px;
      font-weight: 700;
      color: #fff;
      background: linear-gradient(45deg, #ff7a18, #ffb347);
      border: none;
      border-radius: 14px;
      cursor: pointer;
      transition: opacity .2s, transform .2s, box-shadow .2s;
    }

    .bt-btn-buscar:hover {
      opacity: .92;
      transform: translateY(-1px);
      box-shadow: 0 6px 14px rgba(255, 122, 0, .28);
    }

    .bt-btn-buscar i {
      font-size: 19px;
    }

    .bt-toggle {
      display: none;
      grid-area: toggle;
      align-items: center;
      justify-content: center;
      gap: 8px;
      height: 46px;
      padding: 0 16px;
      font-size: 15px;
      font-weight: 700;
      color: #ff7a00;
      background: #fff6ec;
      border: 2px solid #ffd9b3;
      border-radius: 14px;
      cursor: pointer;
    }

    .bt-toggle i {
      font-size: 19px;
    }

    .bt-toggle .bt-flecha {
      transition: transform .2s;
    }

    .bt-toggle[aria-expanded="true"] .bt-flecha {
      transform: rotate(180deg);
    }

    .bt-badge {
      min-width: 20px;
      height: 20px;
      padding: 0 6px;
      font-size: 12px;
      line-height: 20px;
      text-align: center;
      color: #fff;
      background: #ff7a00;
      border-radius: 10px;
    }

    /* Los demás filtros */
    .bt-panel {
      display: grid;
      grid-template-columns: repeat(12, minmax(0, 1fr));
      gap: 14px;
    }

    .bt-c3 {
      grid-column: span 3;
      min-width: 0;
    }

    .bt-c4 {
      grid-column: span 4;
      min-width: 0;
    }

    .bt-precios {
      display: grid;
      grid-template-columns: 1fr auto 1fr;
      align-items: center;
      gap: 8px;
    }

    .bt-guion {
      font-weight: 700;
      color: #aaa;
    }

    .bt-dinero {
      position: relative;
    }

    .bt-dinero>b {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      font-weight: 700;
      color: #ff7a18;
      pointer-events: none;
    }

    .bt-dinero .bt-input {
      padding-left: 26px;
      padding-right: 8px;
      -moz-appearance: textfield;
    }

    .bt-dinero .bt-input::-webkit-outer-spin-button,
    .bt-dinero .bt-input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    /* ---------- Resultados, atajo y filtros activos ---------- */
    .bt-resultados {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px 14px;
      margin: 0 0 10px;
      scroll-margin-top: 80px;
    }

    .bt-count {
      margin: 0;
      font-size: 15px;
      color: #666;
    }

    .bt-count strong {
      font-size: 18px;
      color: #ff7a00;
    }

    .bt-cerca {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      font-size: 14px;
      font-weight: 700;
      color: #ff7a00;
      background: #fff;
      border: 2px solid #ffd9b3;
      border-radius: 999px;
      transition: all .2s;
    }

    .bt-cerca:hover {
      color: #e56700;
      border-color: #ff7a00;
    }

    .bt-cerca.is-on {
      color: #fff;
      background: #ff7a00;
      border-color: #ff7a00;
    }

    .bt-chips {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
      margin: 0 0 14px;
    }

    .bt-chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      max-width: 100%;
      padding: 5px 6px 5px 12px;
      font-size: 13px;
      font-weight: 600;
      color: #9a4a00;
      background: #fff1e2;
      border-radius: 999px;
    }

    .bt-chip span {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .bt-chip a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex: 0 0 auto;
      width: 20px;
      height: 20px;
      font-size: 13px;
      color: #9a4a00;
      background: rgba(255, 122, 0, .18);
      border-radius: 50%;
    }

    .bt-chip a:hover {
      color: #fff;
      background: #ff7a00;
    }

    .bt-limpiar {
      font-size: 13px;
      font-weight: 700;
      color: #888;
      text-decoration: underline;
    }

    .bt-aviso {
      margin: 0 0 12px;
      padding: 10px 14px;
      font-size: 13px;
      color: #8a5a00;
      background: #fff8e6;
      border: 1px solid #ffe2a8;
      border-radius: 12px;
    }

    .bt-aviso a {
      font-weight: 700;
      color: #e56700;
      text-decoration: underline;
    }

    .bt-tag-cerca {
      display: inline-block;
      margin-left: 6px;
      padding: 1px 9px;
      font-size: 11px;
      font-weight: 700;
      color: #fff;
      background: #ff7a00;
      border-radius: 999px;
      vertical-align: middle;
    }

    .bt-vacio {
      padding: 36px 18px;
      text-align: center;
      color: #777;
      background: #fff;
      border: 2px dashed #ffd9b3;
      border-radius: 20px;
    }

    .bt-vacio i {
      display: block;
      font-size: 46px;
      line-height: 1;
      color: #ffb347;
    }

    .bt-vacio strong {
      display: block;
      margin: 8px 0 4px;
      font-size: 17px;
      color: #444;
    }

    .bt-vacio .bt-btn-vacio {
      display: inline-block;
      margin-top: 12px;
      padding: 9px 20px;
      font-weight: 700;
      color: #fff;
      background: #ff7a00;
      border-radius: 999px;
    }

    /* ---------- Pantallas medianas ---------- */
    @media (max-width: 1100px) {
      .bt-c3 {
        grid-column: span 6;
      }
    }

    /* ---------- Computadora: el buscador ocupa una sola fila y los demás filtros
       se esconden detrás del botón "Filtros" (se abren solos si hay filtros puestos) ---------- */
    @media (min-width: 769px) {
      .bt-card { padding: 14px 20px; border-radius: 20px; }
      .bt-head { display: none; }
      .bt-top {
        grid-template-columns: 1fr auto auto;
        grid-template-areas: "q toggle buscar";
        margin-bottom: 0;
      }
      .bt-toggle { display: inline-flex; }
      .bt-panel { display: none; margin-top: 14px; }
      .bt-panel.is-open { display: grid; }
    }

    /* ---------- Celular ---------- */
    @media (max-width: 768px) {
      .bt-card {
        padding: 18px 16px 20px;
        border-radius: 22px;
      }

      .bt-head h3 {
        justify-content: center;
        font-size: 19px;
      }

      .bt-head p {
        margin-bottom: 14px;
        text-align: center;
      }

      .bt-top {
        grid-template-columns: 1fr 1fr;
        grid-template-areas: "q q" "toggle buscar";
        margin-bottom: 0;
      }

      .bt-toggle {
        display: inline-flex;
      }

      .bt-btn-buscar {
        min-width: 0;
        width: 100%;
      }

      .bt-panel {
        display: none;
        grid-template-columns: 1fr;
        margin-top: 16px;
      }

      .bt-panel.is-open {
        display: grid;
      }

      .bt-c3,
      .bt-c4 {
        grid-column: auto;
      }

      .bt-resultados {
        justify-content: center;
        text-align: center;
      }

      .bt-chips {
        justify-content: center;
      }
    }

  </style>
  <link rel="stylesheet" href="{{ asset('assets/usuario/css/ads-widget.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/usuario/css/theme-conectaya.css') }}">
  <link rel="stylesheet" href="{{ asset('css/anuncio-negocio.css') }}">
</head>

<body>
  <div id="app">

    <!-- NAVBAR -->
    <nav id="navbar-main" class="navbar is-fixed-top">
      <div class="navbar-brand">
        <a class="navbar-item is-hidden-desktop jb-aside-mobile-toggle">
          <span class="icon"><i class="mdi mdi-forwardburger mdi-24px"></i></span>
        </a>
      </div>
      <div class="navbar-brand is-right">
        <a class="navbar-item is-hidden-desktop jb-navbar-menu-toggle" data-target="navbar-menu">
          <span class="icon"><i class="mdi mdi-dots-vertical"></i></span>
        </a>
      </div>
      <div class="navbar-menu fadeIn animated faster" id="navbar-menu">
        <div class="navbar-start">
          <div class="navbar-item breadcrumb-nav">
            <i class="mdi mdi-map-marker-outline"></i>
            <span class="crumb-section">Empleador</span>
            <i class="mdi mdi-chevron-right crumb-sep"></i>
            <span class="crumb-page">Buscar trabajo</span>
          </div>
        </div>
        <div class="navbar-end">
          <a title="Log out" href="#" id="logoutBtn" class="navbar-item is-desktop-icon-only">
            <span class="icon"><i class="mdi mdi-logout"></i></span>
            <span>Cerrar Sesión</span>
          </a>
        </div>
      </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="aside is-placed-left is-expanded" id="mainSidebar">
      <div class="aside-tools">
        <div class="aside-tools-label">
          <span><b> Modo Empleador</b></span>
        </div>
      </div>

      <div class="sidebar-role-switch">
        <div class="switch-row" id="switchRow">
          <div class="active-bg employer-bg" id="activeBg"></div>
          <span class="role-text worker-text" id="labelWorker">TRABAJADOR</span>
          <span class="role-text employer-text active" id="labelEmployer">EMPLEADOR</span>
        </div>
        <div class="role-tooltip-sidebar" id="roleTooltip">
          <div class="tooltip-title">
            <span id="tooltipRoleName">🏢 <span class="highlight-employer">Modo Empleador</span></span>
          </div>
          <div class="tooltip-desc" id="tooltipDesc">Panel exclusivo para contratar talento</div>
        </div>
      </div>

      <div class="menu is-menu-main">
        <p class="menu-label">Panel</p>
        <ul class="menu-list">
          <li>
            <a href="/usuario/empleador" class="has-icon">
              <span class="icon"><i class="mdi mdi-desktop-mac"></i></span>
              <span class="menu-item-label">Inicio</span>
            </a>
          </li>
          <p class="menu-label">Acciones</p>
          <li>
            <a href="/usuario/buscar-talento" class="is-active router-link-active has-icon">
              <span class="icon has-update-mark"><i class="mdi mdi-magnify"></i></span>
              <span class="menu-item-label">Buscar trabajo</span>
            </a>
          </li>
          <li>
            <a href="/usuario/mis-vacantes" class="has-icon">
              <span class="icon"><i class="mdi mdi-briefcase"></i></span>
              <span class="menu-item-label">Mis vacantes</span>
            </a>
          </li>
          <li>
            <a href="/usuario/postulantes" class="has-icon">
              <span class="icon"><i class="mdi mdi-account-group"></i></span>
              <span class="menu-item-label">Postulantes</span>
            </a>
          </li>
        </ul>

        <ul class="menu-list">
          <li>
            <a href="/usuario/publicar-vacante" class="has-icon">
              <span class="icon"><i class="mdi mdi-plus-circle"></i></span>
              <span class="menu-item-label">Publicar vacante</span>
            </a>
          </li>
          <li>
              <a href="/usuario/pronostico" class="has-icon">
                  <span class="icon"><i class="mdi mdi-chart-line"></i></span>
                  <span class="menu-item-label">Pronóstico</span>
              </a>
          </li>
          <li>
            <a href="/usuario/profile" class="has-icon">
              <span class="icon"><i class="mdi mdi-account-circle"></i></span>
              <span class="menu-item-label">Perfil</span>
            </a>
          </li>
        </ul>
      </div>
    </aside>

    <!-- TITLE BAR -->
    <section class="section is-title-bar">
      <div class="level">
        <div class="level-right">
          <div class="level-item">
            <span class="has-text-grey" style="font-size: 14px;">
              <i class="mdi mdi-briefcase-search"></i> {{ $vacantes->count() }} vacantes disponibles
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTENIDO -->
    <section class="section is-main-section">
      <div class="container">
        <div style="border-radius:14px; margin:0 0 18px; padding:14px 18px; background:#fff8f0; border:1px solid #ffe0bf; color:#5b4636; line-height:1.55;">
          <strong>¿Qué haces aquí?</strong> Buscas trabajo: mira lo que publicaron otras personas y pulsa <strong>"Postularme"</strong>. Tus postulaciones las ves en <strong>"Postulantes"</strong>, pestaña "Enviadas".
        </div>



        @php
          // Cuántos filtros están puestos (sin contar el orden "más recientes")
          $numFiltros = count($chips);
        @endphp
        <form method="GET" action="/usuario/buscar-talento" id="btForm" novalidate>
          <div class="bt-card">

            <div class="bt-head">
              <h3><i class="mdi mdi-briefcase-search"></i> Buscar trabajo</h3>
              <p>Encuentra la vacante que más te convenga: por lugar, salario y más</p>
            </div>

            <div class="bt-top">
              <!-- BÚSQUEDA PRINCIPAL -->
              <div class="bt-q">
                <label class="bt-label" for="btQ">¿Qué trabajo buscas?</label>
                <div class="bt-icono-campo">
                  <i class="mdi mdi-magnify"></i>
                  <input class="bt-input" id="btQ" type="search" name="q" value="{{ $q }}" maxlength="100"
                    enterkeyhint="search" autocomplete="off" placeholder="Buscar por título o ubicación...">
                </div>
              </div>

              <!-- Abre y cierra los demás filtros (celular y computadora) -->
              <button type="button" class="bt-toggle" id="btToggle" aria-expanded="false" aria-controls="btPanel">
                <i class="mdi mdi-tune"></i> Filtros
                @if ($numFiltros)
                  <span class="bt-badge">{{ $numFiltros }}</span>
                @endif
                <i class="mdi mdi-chevron-down bt-flecha"></i>
              </button>

              <button type="submit" class="bt-btn-buscar">
                <i class="mdi mdi-magnify"></i> Buscar
              </button>
            </div>

            <div class="bt-panel" id="btPanel">

              <!-- LOCALIDAD / CERCANÍA -->
              <div class="bt-c3">
                <label class="bt-label" for="btLocalidad">Localidad (cerca de ti)</label>
                <select class="bt-select" id="btLocalidad" name="localidad_id" data-auto>
                  <option value="">Todas las localidades</option>
                  {{-- El 📍 marca tu localidad (la de tu perfil) --}}
                  @foreach ($opcionesLocalidad as $l)
                    @if ($l['id'] === $miLocalidadId)
                      <option value="{{ $l['id'] }}" {{ $localidadId === $l['id'] ? 'selected' : '' }}>
                        📍 {{ $l['nombre'] }} ({{ $l['total'] }})
                      </option>
                    @endif
                  @endforeach
                  @foreach ($opcionesLocalidad as $l)
                    @if ($l['id'] !== $miLocalidadId)
                      <option value="{{ $l['id'] }}" {{ $localidadId === $l['id'] ? 'selected' : '' }}>
                        {{ $l['nombre'] }} ({{ $l['total'] }})
                      </option>
                    @endif
                  @endforeach
                </select>
              </div>

              <!-- UBICACIÓN (texto) -->
              <div class="bt-c3">
                <label class="bt-label" for="btUbicacion">Colonia, calle o lugar</label>
                <div class="bt-icono-campo">
                  <i class="mdi mdi-map-marker"></i>
                  <input class="bt-input" id="btUbicacion" type="text" name="ubicacion" value="{{ $ubicacion }}" maxlength="100"
                    autocomplete="off" placeholder="Ej. Centro, Barrio...">
                </div>
              </div>

              <!-- SALARIO -->
              <div class="bt-c3">
                <label class="bt-label" for="btSalarioMin">Salario (MXN)</label>
                <div class="bt-precios">
                  <div class="bt-dinero">
                    <b>$</b>
                    <input class="bt-input" id="btSalarioMin" type="number" name="salario_min" value="{{ $salarioMin }}"
                      min="0" max="9999999" step="1" inputmode="numeric" placeholder="Mín." aria-label="Salario mínimo">
                  </div>
                  <span class="bt-guion">–</span>
                  <div class="bt-dinero">
                    <b>$</b>
                    <input class="bt-input" id="btSalarioMax" type="number" name="salario_max" value="{{ $salarioMax }}"
                      min="0" max="9999999" step="1" inputmode="numeric" placeholder="Máx." aria-label="Salario máximo">
                  </div>
                </div>
              </div>

              <!-- ORDENAR -->
              <div class="bt-c3">
                <label class="bt-label" for="btOrden">Ordenar por</label>
                <select class="bt-select" id="btOrden" name="orden" data-auto>
                  <option value="recientes" {{ $orden === 'recientes' ? 'selected' : '' }}>Más recientes</option>
                  <option value="cercania" {{ $orden === 'cercania' ? 'selected' : '' }} {{ $miLocalidadId ? '' : 'disabled' }}>
                    {{ $miLocalidadId ? 'Más cercanos a mí' : 'Más cercanos (elige tu localidad en el perfil)' }}
                  </option>
                  <option value="salario_desc" {{ $orden === 'salario_desc' ? 'selected' : '' }}>Salario: mayor a menor</option>
                  <option value="salario_asc" {{ $orden === 'salario_asc' ? 'selected' : '' }}>Salario: menor a mayor</option>
                </select>
              </div>

              <!-- EXPERIENCIA -->
              <div class="bt-c4">
                <label class="bt-label" for="btExperiencia">Experiencia</label>
                <select class="bt-select" id="btExperiencia" name="experiencia" data-auto>
                  <option value="">Cualquiera</option>
                  <option value="Sin experiencia" {{ $experiencia === 'Sin experiencia' ? 'selected' : '' }}>Sin experiencia</option>
                  <option value="6 meses mínimo" {{ $experiencia === '6 meses mínimo' ? 'selected' : '' }}>6 meses mínimo</option>
                  <option value="1 año mínimo" {{ $experiencia === '1 año mínimo' ? 'selected' : '' }}>1 año mínimo</option>
                  <option value="2 años mínimo" {{ $experiencia === '2 años mínimo' ? 'selected' : '' }}>2 años mínimo</option>
                  <option value="3 años mínimo" {{ $experiencia === '3 años mínimo' ? 'selected' : '' }}>3 años mínimo</option>
                  <option value="5 años mínimo" {{ $experiencia === '5 años mínimo' ? 'selected' : '' }}>5 años mínimo</option>
                </select>
              </div>

              <!-- CONTRATO -->
              <div class="bt-c4">
                <label class="bt-label" for="btContrato">Tipo de contrato</label>
                <select class="bt-select" id="btContrato" name="contrato" data-auto>
                  <option value="">Cualquiera</option>
                  <option value="Temporal" {{ $contrato === 'Temporal' ? 'selected' : '' }}>Temporal</option>
                  <option value="Temporada" {{ $contrato === 'Temporada' ? 'selected' : '' }}>Temporada</option>
                  <option value="Por obra" {{ $contrato === 'Por obra' ? 'selected' : '' }}>Por obra</option>
                  <option value="Fijo" {{ $contrato === 'Fijo' ? 'selected' : '' }}>Fijo</option>
                  <option value="Eventual" {{ $contrato === 'Eventual' ? 'selected' : '' }}>Eventual</option>
                </select>
              </div>

              <!-- TIPO DE PAGO -->
              <div class="bt-c4">
                <label class="bt-label" for="btTipoPago">Tipo de pago</label>
                <select class="bt-select" id="btTipoPago" name="tipo_pago" data-auto>
                  <option value="">Cualquiera</option>
                  <option value="Pago al día" {{ $tipoPago === 'Pago al día' ? 'selected' : '' }}>Pago al día</option>
                  <option value="Pago por destajo" {{ $tipoPago === 'Pago por destajo' ? 'selected' : '' }}>Pago por destajo</option>
                  <option value="Pago semanal" {{ $tipoPago === 'Pago semanal' ? 'selected' : '' }}>Pago semanal</option>
                  <option value="Pago quincenal" {{ $tipoPago === 'Pago quincenal' ? 'selected' : '' }}>Pago quincenal</option>
                  <option value="Pago mensual" {{ $tipoPago === 'Pago mensual' ? 'selected' : '' }}>Pago mensual</option>
                </select>
              </div>

            </div>
          </div>
        </form>

        <!-- CUÁNTAS HAY, ATAJO "CERCA DE MÍ" Y FILTROS PUESTOS -->
        <div class="bt-resultados" id="btResultados">
          <p class="bt-count">
            @if ($numFiltros)
              Mostrando <strong>{{ $vacantes->count() }}</strong> de {{ $totalAbiertas }} {{ $totalAbiertas === 1 ? 'vacante abierta' : 'vacantes abiertas' }}
            @else
              <strong>{{ $vacantes->count() }}</strong> {{ $vacantes->count() === 1 ? 'vacante abierta' : 'vacantes abiertas' }}
            @endif
          </p>

          @if ($miLocalidadId)
            <a href="{{ $enlaceCerca }}" class="bt-cerca {{ $orden === 'cercania' ? 'is-on' : '' }}"
              title="Muestra primero lo que está en tu localidad">
              <i class="mdi mdi-map-marker"></i> Cerca de mí
            </a>
          @else
            <a href="/usuario/profile" class="bt-cerca" title="Elige tu localidad en tu perfil para ver lo más cercano">
              <i class="mdi mdi-map-marker"></i> Cerca de mí
            </a>
          @endif
        </div>

        @if ($cercaSinLocalidad)
          <p class="bt-aviso">
            <i class="mdi mdi-information-outline"></i>
            Para ver primero lo que está más cerca de ti, <a href="/usuario/profile">elige tu localidad en tu perfil</a>.
          </p>
        @endif

        @if ($sinSalarioNumerico)
          <p class="bt-aviso">
            <i class="mdi mdi-information-outline"></i>
            {{ $sinSalarioNumerico === 1 ? '1 vacante con salario «A convenir» no se muestra' : $sinSalarioNumerico . ' vacantes con salario «A convenir» no se muestran' }}
            porque no se puede comparar con tu rango. <a href="{{ $enlaceSinSalario }}">Quitar filtro de salario</a>
          </p>
        @endif

        @if ($numFiltros)
          <div class="bt-chips">
            @foreach ($chips as $chip)
              <span class="bt-chip">
                <i class="mdi {{ $chip['icono'] }}"></i>
                <span>{{ $chip['texto'] }}</span>
                <a href="{{ $chip['quitar'] }}" title="Quitar este filtro" aria-label="Quitar filtro {{ $chip['texto'] }}"><i class="mdi mdi-close"></i></a>
              </span>
            @endforeach
            <a href="{{ $enlaceLimpiar }}" class="bt-limpiar">Limpiar todo</a>
          </div>
        @endif

        <!-- RESULTADOS -->
        <div class="products-list">

          @forelse ($vacantes as $v)
            @php
              $yaPostulado = in_array($v->id, $misPostulacionesIds);
              $esMia = $miLocalidadId && ($localidadDeVacante[$v->id] ?? null) === $miLocalidadId;
            @endphp
            <div class="product-row">
              <img class="product-img" src="{{ $v->imagen ?? asset('assets/usuario/img/services/frijol.jpg') }}" alt="{{ $v->titulo }}"
                onerror="this.src='https://via.placeholder.com/120x120/ff7a18/fff?text=💼'">
              <div class="product-info">
                <div>
                  <div class="job-title">{{ $v->titulo }}</div>

                  <div class="job-publisher">
                    <i class="mdi mdi-account"></i> {{ $v->publicante }} @if ($v->empleador && $v->empleador->verificacion_estado === 'aprobado')<span title="Identidad verificada" style="background:#dcfce7; color:#16a34a; padding:1px 8px; border-radius:20px; font-size:.7rem; font-weight:700; vertical-align:middle; white-space:nowrap;"><i class="mdi mdi-check-decagram"></i> Usuario verificado</span>@endif
                  </div>
                  <div class="job-publisher">
                    <i class="mdi mdi-map-marker"></i> {{ $v->ubicacion }}
                    @if ($esMia)<span class="bt-tag-cerca">En tu localidad</span>@endif
                  </div>

                  <div class="job-details">
                    <span><i class="mdi mdi-account-multiple"></i> {{ $v->trabajadores_requeridos }} trabajador(es)</span>
                    <span><i class="mdi mdi-currency-usd"></i> {{ $v->tipo_pago }}</span>
                  </div>

                  <div class="job-extras">
                    <span><i class="mdi mdi-school"></i> <span class="exp-badge">{{ $v->experiencia }}</span></span>
                    <span><i class="mdi mdi-currency-usd"></i> <span class="salary-badge">{{ $v->salario }}</span></span>
                    <span><i class="mdi mdi-file-document"></i> <span class="contract-badge">{{ $v->contrato }}</span></span>
                  </div>

                  @if ($v->requiere_cv || $v->requiere_solicitud_empleo)
                    <div class="job-extras" style="margin-top:4px;">
                      <span style="color:#8a6d1f; font-size:12px; font-weight:700;"><i class="mdi mdi-file-check-outline"></i> Pide:</span>
                      @if ($v->requiere_cv)<span class="exp-badge" style="background:#f7e9c9; color:#8a6d1f;">CV</span>@endif
                      @if ($v->requiere_solicitud_empleo)<span class="exp-badge" style="background:#f7e9c9; color:#8a6d1f;">Solicitud de empleo</span>@endif
                    </div>
                  @endif

                  <div class="job-dates">
                    <div class="job-date-work">
                      <i class="mdi mdi-calendar-clock"></i>
                      <span><strong>Día del trabajo:</strong> {{ $v->fecha_trabajo }}</span>
                    </div>
                    @if ($v->duracion)
                      <div class="job-date-duration">
                        <i class="mdi mdi-timer"></i>
                        <span><strong>Duración de trabajo:</strong> {{ $v->duracion }}</span>
                      </div>
                    @endif
                    @if ($v->fecha_limite)
                      <div class="job-date-limit">
                        <i class="mdi mdi-clock-alert"></i>
                        <span><strong>Límite para postular:</strong> {{ $v->fecha_limite->format('d/m/Y') }}</span>
                      </div>
                    @endif
                  </div>
                </div>

                <!-- ACCIONES -->
                <div class="job-actions">

                  <div class="left">
                    <span class="postulados">
                      <i class="mdi mdi-account"></i> {{ $v->postulaciones_count }} postulados
                    </span>
                    <span class="job-status active">Activo</span>
                  </div>

                  <div class="job-buttons">

                    <a href="/usuario/ver_vacante/{{ $v->id }}" class="btn-add" style="background:#fff; border:1.5px solid #ff7a18; color:#ff7a18; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                      <i class="mdi mdi-text-box-search-outline"></i>
                      Ver más información / Postularme
                    </a>

                    @if ($v->empleador_id !== auth()->id())
                      @if ($yaPostulado)
                        <button class="btn-add" type="button" disabled style="opacity:.6; cursor:default;">
                          <i class="mdi mdi-check-circle"></i>
                          Ya te postulaste
                        </button>
                      @endif
                    @else
                      <a href="/usuario/mis-vacantes/{{ $v->id }}/editar" class="btn-add" style="text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                        <i class="mdi mdi-pencil"></i>
                        Editar
                      </a>
                    @endif

                  </div>

                </div>
              </div>
            </div>
          @empty
            <div class="bt-vacio">
              <i class="mdi mdi-magnify-close"></i>
              <strong>No encontramos vacantes con esos filtros</strong>
              <span>Prueba con otro rango de salario, otra localidad o una búsqueda más corta.</span><br>
              <a href="{{ $enlaceLimpiar }}" class="bt-btn-vacio">Quitar filtros</a>
            </div>
          @endforelse

        </div>

        <!-- ===== ACCIÓN PRINCIPAL ===== -->
        <div class="acciones-vacantes">
          <a href="/usuario/publicar-vacante" class="btn-publicar-vacante">
            <span class="icono">
              <i class="mdi mdi-briefcase-plus"></i>
            </span>
            <span>
              <strong>Publicar oferta de trabajo</strong>
              <small>Crea una nueva vacante en pocos minutos</small>
            </span>
          </a>
        </div>

      </div>
    </section>

    <!-- MODAL: Postularse a una vacante -->
    <div id="modal-postular" class="modal modal-postular" style="position:fixed; top:0; left:0; right:0; bottom:0;">
      <div class="modal-background" onclick="document.getElementById('modal-postular').classList.remove('is-active')" style="background:rgba(26,26,46,0.55); backdrop-filter:blur(2px);"></div>
      <div class="modal-card">
        <header class="modal-card-head" style="background:linear-gradient(135deg,#ff7a18,#ffb347); border:none; padding:20px 22px;">
          <p class="modal-card-title" style="color:#fff; font-size:1.05rem; display:flex; align-items:center; gap:8px;">
            <i class="mdi mdi-send-circle-outline" style="font-size:1.3rem;"></i>
            Postularte a <span id="modalPostularTitulo" style="font-weight:800;"></span>
          </p>
          <button class="delete" aria-label="close" onclick="document.getElementById('modal-postular').classList.remove('is-active')" style="background:rgba(255,255,255,0.3);"></button>
        </header>
        <section class="modal-card-body" style="background:#fffaf5; padding:22px;">
          <div id="modalPostularDocs"></div>
          <div class="field">
            <label class="label" style="color:#3c2f2f; font-size:0.85rem;"><i class="mdi mdi-message-text-outline" style="color:#ff7a18;"></i>&nbsp;Mensaje / carta de presentación (opcional)</label>
            <div class="control">
              <textarea id="modalPostularMensaje" class="textarea" rows="4" placeholder="Cuéntale al empleador por qué eres una buena opción..." style="border-radius:12px; border:1.5px solid #f0d9c0; resize:vertical;"></textarea>
            </div>
          </div>
        </section>
        <footer class="modal-card-foot" style="background:#fff; border-top:1px solid #f5ebe0; padding:16px 22px; display:flex; gap:10px;">
          <button id="btnEnviarPostulacion" onclick="enviarPostulacion()" style="background:linear-gradient(45deg,#ff7a18,#ffb347); border:none; color:#fff; padding:10px 22px; border-radius:30px; font-weight:700; font-size:13.5px; cursor:pointer; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(255,122,24,0.3);">
            <i class="mdi mdi-send"></i> Enviar postulación
          </button>
          <button onclick="document.getElementById('modal-postular').classList.remove('is-active')" style="background:#fff; border:1.5px solid #e5e7eb; color:#5f6368; padding:10px 22px; border-radius:30px; font-weight:600; font-size:13.5px; cursor:pointer;">
            Cancelar
          </button>
        </footer>
      </div>
    </div>

    <style>
      .modal-postular .modal-card {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(255, 122, 24, 0.25);
        transform: scale(0.9) translateY(16px);
        opacity: 0;
        transition: transform 0.28s cubic-bezier(.34,1.56,.64,1), opacity 0.22s ease;
      }
      .modal-postular.is-active .modal-card {
        transform: scale(1) translateY(0);
        opacity: 1;
      }
      .modal-postular .delete:hover { background: rgba(255,255,255,0.45) !important; }
      #btnEnviarPostulacion:hover { opacity: 0.9; transform: translateY(-1px); }
    </style>

    <!-- MODAL: Comentarios (estilo chat) -->
    <div id="modal-comentarios" class="modal" style="position:fixed; top:0; left:0; right:0; bottom:0;">
      <div class="modal-background" onclick="document.getElementById('modal-comentarios').classList.remove('is-active')"></div>
      <div class="modal-card" style="max-width:480px; border-radius:18px; overflow:hidden;">
        <header class="modal-card-head" style="background:linear-gradient(135deg,#ff7a18,#ffb347); border:none; padding:16px 20px;">
          <p class="modal-card-title" style="color:#fff; font-size:1rem;">
            <i class="mdi mdi-comment-multiple-outline"></i> Comentarios de <span id="comentariosTitulo"></span>
          </p>
          <button class="delete" aria-label="close" onclick="document.getElementById('modal-comentarios').classList.remove('is-active')"></button>
        </header>
        <section class="modal-card-body" style="background:#f0f2f5; padding:16px;">
          <div id="comentariosLista" style="max-height:360px; overflow-y:auto; display:flex; flex-direction:column; gap:10px; padding-right:4px;">
            <p class="has-text-grey has-text-centered">Cargando comentarios...</p>
          </div>
        </section>
        <footer class="modal-card-foot" style="background:#fff; border-top:1px solid #e8eaed; padding:12px 16px; display:flex; gap:8px; align-items:center;">
          <input type="text" id="comentarioNuevo" maxlength="500" placeholder="Escribe un mensaje..."
            style="flex:1; border:1px solid #dcdfe4; border-radius:20px; padding:10px 16px; outline:none; font-size:14px;"
            onkeydown="if(event.key==='Enter'){event.preventDefault(); enviarComentario();}">
          <button onclick="enviarComentario()" title="Enviar"
            style="background:linear-gradient(45deg,#ff7a18,#ffb347); border:none; color:#fff; width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; flex-shrink:0;">
            <i class="mdi mdi-send" style="font-size:18px;"></i>
          </button>
        </footer>
      </div>
    </div>

    <!-- MODAL: Reportar -->
    <div id="modal-reportar" class="modal" style="position:fixed; top:0; left:0; right:0; bottom:0;">
      <div class="modal-background" onclick="document.getElementById('modal-reportar').classList.remove('is-active')"></div>
      <div class="modal-card" style="max-width:460px; border-radius:18px; overflow:hidden;">
        <header class="modal-card-head" style="background:linear-gradient(135deg,#d93025,#f36a5a); border:none; padding:16px 20px;">
          <p class="modal-card-title" style="color:#fff; font-size:1rem;">
            <i class="mdi mdi-flag-outline"></i> Reportar publicación
          </p>
          <button class="delete" aria-label="close" onclick="document.getElementById('modal-reportar').classList.remove('is-active')"></button>
        </header>
        <section class="modal-card-body" style="padding:20px;">
          <p style="color:#666; font-size:13px; margin-bottom:16px;">Cuéntanos qué está mal con esta publicación. Un administrador la va a revisar.</p>

          <div id="reporteMotivos" style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:16px;">
            <label class="reporte-motivo-opcion">
              <input type="radio" name="reporte-motivo" value="Información falsa" style="display:none;">
              <span><i class="mdi mdi-alert-circle-outline"></i> Información falsa</span>
            </label>
            <label class="reporte-motivo-opcion">
              <input type="radio" name="reporte-motivo" value="Contenido inapropiado" style="display:none;">
              <span><i class="mdi mdi-eye-off-outline"></i> Contenido inapropiado</span>
            </label>
            <label class="reporte-motivo-opcion">
              <input type="radio" name="reporte-motivo" value="Posible fraude o estafa" style="display:none;">
              <span><i class="mdi mdi-cash-remove"></i> Fraude o estafa</span>
            </label>
            <label class="reporte-motivo-opcion">
              <input type="radio" name="reporte-motivo" value="Spam o publicidad" style="display:none;">
              <span><i class="mdi mdi-email-remove-outline"></i> Spam / publicidad</span>
            </label>
            <label class="reporte-motivo-opcion" style="grid-column: span 2;">
              <input type="radio" name="reporte-motivo" value="Otro" style="display:none;">
              <span><i class="mdi mdi-dots-horizontal"></i> Otro motivo</span>
            </label>
          </div>

          <div class="field">
            <label class="label" style="font-size:13px;">Describe el problema (opcional)</label>
            <div class="control">
              <textarea id="reporteDescripcion" class="textarea" rows="3" placeholder="Cuéntanos qué pasó..." maxlength="1000" style="border-radius:10px;"></textarea>
            </div>
          </div>
        </section>
        <footer class="modal-card-foot" style="border-top:1px solid #eee;">
          <button class="button" onclick="enviarReporte()" style="background:linear-gradient(45deg,#d93025,#f36a5a); color:#fff; border:none; border-radius:10px; font-weight:600;">
            <i class="mdi mdi-flag"></i>&nbsp;Enviar reporte
          </button>
          <button class="button" onclick="document.getElementById('modal-reportar').classList.remove('is-active')" style="border-radius:10px;">Cancelar</button>
        </footer>
      </div>
    </div>

    <style>
      .reporte-motivo-opcion {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        cursor: pointer;
        font-size: 13px;
        color: #444;
        transition: 0.15s;
      }
      .reporte-motivo-opcion:hover {
        border-color: #ffb347;
        background: #fff7ef;
      }
      .reporte-motivo-opcion.selected {
        border-color: #ff7a18;
        background: #fff1e0;
        color: #ff7a18;
        font-weight: 700;
      }
      .reporte-motivo-opcion i {
        font-size: 16px;
      }
    </style>

    <div class="container my-4 d-none d-md-block">
      @include('partials.anuncio-negocio')
    </div>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="container-fluid">
        <div class="level">
          <div class="level-left">
            <div class="level-item">© 2025 · Empleos Zacapoaxtla · Tu próxima oportunidad laboral</div>
          </div>
        </div>
      </div>
    </footer>

  </div>

  <script src="{{ asset('assets/usuario/js/main.js') }}"></script>
  <script>
    // Filtros de "Buscar trabajo": abrir/cerrar en celular, URL limpia y bajar a los resultados
    (function () {
      var form = document.getElementById('btForm');
      var panel = document.getElementById('btPanel');
      var toggle = document.getElementById('btToggle');
      if (!form) return;
      var enCelular = function () { return window.matchMedia('(max-width: 768px)').matches; };

      if (toggle && panel) {
        // En computadora, si ya hay filtros puestos, el panel arranca abierto
        if (!enCelular() && toggle.querySelector('.bt-badge')) {
          panel.classList.add('is-open');
          toggle.setAttribute('aria-expanded', 'true');
        }
        toggle.addEventListener('click', function () {
          var abierto = panel.classList.toggle('is-open');
          toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        });
      }

      // En computadora, al elegir en un desplegable se filtra al momento (como antes).
      // En celular no: así se pueden elegir varios filtros y luego tocar "Buscar".
      Array.prototype.forEach.call(form.querySelectorAll('select[data-auto]'), function (sel) {
        sel.addEventListener('change', function () {
          if (!enCelular()) form.requestSubmit();
        });
      });

      // Los campos vacíos (y el orden "más recientes", que es el normal)
      // no se mandan, así el enlace queda corto y limpio.
      form.addEventListener('submit', function () {
        Array.prototype.forEach.call(form.elements, function (el) {
          if (el.name && (el.value === '' || (el.name === 'orden' && el.value === 'recientes'))) el.disabled = true;
        });
      });

      // Si la persona regresa con el botón "atrás", los campos vuelven a estar activos.
      window.addEventListener('pageshow', function () {
        Array.prototype.forEach.call(form.elements, function (el) { el.disabled = false; });
      });

      // En celular, al buscar o filtrar se baja directo a los resultados.
      if (window.location.search && enCelular()) {
        var res = document.getElementById('btResultados');
        if (res) setTimeout(function () { res.scrollIntoView({ block: 'start' }); }, 60);
      }
    })();
  </script>
  <script>
    (function () {
      const labelWorker = document.getElementById('labelWorker');
      const labelEmployer = document.getElementById('labelEmployer');
      const activeBg = document.getElementById('activeBg');
      const tooltip = document.getElementById('roleTooltip');
      let isWorker = false;
      let tooltipTimeout;

      function showTooltip() {
        clearTimeout(tooltipTimeout);
        tooltip.classList.add('show');
        tooltipTimeout = setTimeout(() => {
          tooltip.classList.remove('show');
        }, 2500);
      }

      function updateUI() {
        labelWorker.classList.toggle('active', isWorker);
        labelEmployer.classList.toggle('active', !isWorker);
        activeBg.className = 'active-bg ' + (isWorker ? 'worker-bg' : 'employer-bg');
        if (isWorker) {
          document.getElementById('tooltipRoleName').innerHTML = '👷 <span class="highlight-worker">Modo Trabajador</span>';
          document.getElementById('tooltipDesc').textContent = 'Publica y gestiona tus servicios';
        } else {
          document.getElementById('tooltipRoleName').innerHTML = '🏢 <span class="highlight-employer">Modo Empleador</span>';
          document.getElementById('tooltipDesc').textContent = 'Panel exclusivo para contratar talento';
        }
      }

      function toggleRole(e) {
        e.stopPropagation();
        isWorker = !isWorker;
        updateUI();
        showTooltip();
        localStorage.setItem('userRole', isWorker ? 'worker' : 'employer');
        if (isWorker) window.location.href = '/usuario';
      }

      labelWorker.addEventListener('click', function (e) { if (!isWorker) toggleRole(e); });
      labelEmployer.addEventListener('click', function (e) { if (isWorker) toggleRole(e); });

      const switchRow = document.querySelector('.switch-row');
      switchRow.addEventListener('mouseenter', function () { tooltip.classList.add('show'); });
      switchRow.addEventListener('mouseleave', function () {
        clearTimeout(tooltipTimeout);
        setTimeout(() => tooltip.classList.remove('show'), 200);
      });

      const savedRole = localStorage.getItem('userRole');
      if (savedRole === 'worker') {
        isWorker = true;
        window.location.href = '/usuario';
      }
      updateUI();
    })();

    // ===== Postularse (abre el modal y manda la postulación real) =====
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let vacanteIdActual = null;
    let postulacionBorradorId = null;
    let miTieneCvEnBorrador = false;
    let miTieneSolicitudEnBorrador = false;
    let modalRequiereCv = false;
    let modalRequiereSolicitud = false;

    function abrirModalPostular(vacanteId, titulo, requiereCv, requiereSolicitud) {
      vacanteIdActual = vacanteId;
      postulacionBorradorId = null;
      miTieneCvEnBorrador = false;
      miTieneSolicitudEnBorrador = false;
      modalRequiereCv = requiereCv;
      modalRequiereSolicitud = requiereSolicitud;
      document.getElementById('modalPostularTitulo').textContent = titulo;
      document.getElementById('modalPostularMensaje').value = '';
      document.getElementById('modal-postular').classList.add('is-active');

      if (!requiereCv && !requiereSolicitud) {
        document.getElementById('modalPostularDocs').innerHTML = '';
        return;
      }

      document.getElementById('modalPostularDocs').innerHTML = '<p style="font-size:12.5px; color:#8a6d1f;"><i class="mdi mdi-loading mdi-spin"></i> Preparando...</p>';

      fetch(`/usuario/empleador/postulacion-borrador/${vacanteId}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
      })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
          if (!ok) {
            document.getElementById('modal-postular').classList.remove('is-active');
            alert('❌ ' + (data.error || 'Ocurrió un error.'));
            return;
          }
          postulacionBorradorId = data.postulacionId;

          // Consulta el estado real ANTES de pintar, por si ya tenías CV
          // o Solicitud guardados de un intento anterior con esta vacante.
          fetch(`/usuario/postulantes/${postulacionBorradorId}/cv/estado`)
            .then(res => res.json())
            .then(estado => {
              if (estado.ok) { miTieneCvEnBorrador = estado.tieneCv; miTieneSolicitudEnBorrador = estado.tieneSolicitud; }
              pintarDocsModal();
              iniciarConsultaEstado();
            })
            .catch(() => { pintarDocsModal(); iniciarConsultaEstado(); });
        })
        .catch(() => { alert('❌ Ocurrió un error de conexión.'); });
    }

    function pintarDocsModal() {
      const cont = document.getElementById('modalPostularDocs');
      let html = '<div style="background:#fff3e6; border:1px solid #ffe0bd; border-radius:14px; padding:16px; margin-bottom:18px;"><p style="font-size:12.5px; color:#c96410; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:6px;"><i class="mdi mdi-file-check-outline" style="font-size:15px;"></i> Este empleador pide lo siguiente para postularte:</p>';

      if (modalRequiereCv) {
        html += miTieneCvEnBorrador
          ? '<div style="display:flex; align-items:center; gap:8px; margin-bottom:10px; font-size:13px; color:#1e7e34; font-weight:600;"><i class="mdi mdi-check-circle" style="font-size:16px;"></i> CV listo</div>'
          : `<div style="margin-bottom:10px;">
              <div style="font-size:13px; color:#d93025; margin-bottom:8px; font-weight:600;"><i class="mdi mdi-alert-circle-outline"></i> Falta tu CV</div>
              <a href="/usuario/postulantes/${postulacionBorradorId}/cv/crear" style="background:linear-gradient(45deg,#ff7a18,#ffb347); color:#fff; border:none; padding:7px 16px; border-radius:20px; font-size:12.5px; font-weight:700; text-decoration:none; margin-right:8px; display:inline-block;">Crear CV</a>
              <label style="background:#fff; border:1.5px solid #ff7a18; color:#ff7a18; padding:6px 16px; border-radius:20px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-block;">Subir CV (PDF/Word)<input type="file" accept=".pdf,.doc,.docx" style="display:none;" onchange="subirCvDesdeModal(this)"></label>
            </div>`;
      }

      if (modalRequiereSolicitud) {
        html += miTieneSolicitudEnBorrador
          ? '<div style="display:flex; align-items:center; gap:8px; font-size:13px; color:#1e7e34; font-weight:600;"><i class="mdi mdi-check-circle" style="font-size:16px;"></i> Solicitud de Empleo lista</div>'
          : `<div>
              <div style="font-size:13px; color:#d93025; margin-bottom:8px; font-weight:600;"><i class="mdi mdi-alert-circle-outline"></i> Falta tu Solicitud de Empleo</div>
              <label style="background:#fff; border:1.5px solid #ff7a18; color:#ff7a18; padding:6px 16px; border-radius:20px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-block;">Subir Solicitud (PDF)<input type="file" accept=".pdf" style="display:none;" onchange="subirSolicitudDesdeModal(this)"></label>
            </div>`;
      }

      html += '</div>';
      cont.innerHTML = html;
    }

    // Mientras el modal está abierto y todavía falta algo, le pregunta al
    // servidor cada 2 segundos si ya se guardó de verdad en la base de
    // datos (por si terminaste de crear/subir el CV en la otra pestaña).
    let pollIntervalId = null;

    function iniciarConsultaEstado() {
      detenerConsultaEstado();
      pollIntervalId = setInterval(() => {
        const modalAbierto = document.getElementById('modal-postular').classList.contains('is-active');
        if (!modalAbierto) { detenerConsultaEstado(); return; }
        if (!postulacionBorradorId) return;
        const faltaAlgo = (modalRequiereCv && !miTieneCvEnBorrador) || (modalRequiereSolicitud && !miTieneSolicitudEnBorrador);
        if (!faltaAlgo) { detenerConsultaEstado(); return; }

        fetch(`/usuario/postulantes/${postulacionBorradorId}/cv/estado`)
          .then(res => res.json())
          .then(data => {
            if (!data.ok) return;
            miTieneCvEnBorrador = data.tieneCv;
            miTieneSolicitudEnBorrador = data.tieneSolicitud;
            pintarDocsModal();
          })
          .catch(() => { /* ignorar, reintenta en el próximo intervalo */ });
      }, 2000);
    }

    function detenerConsultaEstado() {
      if (pollIntervalId) { clearInterval(pollIntervalId); pollIntervalId = null; }
    }

    function subirCvDesdeModal(input) {
      const file = input.files[0];
      if (!file || !postulacionBorradorId) return;
      const fd = new FormData();
      fd.append('archivo', file);
      fetch(`/usuario/postulantes/${postulacionBorradorId}/cv/subir-archivo`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken }, body: fd })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok }) => {
          if (!ok) { alert('❌ Ocurrió un error al subir tu CV.'); return; }
          miTieneCvEnBorrador = true;
          pintarDocsModal();
        })
        .catch(() => alert('❌ Ocurrió un error de conexión.'));
    }

    function subirSolicitudDesdeModal(input) {
      const file = input.files[0];
      if (!file || !postulacionBorradorId) return;
      const fd = new FormData();
      fd.append('archivo', file);
      fetch(`/usuario/postulantes/${postulacionBorradorId}/solicitud-empleo`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken }, body: fd })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok }) => {
          if (!ok) { alert('❌ Ocurrió un error al subir tu Solicitud de Empleo. Confirma que sea un PDF.'); return; }
          miTieneSolicitudEnBorrador = true;
          pintarDocsModal();
        })
        .catch(() => alert('❌ Ocurrió un error de conexión.'));
    }

    function enviarPostulacion() {
      const mensaje = document.getElementById('modalPostularMensaje').value.trim();

      fetch(`/usuario/empleador/postularse/${vacanteIdActual}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ mensaje: mensaje }),
      })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
          if (!ok) {
            alert('❌ ' + (data.error || 'Ocurrió un error al postularte.'));
            return;
          }
          document.getElementById('modal-postular').classList.remove('is-active');
          alert('✅ ¡Postulación enviada! El empleador podrá revisarla y aceptarla o rechazarla.');
          location.reload();
        })
        .catch(() => alert('❌ Ocurrió un error de conexión. Intenta de nuevo.'));
    }
// ===== Comentarios (funciona para servicios y vacantes) =====
    let comentariosTipoActual = null;
    let comentariosIdActual = null;

    function abrirModalComentarios(tipo, id, titulo) {
      comentariosTipoActual = tipo;
      comentariosIdActual = id;
      document.getElementById('comentariosTitulo').textContent = titulo;
      document.getElementById('comentarioNuevo').value = '';
      document.getElementById('comentariosLista').innerHTML = '<p class="has-text-grey has-text-centered">Cargando comentarios...</p>';
      document.getElementById('modal-comentarios').classList.add('is-active');

      fetch(`/usuario/comentarios/${tipo}/${id}`)
        .then(res => res.json())
        .then(data => pintarComentarios(data.comentarios))
        .catch(() => {
          document.getElementById('comentariosLista').innerHTML = '<p class="has-text-danger has-text-centered">No se pudieron cargar los comentarios.</p>';
        });
    }

    function pintarComentarios(comentarios) {
      const cont = document.getElementById('comentariosLista');
      if (!comentarios.length) {
        cont.innerHTML = '<p class="has-text-grey has-text-centered" style="margin-top:20px;">Todavía no hay comentarios.<br>¡Sé el primero en escribir uno!</p>';
        return;
      }
      // Los más viejos primero (como en un chat), ya que el backend los manda del más nuevo al más viejo.
      const ordenados = [...comentarios].reverse();
      cont.innerHTML = ordenados.map(c => burbujaComentario(c)).join('');
      cont.scrollTop = cont.scrollHeight;
    }

    function inicialesDe(nombre) {
      return (nombre || '?').split(' ').filter(Boolean).slice(0, 2).map(p => p[0].toUpperCase()).join('');
    }

    function burbujaComentario(c) {
      const esMio = c.esMio;
      if (esMio) {
        return `
          <div id="comentario-${c.id}" style="align-self:flex-end; max-width:78%; display:flex; flex-direction:column; align-items:flex-end;">
            <div class="burbuja-contenido" style="background:linear-gradient(45deg,#ff7a18,#ffb347); color:#fff; padding:8px 14px; border-radius:16px 16px 4px 16px; font-size:14px; line-height:1.4; word-break:break-word; position:relative;">
              <span class="burbuja-texto">${escaparHtml(c.contenido)}</span>
            </div>
            <div style="display:flex; gap:10px; margin-top:2px;">
              <small style="color:#8a8d91; font-size:11px;">${c.fecha}</small>
              <button onclick="editarComentario(${c.id})" title="Editar" style="background:none; border:none; cursor:pointer; padding:0; color:#8a8d91; font-size:12px;"><i class="mdi mdi-pencil-outline"></i></button>
              <button onclick="eliminarComentario(${c.id})" title="Eliminar" style="background:none; border:none; cursor:pointer; padding:0; color:#c0392b; font-size:12px;"><i class="mdi mdi-trash-can-outline"></i></button>
            </div>
          </div>`;
      }
      return `
        <div style="align-self:flex-start; max-width:78%; display:flex; gap:8px; align-items:flex-end;">
          <div style="width:30px; height:30px; border-radius:50%; background:#6b1021; color:#fff; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:700; flex-shrink:0;">
            ${inicialesDe(c.nombre)}
          </div>
          <div style="display:flex; flex-direction:column; align-items:flex-start;">
            <small style="color:#8a8d91; font-size:11px; margin-bottom:2px;">${escaparHtml(c.nombre)}</small>
            <div style="background:#fff; color:#050505; padding:8px 14px; border-radius:16px 16px 16px 4px; font-size:14px; line-height:1.4; box-shadow:0 1px 2px rgba(0,0,0,.08); word-break:break-word;">
              ${escaparHtml(c.contenido)}
            </div>
            <small style="color:#8a8d91; font-size:11px; margin-top:2px;">${c.fecha}</small>
          </div>
        </div>`;
    }

    function editarComentario(id) {
      const wrapper = document.getElementById(`comentario-${id}`);
      const span = wrapper.querySelector('.burbuja-texto');
      const textoActual = span.textContent;

      wrapper.querySelector('.burbuja-contenido').innerHTML = `
        <input type="text" value="${textoActual.replace(/"/g, '&quot;')}" id="edit-input-${id}"
          style="border:none; outline:none; background:rgba(255,255,255,.25); color:#fff; padding:2px 6px; border-radius:6px; width:100%; font-size:14px;"
          onkeydown="if(event.key==='Enter'){event.preventDefault(); guardarEdicion(${id});} if(event.key==='Escape'){cancelarEdicion(${id}, \`${textoActual.replace(/`/g, '\\`')}\`);}">
      `;
      document.getElementById(`edit-input-${id}`).focus();

      // Cambia los botones a Guardar/Cancelar mientras edita
      const acciones = wrapper.querySelector('div:last-child');
      acciones.innerHTML = `
        <button onclick="guardarEdicion(${id})" style="background:none; border:none; cursor:pointer; padding:0; color:#16a34a; font-size:11px; font-weight:700;">Guardar</button>
        <button onclick="cancelarEdicion(${id}, \`${textoActual.replace(/`/g, '\\`')}\`)" style="background:none; border:none; cursor:pointer; padding:0; color:#8a8d91; font-size:11px;">Cancelar</button>
      `;
    }

    function cancelarEdicion(id, textoOriginal) {
      abrirModalComentarios(comentariosTipoActual, comentariosIdActual, document.getElementById('comentariosTitulo').textContent);
    }

    function guardarEdicion(id) {
      const input = document.getElementById(`edit-input-${id}`);
      const nuevoContenido = input.value.trim();
      if (!nuevoContenido) return;

      fetch(`/usuario/comentarios/${id}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ contenido: nuevoContenido }),
      })
        .then(res => res.json())
        .then(data => {
          if (!data.ok) {
            alert('❌ Ocurrió un error al editar.');
            return;
          }
          abrirModalComentarios(comentariosTipoActual, comentariosIdActual, document.getElementById('comentariosTitulo').textContent);
        })
        .catch(() => alert('❌ Ocurrió un error de conexión.'));
    }

    function eliminarComentario(id) {
      if (!confirm('¿Eliminar este comentario?')) return;

      fetch(`/usuario/comentarios/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrfToken },
      })
        .then(res => res.json())
        .then(data => {
          if (!data.ok) {
            alert('❌ Ocurrió un error al eliminar.');
            return;
          }
          const el = document.getElementById(`comentario-${id}`);
          if (el) el.remove();
        })
        .catch(() => alert('❌ Ocurrió un error de conexión.'));
    }

    function escaparHtml(texto) {
      const div = document.createElement('div');
      div.textContent = texto;
      return div.innerHTML;
    }

    function enviarComentario() {
      const input = document.getElementById('comentarioNuevo');
      const contenido = input.value.trim();
      if (!contenido) return;

      fetch(`/usuario/comentarios/${comentariosTipoActual}/${comentariosIdActual}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ contenido: contenido }),
      })
        .then(res => res.json())
        .then(data => {
          if (!data.ok) {
            alert('❌ Ocurrió un error al comentar.');
            return;
          }
          input.value = '';
          const cont = document.getElementById('comentariosLista');
          if (cont.querySelector('p')) cont.innerHTML = '';
          cont.insertAdjacentHTML('beforeend', burbujaComentario(data.comentario));
          cont.scrollTop = cont.scrollHeight;
        })
        .catch(() => alert('❌ Ocurrió un error de conexión.'));
    }

    // ===== Reportar (funciona para servicios y vacantes) =====
    let reporteTipoActual = null;
    let reporteIdActual = null;

    function abrirModalReportar(tipo, id) {
      reporteTipoActual = tipo;
      reporteIdActual = id;
      document.querySelectorAll('input[name="reporte-motivo"]').forEach(r => r.checked = false);
      document.querySelectorAll('.reporte-motivo-opcion').forEach(op => op.classList.remove('selected'));
      document.getElementById('reporteDescripcion').value = '';
      document.getElementById('modal-reportar').classList.add('is-active');
    }

    // Resalta la tarjeta del motivo seleccionado
    document.querySelectorAll('.reporte-motivo-opcion').forEach(opcion => {
      opcion.addEventListener('click', function () {
        document.querySelectorAll('.reporte-motivo-opcion').forEach(op => op.classList.remove('selected'));
        this.classList.add('selected');
        this.querySelector('input[type="radio"]').checked = true;
      });
    });

    function enviarReporte() {
      const motivoInput = document.querySelector('input[name="reporte-motivo"]:checked');
      const descripcion = document.getElementById('reporteDescripcion').value.trim();

      if (!motivoInput) {
        alert('Elige un motivo para el reporte.');
        return;
      }
      const motivo = motivoInput.value;

      fetch(`/usuario/reportar/${reporteTipoActual}/${reporteIdActual}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ motivo: motivo, descripcion: descripcion }),
      })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
          if (!ok) {
            alert('❌ ' + (data.error || 'Ocurrió un error al reportar.'));
            return;
          }
          document.getElementById('modal-reportar').classList.remove('is-active');
          alert('✅ Gracias, tu reporte fue enviado. Un administrador lo revisará.');
        })
        .catch(() => alert('❌ Ocurrió un error de conexión.'));
    }

  </script>

  <script src="{{ asset('assets/usuario/js/ads-widget.js') }}"></script>

  <script>
    (function () {
      const logoutBtn = document.getElementById('logoutBtn');
      if (!logoutBtn) return;
      logoutBtn.addEventListener('click', function (e) {
        e.preventDefault();
        if (!confirm('¿Seguro que quieres cerrar sesión?')) return;
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.content : '';
        fetch('/logout', {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        }).finally(() => { window.location.href = '/'; });
      });
    })();
  </script>
{{-- ===== Tarjeta de vacante clickeable (pegar justo antes de </body>) ===== --}}
<style>
  .product-row:has(a[href*="/usuario/ver_vacante/"]) { cursor: pointer; }
</style>
<script>
  (function () {
    document.addEventListener('click', function (e) {
      var fila = e.target.closest('.product-row');
      if (!fila) return;
      // Si tocó un enlace, botón o campo, que haga lo suyo
      if (e.target.closest('a, button, input, select, textarea, label')) return;
      // Si está seleccionando texto, no abrir
      var sel = window.getSelection && window.getSelection().toString();
      if (sel) return;
      var link = fila.querySelector('a[href*="/usuario/ver_vacante/"]');
      if (link) window.location.href = link.getAttribute('href');
    });
  })();
</script>

</body>

</html>