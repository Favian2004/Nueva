<!DOCTYPE html>
<html lang="es" class="has-aside-left has-aside-mobile-transition has-navbar-fixed-top has-aside-expanded">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin · Empleabilidad Zacapoaxtla</title>

  <link rel="stylesheet" href="{{ asset('assets/admin/css/main.min.css') }}">

  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.9.95/css/materialdesignicons.min.css">
  <style>
    .aside-tools-label b { font-weight: 700; }
    .is-image-cell .image img { object-fit: cover; }
    .anuncio-thumb { width: 160px; height: 90px; object-fit: cover; border-radius: 6px; }
    .badge-dot { display:inline-block; width:8px; height:8px; border-radius:50%; margin-right:6px; }
  </style>

<style>
  .tag.is-aprobado { background:#e6f7ec; color:#1c7c3f; }
  .tag.is-pendiente { background:#fff6e0; color:#9c6d00; }
  .tag.is-rechazado { background:#fdeaea; color:#c0392b; }
  .tag.is-suspendido { background:#2c2c2c; color:#fff; }
</style>

  <link rel="stylesheet" href="{{ asset('assets/admin/css/theme-conectaya-admin.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/css/admin-pro.css') }}">
<style>
  /* ===== Panel de usuarios (pestañas + filtros) ===== */
  #usr-panel .usr-tabs { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; margin-bottom:1rem; }
  #usr-panel .usr-tab { text-align:left; border:2px solid #e8e8ee; background:#fff; border-radius:12px; padding:10px 14px; cursor:pointer; transition:.15s; display:flex; align-items:center; gap:10px; font:inherit; color:#363636; }
  #usr-panel .usr-tab:hover { border-color:#c9c9d6; transform:translateY(-1px); }
  #usr-panel .usr-tab .usr-tab-ico { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex:none; }
  #usr-panel .usr-tab b { display:block; font-size:1.35rem; line-height:1.1; }
  #usr-panel .usr-tab small { display:block; color:#7a7a8a; font-size:.78rem; line-height:1.2; }
  #usr-panel .usr-tab[data-tab="solicitudes"] .usr-tab-ico { background:#fff6e0; color:#b07800; }
  #usr-panel .usr-tab[data-tab="verificados"]  .usr-tab-ico { background:#e6f7ec; color:#1c7c3f; }
  #usr-panel .usr-tab[data-tab="noverif"]      .usr-tab-ico { background:#fdeaea; color:#c0392b; }
  #usr-panel .usr-tab[data-tab="admins"]       .usr-tab-ico { background:#f3e8ec; color:#712333; }
  #usr-panel .usr-tab[data-tab="general"]      .usr-tab-ico { background:#eceafd; color:#4a3fc0; }
  #usr-panel .usr-tab.is-on { border-color:#712333; box-shadow:0 4px 14px rgba(113,35,51,.15); background:#fff8f9; }
  #usr-panel .usr-tab[data-tab="solicitudes"].tiene b { color:#b07800; }
  #usr-panel .usr-tab-pulso { animation:usrPulso 1.8s infinite; }
  @keyframes usrPulso { 0%,100%{box-shadow:0 0 0 0 rgba(240,160,0,.45)} 50%{box-shadow:0 0 0 7px rgba(240,160,0,0)} }

  #usr-panel .usr-filtros { background:#f7f7fb; border:1px solid #ececf3; border-radius:12px; padding:12px; margin-bottom:12px; }
  #usr-panel .usr-filtros-fila { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
  #usr-panel .usr-filtros .control.has-icons-left { flex:1 1 240px; min-width:200px; }
  #usr-panel .usr-sel { height:2.5em; border:1px solid #dbdbe5; border-radius:8px; padding:0 .6em; background:#fff; font:inherit; font-size:.9rem; max-width:100%; }
  #usr-panel .usr-sel.activo { border-color:#712333; background:#fff3f5; font-weight:600; }
  #usr-panel .usr-mas { display:none; }
  #usr-panel .usr-mas.abierto { display:flex; flex-wrap:wrap; gap:8px; margin-top:8px; }
  #usr-panel .usr-resumen { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:8px; margin:10px 2px 8px; font-size:.88rem; color:#6b6b7b; }
  #usr-panel .usr-chips { display:flex; flex-wrap:wrap; gap:6px; }
  #usr-panel .usr-chipf { background:#712333; color:#fff; border-radius:999px; padding:2px 10px; font-size:.78rem; cursor:pointer; border:0; }
  #usr-panel .usr-chipf::after { content:" ×"; opacity:.8; }

  #usr-panel .usr-persona { display:flex; align-items:center; gap:10px; min-width:0; }
  #usr-panel .usr-avatar { width:38px; height:38px; border-radius:50%; color:#fff; display:inline-flex; align-items:center; justify-content:center; font-weight:700; flex:none; }
  #usr-panel .usr-persona-txt { display:flex; flex-direction:column; min-width:0; text-align:left; }
  #usr-panel .usr-persona-txt small { color:#7a7a8a; word-break:break-all; }
  #usr-panel .usr-motivo { color:#c0392b !important; }
  #usr-panel .usr-chip-admin { background:#712333; color:#fff; border-radius:6px; font-size:.68rem; padding:0 6px; margin-left:6px; vertical-align:middle; }
  #usr-panel .usr-badge { display:inline-flex; align-items:center; gap:4px; border-radius:999px; padding:2px 10px; font-size:.78rem; font-weight:600; white-space:nowrap; }
  #usr-panel .usr-ok  { background:#e6f7ec; color:#1c7c3f; }
  #usr-panel .usr-no  { background:#fdeaea; color:#c0392b; }
  #usr-panel .usr-rev { background:#fff6e0; color:#9c6d00; }
  #usr-panel .usr-sin { background:#eeeef3; color:#5f5f70; }
  #usr-panel .usr-vacio { text-align:center; color:#8a8a99; padding:28px 10px; }
  #usr-panel .usr-vacio i { font-size:34px; display:block; }
  #usr-panel .usr-pag { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:8px; margin-top:12px; }
  #usr-panel .usr-pag .buttons { margin:0; }
  #usr-panel tr.usr-fila.es-solicitud td:first-child { box-shadow: inset 4px 0 0 #f0a000; }
  #usr-panel .usr-ayuda { display:none; margin:0 0 10px; padding:8px 12px; background:#fff9e8; border-left:4px solid #f0a000; border-radius:6px; color:#6b5200; font-size:.88rem; }

  @media (max-width: 900px) {
    #usr-panel .usr-tabs { grid-template-columns:repeat(2,1fr); }
    #usr-panel .usr-tab[data-tab="general"] { grid-column:1 / -1; }
  }
  #usr-panel .usr-avatar { overflow:hidden; position:relative; }
  #usr-panel .usr-avatar img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
  #modal-perfil .pf-av { overflow:hidden; position:relative; }
  #modal-perfil .pf-av img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
  #modal-perfil .pf-desc { background:#f7f7fb; border-radius:10px; padding:10px 12px; margin:0 0 16px; white-space:pre-line; }
  @media (max-width: 520px) {
    #usr-panel .usr-tab { padding:8px 10px; gap:8px; }
    #usr-panel .usr-tab .usr-tab-ico { width:30px; height:30px; font-size:17px; }
    #usr-panel .usr-tab b { font-size:1.15rem; }
    #usr-panel .usr-sel { flex:1 1 45%; }
  }
  #usr-panel .usr-abrir { cursor:pointer; }
  #usr-panel .usr-abrir:hover strong { text-decoration:underline; }
  #modal-perfil .modal-card { width:min(1040px,96vw); max-height:94vh; }
  #modal-perfil .modal-card-body { padding:22px 26px; }
  #modal-perfil .pf-av { width:112px !important; height:112px !important; font-size:46px !important; box-shadow:0 4px 14px rgba(0,0,0,.18); }
  #modal-perfil .pf-av.con-foto { cursor:zoom-in; }
  #modal-perfil .pf-cab h3 { font-size:1.7rem !important; }
  #modal-perfil .pf-sec { font-size:.8rem; text-transform:uppercase; letter-spacing:.05em; color:#712333; font-weight:700; margin:18px 0 8px; display:flex; align-items:center; gap:6px; }
  #modal-perfil .pf-desc { font-size:1.02rem; line-height:1.55; border-left:4px solid #712333; border-radius:0 10px 10px 0 !important; background:#fbf6f7 !important; }
  #modal-perfil .pf-desc.vacia { color:#8a8a99; font-style:italic; border-left-color:#ccc; background:#f7f7fb !important; }
  #pf-zoom { position:fixed; inset:0; background:rgba(0,0,0,.88); z-index:99999; display:none; align-items:center; justify-content:center; cursor:zoom-out; }
  #pf-zoom.on { display:flex; }
  #pf-zoom img { width:min(92vw,620px); height:min(86vh,620px); object-fit:contain; background:#111; border-radius:12px; box-shadow:0 10px 40px rgba(0,0,0,.5); }
  #modal-perfil .pf-cab { display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
  #modal-perfil .pf-av { width:72px; height:72px; border-radius:50%; background:#712333; color:#fff; display:flex; align-items:center; justify-content:center; font-size:32px; font-weight:700; flex:none; }
  #modal-perfil .pf-cab h3 { margin:0; font-size:1.4rem; font-weight:700; }
  #modal-perfil .pf-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:10px; margin:16px 0; }
  #modal-perfil .pf-dato { background:#f7f7fb; border-radius:10px; padding:10px 12px; }
  #modal-perfil .pf-dato small { display:block; color:#7a7a8a; font-size:.75rem; text-transform:uppercase; letter-spacing:.04em; }
  #modal-perfil .pf-dato span { font-weight:600; word-break:break-word; }
  #modal-perfil .pf-docs { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:12px; }
  #modal-perfil .pf-docs figure { margin:0; text-align:center; }
  #modal-perfil .pf-docs img { width:100%; max-height:420px; object-fit:contain; border:1px solid #eee; border-radius:8px; background:#fafafa; cursor:zoom-in; }
  #modal-perfil .pf-alerta { background:#fdeaea; color:#c0392b; border-radius:8px; padding:8px 12px; margin-top:10px; }
  @media (max-width:600px){ #modal-perfil .pf-grid{grid-template-columns:1fr;} #modal-perfil .modal-card{width:100vw;max-height:100vh;} }
</style>
</head>
<body>

<div id="app">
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
      <div class="navbar-end">
        <div class="navbar-item has-dropdown has-dropdown-with-icons has-divider has-user-avatar is-hoverable">
          <a class="navbar-link is-arrowless">
            <div class="is-user-avatar">
              <img src="https://avatars.dicebear.com/v2/initials/admin.svg" alt="Admin">
            </div>
            <div class="is-user-name"><span>Admin</span></div>
            <span class="icon"><i class="mdi mdi-chevron-down"></i></span>
          </a>
          <div class="navbar-dropdown">
            <a href="/admin/profile" class="navbar-item">
              <span class="icon"><i class="mdi mdi-account"></i></span>
              <span>Mi perfil</span>
            </a>
            <hr class="navbar-divider">
            <a href="#" class="navbar-item js-logout">
              <span class="icon"><i class="mdi mdi-logout"></i></span>
              <span>Cerrar sesión</span>
            </a>
          </div>
        </div>
        <a title="Cerrar sesión" href="#" class="navbar-item is-desktop-icon-only js-logout">
          <span class="icon"><i class="mdi mdi-logout"></i></span>
          <span>Cerrar sesión</span>
        </a>
      </div>
    </div>
  </nav>
@include('admin.partials.sidebar')
  <section class="section is-title-bar">
    <div class="level">
      <div class="level-left">
        <div class="level-item">
          <ul>
            <li>Admin</li>
            <li>Usuarios</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <section class="hero is-hero-bar">
    <div class="hero-body">
      <div class="level">
        <div class="level-left">
          <div class="level-item">
            <h1 class="title">Usuarios y verificación</h1>
          </div>
        </div>
        <div class="level-right">
          <div class="level-item">

          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="section is-main-section">

    @php
      // Se clasifica a cada persona UNA vez; las pestañas y filtros trabajan sobre estas filas.
      //  solicitud  = verificación pendiente Y ya subió documentos (hay que revisarla)
      //  verificado = verificación aprobada
      //  noverif    = todos los demás (sin documentos o rechazados)
      //  admin      = administradores: solo salen en "General"
      $filas = $usuarios->map(function ($u) {
          $ndocs = $u->documentosVerificacion->count();
          $ver = $u->verificacion_estado ?: 'pendiente';
          if ($u->rol === 'admin') { $cat = 'admin'; }
          elseif ($ver === 'aprobado') { $cat = 'verificado'; }
          elseif ($ver === 'pendiente' && $ndocs > 0) { $cat = 'solicitud'; }
          else { $cat = 'noverif'; }
          $sit = $ver === 'aprobado' ? 'verificado' : ($ver === 'rechazado' ? 'rechazado' : ($ndocs > 0 ? 'revision' : 'sin'));
          return (object) ['u' => $u, 'ndocs' => $ndocs, 'cat' => $cat, 'sit' => $sit];
      });
      $nSolic = $filas->where('cat', 'solicitud')->count();
      $nVerif = $filas->where('cat', 'verificado')->count();
      $nNoVer = $filas->where('cat', 'noverif')->count();
      $nAdmin = $filas->where('cat', 'admin')->count();
      $nTotal = $filas->count();
      $localidades = $usuarios->map(fn ($u) => $u->localidad->nombre ?? null)->filter()->unique()->sort()->values();
      $paleta = ['#6b1021', '#b12d25', '#c2410c', '#7c3aed', '#0f766e', '#1d4ed8', '#9d174d', '#4d7c0f'];
    @endphp

    <div class="card" id="solicitudes-verificacion" data-refrescable="solicitudes-verificacion">
      <div id="usr-panel">
      <header class="card-header">
        <p class="card-header-title"><span class="icon"><i class="mdi mdi-account-multiple default"></i></span>Usuarios y verificación</p>
        <button class="button is-link is-small" style="margin:8px 12px 0 0;" onclick="document.getElementById('modal-crear-admin').classList.add('is-active')">
          <span class="icon"><i class="mdi mdi-shield-plus"></i></span>
          <span>Crear administrador</span>
        </button>
      </header>
      <div class="card-content">

        {{-- ===== Apartados ===== --}}
        <div class="usr-tabs" role="tablist">
          <button type="button" class="usr-tab {{ $nSolic ? 'tiene usr-tab-pulso' : '' }}" data-tab="solicitudes" role="tab">
            <span class="usr-tab-ico"><i class="mdi mdi-shield-search"></i></span>
            <span><b>{{ $nSolic }}</b><small>Solicitudes de verificación</small></span>
          </button>
          <button type="button" class="usr-tab" data-tab="verificados" role="tab">
            <span class="usr-tab-ico"><i class="mdi mdi-check-decagram"></i></span>
            <span><b>{{ $nVerif }}</b><small>Verificados</small></span>
          </button>
          <button type="button" class="usr-tab" data-tab="noverif" role="tab">
            <span class="usr-tab-ico"><i class="mdi mdi-shield-off-outline"></i></span>
            <span><b>{{ $nNoVer }}</b><small>No verificados</small></span>
          </button>
          <button type="button" class="usr-tab" data-tab="admins" role="tab">
            <span class="usr-tab-ico"><i class="mdi mdi-shield-account"></i></span>
            <span><b>{{ $nAdmin }}</b><small>Administradores</small></span>
          </button>
          <button type="button" class="usr-tab" data-tab="general" role="tab">
            <span class="usr-tab-ico"><i class="mdi mdi-account-group"></i></span>
            <span><b>{{ $nTotal }}</b><small>General (todos)</small></span>
          </button>
        </div>

        <p class="usr-ayuda" id="usr-ayuda-solic">Estas personas ya subieron sus documentos y esperan que los revises. Toca <strong>Revisar</strong> para aprobar o rechazar.</p>

        {{-- ===== Filtros ===== --}}
        <div class="usr-filtros">
          <div class="usr-filtros-fila">
            <div class="control has-icons-left">
              <input class="input" type="search" id="usr-buscar" placeholder="Buscar por nombre, email, teléfono o localidad…" autocomplete="off">
              <span class="icon is-small is-left"><i class="mdi mdi-magnify"></i></span>
            </div>
            <select class="usr-sel" id="usr-f-loc" title="Localidad">
              <option value="">Todas las localidades</option>
              @foreach ($localidades as $loc) <option value="{{ $loc }}">{{ $loc }}</option> @endforeach
            </select>
            <select class="usr-sel" id="usr-f-modo" title="Modo">
              <option value="">Todos los modos</option>
              <option value="trabajador">Trabajador</option>
              <option value="empleador">Empleador</option>
            </select>
            <select class="usr-sel" id="usr-f-orden" title="Ordenar">
              <option value="nombre-asc">Nombre A → Z</option>
              <option value="nombre-desc">Nombre Z → A</option>
              <option value="fecha-desc">Más recientes primero</option>
              <option value="fecha-asc">Más antiguos primero</option>
            </select>
            <button type="button" class="button is-light" id="usr-mas-btn"><span class="icon"><i class="mdi mdi-tune"></i></span><span>Más filtros</span></button>
          </div>
          <div class="usr-mas" id="usr-mas">
            <select class="usr-sel" id="usr-f-cuenta" title="Estado de la cuenta">
              <option value="">Cuenta: todas</option>
              <option value="activo">Activas</option>
              <option value="suspendido">Suspendidas</option>
            </select>
            <select class="usr-sel" id="usr-f-sit" title="Situación de verificación">
              <option value="">Verificación: todas</option>
              <option value="verificado">Verificado</option>
              <option value="revision">En revisión</option>
              <option value="rechazado">Rechazado</option>
              <option value="sin">Sin documentos</option>
            </select>
            <select class="usr-sel" id="usr-f-rol" title="Rol">
              <option value="">Rol: todos</option>
              <option value="admin">Solo administradores</option>
              <option value="user">Sin administradores</option>
            </select>
            <select class="usr-sel" id="usr-f-docs" title="Documentos">
              <option value="">Documentos: todos</option>
              <option value="con">Con documentos</option>
              <option value="sin">Sin documentos</option>
            </select>
            <select class="usr-sel" id="usr-f-reg" title="Fecha de registro">
              <option value="">Registro: cualquier fecha</option>
              <option value="7">Últimos 7 días</option>
              <option value="30">Últimos 30 días</option>
              <option value="90">Últimos 90 días</option>
            </select>
          </div>
        </div>

        <div class="usr-resumen">
          <span id="usr-cuenta">—</span>
          <span class="usr-chips" id="usr-chips"></span>
          <span>
            <button type="button" class="button is-small is-light" id="usr-limpiar"><span class="icon"><i class="mdi mdi-filter-remove"></i></span><span>Limpiar filtros</span></button>
            <button type="button" class="button is-small is-light" id="usr-csv" title="Descarga lo que estás viendo con los filtros aplicados"><span class="icon"><i class="mdi mdi-download"></i></span><span>CSV</span></button>
          </span>
        </div>

        {{-- ===== Tabla única: las pestañas y filtros muestran/ocultan filas ===== --}}
        <table class="table is-fullwidth is-striped is-hoverable" id="usr-tabla">
          <thead>
            <tr>
              <th>Usuario</th><th>Teléfono</th><th>Localidad</th><th>Modo</th><th>Verificación</th><th>Cuenta</th><th>Registro</th><th class="is-actions-cell">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbl-usuarios">
            @foreach ($filas as $f)
              @php
                $u = $f->u;
                $esAdminFila = $u->rol === 'admin';
                $inicial = mb_strtoupper(mb_substr(trim((string) $u->nombre) ?: '?', 0, 1));
                $buscar = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(trim(($u->nombre ?? '') . ' ' . ($u->email ?? '') . ' ' . ($u->telefono ?? '') . ' ' . ($u->localidad->nombre ?? ''))));
                $docsJson = $u->documentosVerificacion->map(fn ($d) => ['id' => $d->id, 'tipo_documento' => $d->tipo_documento, 'archivo' => $d->archivo, 'estado' => $d->estado ?? null])->values();
              @endphp
              <tr class="usr-fila {{ $f->cat === 'solicitud' ? 'es-solicitud' : '' }}"
                  data-id="{{ $u->id }}"
                  data-nombre="{{ $u->nombre }}"
                  data-cat="{{ $f->cat }}"
                  data-sit="{{ $f->sit }}"
                  data-buscar="{{ $buscar }}"
                  data-ordnombre="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii((string) $u->nombre)) }}"
                  data-loc="{{ $u->localidad->nombre ?? '' }}"
                  data-modo="{{ $u->modo_activo ?? 'trabajador' }}"
                  data-cuenta="{{ $u->estado }}"
                  data-docs="{{ $f->ndocs }}"
                  data-admin="{{ $esAdminFila ? 1 : 0 }}"
                  data-fecha="{{ optional($u->created_at)->timestamp ?? 0 }}"
                  data-foto="{{ $u->foto_perfil }}"
                  data-desc="{{ $u->descripcion }}"
                  data-email="{{ $u->email }}"
                  data-tel="{{ $u->telefono ?? '' }}"
                  data-motivo="{{ $u->motivo_suspension }}"
                  data-registro="{{ optional($u->created_at)->format('d/m/Y H:i') ?? '' }}"
                  data-docsjson="{{ json_encode($docsJson) }}">
                <td data-label="Usuario">
                  <div class="usr-persona usr-abrir" role="button" tabindex="0" title="Ver perfil" onclick="verPerfil(this)" onkeydown="if(event.key==='Enter')verPerfil(this)">
                    <span class="usr-avatar" style="background:{{ $paleta[$u->id % count($paleta)] }}">{{ $inicial }}@if ($u->foto_perfil)<img src="{{ $u->foto_perfil }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
                    <div class="usr-persona-txt">
                      <strong>{{ $u->nombre }} @if ($esAdminFila)<span class="usr-chip-admin">Admin</span>@endif</strong>
                      <small>{{ $u->email }}</small>
                      @if ($u->motivo_suspension)
                        <small class="usr-motivo"><i class="mdi mdi-alert-circle-outline"></i> {{ $u->motivo_suspension }}</small>
                      @endif
                    </div>
                  </div>
                </td>
                <td data-label="Teléfono">{{ $u->telefono ?? '—' }}</td>
                <td data-label="Localidad">{{ $u->localidad->nombre ?? '—' }}</td>
                <td data-label="Modo"><span class="tag {{ ($u->modo_activo ?? 'trabajador') === 'empleador' ? 'is-link' : 'is-primary' }}">{{ $u->modo_activo ?? 'trabajador' }}</span></td>
                <td data-label="Verificación">
                  @if ($f->sit === 'verificado')
                    <span class="usr-badge usr-ok"><i class="mdi mdi-check-decagram"></i> Verificado</span>
                  @elseif ($f->sit === 'rechazado')
                    <span class="usr-badge usr-no"><i class="mdi mdi-close-circle-outline"></i> Rechazado</span>
                  @elseif ($f->sit === 'revision')
                    <span class="usr-badge usr-rev"><i class="mdi mdi-clock-outline"></i> En revisión · {{ $f->ndocs }} archivo(s)</span>
                  @else
                    <span class="usr-badge usr-sin"><i class="mdi mdi-minus-circle-outline"></i> Sin documentos</span>
                  @endif
                </td>
                <td data-label="Cuenta"><span class="tag {{ $u->estado === 'suspendido' ? 'is-suspendido' : ($u->estado === 'activo' ? 'is-success' : 'is-grey-dark') }}">{{ $u->estado }}</span></td>
                <td data-label="Registro" class="usr-fecha">{{ optional($u->created_at)->format('d/m/Y') ?? '—' }}</td>
                <td class="is-actions-cell" data-label="Acciones">
                  <div class="buttons is-right">
                    @if ($f->ndocs)
                      <button type="button" class="button is-small {{ $f->cat === 'solicitud' ? 'is-warning' : 'is-info' }}"
                              title="{{ $f->cat === 'solicitud' ? 'Revisar documentos' : 'Ver documentos' }}"
                              onclick="verDocumentos(this)"
                              data-docs="{{ json_encode($docsJson) }}">
                        <span class="icon"><i class="mdi mdi-file-eye"></i></span>
                        @if ($f->cat === 'solicitud') <span>Revisar</span> @endif
                      </button>
                    @endif
                    @if ($u->estado === 'suspendido')
                      <button type="button" class="button is-small is-success" title="Reactivar" onclick="reactivarUsuario(this)">
                        <span class="icon"><i class="mdi mdi-lock-open"></i></span>
                      </button>
                    @elseif (! $esAdminFila)
                      <button type="button" class="button is-small is-dark" title="Suspender cuenta" onclick="abrirSuspension(this)">
                        <span class="icon"><i class="mdi mdi-account-lock"></i></span>
                      </button>
                    @endif
                    @if ($esAdminFila && $u->id !== auth()->id())
                      <button type="button" class="button is-small is-warning" title="Quitar administrador" onclick="quitarAdmin(this)">
                        <span class="icon"><i class="mdi mdi-shield-off"></i></span>
                      </button>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div class="usr-vacio" id="usr-vacio" style="display:none;"><i class="mdi mdi-account-search-outline"></i><span id="usr-vacio-txt">No hay usuarios con esos filtros.</span></div>

        <div class="usr-pag">
          <span>
            Mostrar
            <select class="usr-sel" id="usr-f-tam"><option>10</option><option selected>25</option><option>50</option><option>100</option></select>
            por página
          </span>
          <div class="buttons">
            <button type="button" class="button is-small" id="usr-prev"><span class="icon"><i class="mdi mdi-chevron-left"></i></span></button>
            <span id="usr-pagina" style="padding:0 8px;">1 / 1</span>
            <button type="button" class="button is-small" id="usr-next"><span class="icon"><i class="mdi mdi-chevron-right"></i></span></button>
          </div>
        </div>

      </div>
      </div>
    </div>

    <div id="modal-perfil" class="modal">
      <div class="modal-background" onclick="cerrarPerfil()"></div>
      <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title">Perfil del usuario</p>
          <button class="delete" aria-label="close" onclick="cerrarPerfil()"></button>
        </header>
        <section class="modal-card-body" id="pf-cuerpo"></section>
        <footer class="modal-card-foot" id="pf-pie" style="flex-wrap:wrap; gap:6px;"></footer>
      </div>
    </div>

    <div id="modal-verificacion" class="modal">
      <div class="modal-background" onclick="document.getElementById('modal-verificacion').classList.remove('is-active')"></div>
      <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title">Documentos de <span id="modal-verif-nombre"></span></p>
          <button class="delete" aria-label="close" onclick="document.getElementById('modal-verificacion').classList.remove('is-active')"></button>
        </header>
        <section class="modal-card-body">
          <input type="hidden" id="modal-verif-usuario-id">
          <div class="columns" id="modal-verif-docs"></div>
        </section>
        <footer class="modal-card-foot">
          <button class="button is-success" onclick="resolverVerificacion('aprobado')"><span class="icon"><i class="mdi mdi-check"></i></span><span>Aprobar</span></button>
          <button class="button is-danger" onclick="resolverVerificacion('rechazado')"><span class="icon"><i class="mdi mdi-close"></i></span><span>Rechazar</span></button>
          <button class="button" onclick="document.getElementById('modal-verificacion').classList.remove('is-active')">Cancelar</button>
        </footer>
      </div>
    </div>

    <div id="modal-crear-admin" class="modal">
      <div class="modal-background" onclick="document.getElementById('modal-crear-admin').classList.remove('is-active')"></div>
      <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title"><i class="mdi mdi-shield-plus"></i>&nbsp; Crear administrador</p>
          <button class="delete" aria-label="close" onclick="document.getElementById('modal-crear-admin').classList.remove('is-active')"></button>
        </header>
        <section class="modal-card-body">
          <p class="mb-4 has-text-grey">Esto crea una cuenta <strong>nueva y separada</strong>, solo para administración — no toca ninguna cuenta existente.</p>
          <div class="field">
            <label class="label">Nombre completo</label>
            <div class="control">
              <input class="input" type="text" id="admin-nombre" placeholder="Nombre del administrador">
            </div>
          </div>
          <div class="field">
            <label class="label">Correo electrónico</label>
            <div class="control">
              <input class="input" type="email" id="admin-email" placeholder="admin@ejemplo.com">
            </div>
          </div>
          <div class="field">
            <label class="label">Contraseña</label>
            <div class="control">
              <input class="input" type="password" id="admin-password" placeholder="Mínimo 8 caracteres">
            </div>
          </div>
          <div class="field">
            <label class="label">Confirmar contraseña</label>
            <div class="control">
              <input class="input" type="password" id="admin-password-confirm" placeholder="Repite la contraseña">
            </div>
          </div>
        </section>
        <footer class="modal-card-foot">
          <button class="button is-link" onclick="crearAdmin()"><i class="mdi mdi-content-save"></i>&nbsp;Crear cuenta</button>
          <button class="button" onclick="document.getElementById('modal-crear-admin').classList.remove('is-active')">Cancelar</button>
        </footer>
      </div>
    </div>

    <div id="modal-suspender" class="modal">
      <div class="modal-background" onclick="document.getElementById('modal-suspender').classList.remove('is-active')"></div>
      <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title">Suspender cuenta de <span id="modal-susp-nombre"></span></p>
          <button class="delete" aria-label="close" onclick="document.getElementById('modal-suspender').classList.remove('is-active')"></button>
        </header>
        <section class="modal-card-body">
          <input type="hidden" id="modal-susp-usuario-id">
          <div class="field">
            <label class="label">Motivo de la suspensión</label>
            <div class="control">
              <textarea class="textarea" id="modal-susp-motivo" placeholder="Ej. reportes por fraude, contenido falso, etc."></textarea>
            </div>
          </div>
        </section>
        <footer class="modal-card-foot">
          <button class="button is-danger" onclick="confirmarSuspension()"><span class="icon"><i class="mdi mdi-account-lock"></i></span><span>Suspender</span></button>
          <button class="button" onclick="document.getElementById('modal-suspender').classList.remove('is-active')">Cancelar</button>
        </footer>
      </div>
    </div>

  </section>
  <footer class="footer">
    <div class="container-fluid">
      <div class="level">
        <div class="level-left">
          <div class="level-item">
            © 2026, Empleabilidad Zacapoaxtla
          </div>
        </div>
        <div class="level-right">
          <div class="level-item">
            <div class="logo">
              <a href="https://justboil.me"><img src="{{ asset('assets/admin/img/justboil-logo.svg') }}" alt="JustBoil.me" style="height:20px;"></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>
</div>

<script type="text/javascript" src="{{ asset('assets/admin/js/main.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/admin-pro.js') }}"></script>
<script>
  // ===== Perfil grande del usuario =====
  let perfilFila = null;
  function zoomFoto(src) {
    let z = document.getElementById('pf-zoom');
    if (!z) { z = document.createElement('div'); z.id = 'pf-zoom'; z.innerHTML = '<img alt="">'; z.onclick = () => z.classList.remove('on'); document.body.appendChild(z); }
    z.firstChild.src = src; z.classList.add('on');
  }
  document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') { const z = document.getElementById('pf-zoom'); if (z) z.classList.remove('on'); } });
  function cerrarPerfil() { document.getElementById('modal-perfil').classList.remove('is-active'); }
  function verPerfil(el) {
    const tr = el.closest('tr'); perfilFila = tr; const d = tr.dataset;
    const docs = JSON.parse(d.docsjson || '[]');
    const e = AdminUI.esc;
    const ver = { verificado: ['usr-ok', 'Verificado'], rechazado: ['usr-no', 'Rechazado'], revision: ['usr-rev', 'En revisión'], sin: ['usr-sin', 'Sin documentos'] }[d.sit];
    const susp = d.cuenta === 'suspendido';
    document.getElementById('pf-cuerpo').innerHTML = `
      <div class="pf-cab">
        <div class="pf-av ${d.foto ? 'con-foto' : ''}" ${d.foto ? `onclick="zoomFoto('${e(d.foto)}')" title="Ver foto en grande"` : ''}>${e((d.nombre || '?').trim().charAt(0).toUpperCase())}${d.foto ? `<img src="${e(d.foto)}" alt="" onerror="this.parentNode.classList.remove('con-foto');this.remove()">` : ''}</div>
        <div>
          <h3>${e(d.nombre)}</h3>
          <div style="margin-top:6px; display:flex; gap:6px; flex-wrap:wrap;">
            <span class="usr-badge ${ver[0]}">${ver[1]}</span>
            <span class="tag ${susp ? 'is-suspendido' : 'is-success'}">${e(d.cuenta)}</span>
            ${d.admin === '1' ? '<span class="tag is-link">Administrador</span>' : ''}
          </div>
        </div>
      </div>
      ${susp && d.motivo ? `<div class="pf-alerta"><strong>Motivo de suspensión:</strong> ${e(d.motivo)}</div>` : ''}
      <div class="pf-sec"><i class="mdi mdi-text-account"></i> Descripción del perfil</div>
      ${d.desc && d.desc.trim() ? `<p class="pf-desc">${e(d.desc)}</p>` : '<p class="pf-desc vacia">Este usuario no escribió ninguna descripción.</p>'}
      <div class="pf-sec"><i class="mdi mdi-card-account-details-outline"></i> Datos de contacto</div>
      <div class="pf-grid">
        <div class="pf-dato"><small>Correo</small><span>${e(d.email)}</span></div>
        <div class="pf-dato"><small>Teléfono</small><span>${e(d.tel || '—')}</span></div>
        <div class="pf-dato"><small>Localidad</small><span>${e(d.loc || '—')}</span></div>
        <div class="pf-dato"><small>Modo activo</small><span style="text-transform:capitalize">${e(d.modo)}</span></div>
        <div class="pf-dato"><small>Registro</small><span>${e(d.registro || '—')}</span></div>
        <div class="pf-dato"><small>ID</small><span>#${e(d.id)}</span></div>
      </div>
      <div class="pf-sec"><i class="mdi mdi-shield-check-outline"></i> Documentos de verificación</div>
      ${docs.length ? `<div class="pf-docs">${docs.map(x => `
        <figure><figcaption class="label" style="text-transform:capitalize">${e(x.tipo_documento)}</figcaption>
        <a href="${e(x.archivo)}" target="_blank" rel="noopener"><img src="${e(x.archivo)}" alt="${e(x.tipo_documento)}"></a></figure>`).join('')}</div>`
        : '<p class="has-text-grey">Este usuario no ha subido documentos.</p>'}`;
    let pie = '';
    if (d.sit === 'revision') {
      pie += '<button class="button is-success" onclick="perfilResolver(\'aprobado\')"><span class="icon"><i class="mdi mdi-check"></i></span><span>Aprobar</span></button>';
      pie += '<button class="button is-danger" onclick="perfilResolver(\'rechazado\')"><span class="icon"><i class="mdi mdi-close"></i></span><span>Rechazar</span></button>';
    }
    if (susp) pie += '<button class="button is-success is-light" onclick="perfilAccion(\'reactivar\')"><span class="icon"><i class="mdi mdi-lock-open"></i></span><span>Reactivar</span></button>';
    else if (d.admin !== '1') pie += '<button class="button is-dark" onclick="perfilAccion(\'suspender\')"><span class="icon"><i class="mdi mdi-account-lock"></i></span><span>Suspender</span></button>';
    pie += '<button class="button" onclick="cerrarPerfil()">Cerrar</button>';
    document.getElementById('pf-pie').innerHTML = pie;
    document.getElementById('modal-perfil').classList.add('is-active');
  }
  function perfilResolver(estado) {
    document.getElementById('modal-verif-usuario-id').value = perfilFila.dataset.id;
    cerrarPerfil(); resolverVerificacion(estado);
  }
  function perfilAccion(que) {
    const btn = perfilFila.querySelector(que === 'reactivar' ? '[onclick^="reactivarUsuario"]' : '[onclick^="abrirSuspension"]');
    cerrarPerfil(); if (btn) btn.click();
  }

  // ===== Ver documentos de verificación =====
  function verDocumentos(btn) {
    const docs = JSON.parse(btn.dataset.docs || '[]');
    const fila = btn.closest('tr');
    const usuarioId = fila.dataset.id;
    const nombre = fila.dataset.nombre;
    document.getElementById('modal-verif-nombre').textContent = nombre;
    document.getElementById('modal-verif-docs').innerHTML = docs.map(d => `
      <div class="column is-half has-text-centered">
        <p class="label" style="text-transform:capitalize">${AdminUI.esc(d.tipo_documento)}</p>
        <img src="${AdminUI.esc(d.archivo)}" style="max-width:100%; border-radius:6px; border:1px solid #eee;">
      </div>`).join('');
    document.getElementById('modal-verif-usuario-id').value = usuarioId;
    document.getElementById('modal-verificacion').classList.add('is-active');
  }

  function resolverVerificacion(nuevoEstado) {
    const id = document.getElementById('modal-verif-usuario-id').value;
    const confirmMsg = nuevoEstado === 'aprobado'
      ? '¿Aprobar la verificación de este usuario?'
      : '¿Rechazar la verificación de este usuario?';
    if (!confirm(confirmMsg)) return;

    fetch(`/admin/usuarios/${id}/verificacion`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
      },
      body: JSON.stringify({ estado: nuevoEstado }),
    })
      .then(res => { if (!res.ok) throw new Error(); return res.json(); })
      .then(() => {
        document.getElementById('modal-verificacion').classList.remove('is-active');
        return AdminUI.refrescar('Listo ✔');
      })
      .catch(() => AdminUI.error('Ocurrió un error al guardar la verificación. Intenta de nuevo.'));
  }

  // ===== Suspender / reactivar cuenta (guarda de verdad en la base de datos) =====
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

  function abrirSuspension(btn) {
    const id = btn.closest('tr').dataset.id;
    const nombre = btn.closest('tr').dataset.nombre;
    document.getElementById('modal-susp-nombre').textContent = nombre;
    document.getElementById('modal-susp-usuario-id').value = id;
    document.getElementById('modal-susp-motivo').value = '';
    document.getElementById('modal-suspender').classList.add('is-active');
  }

  function confirmarSuspension() {
    const id = document.getElementById('modal-susp-usuario-id').value;
    const motivo = document.getElementById('modal-susp-motivo').value.trim();

    fetch(`/admin/usuarios/${id}/suspender`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify({ motivo: motivo }),
    })
      .then(res => {
        if (!res.ok) throw new Error('No se pudo suspender');
        document.getElementById('modal-suspender').classList.remove('is-active');
        return AdminUI.refrescar('Listo ✔');
      })
      .catch(() => AdminUI.error('Ocurrió un error al suspender la cuenta. Intenta de nuevo.'));
  }

  function reactivarUsuario(btn) {
    const id = btn.closest('tr').dataset.id;
    if (!confirm('¿Reactivar esta cuenta?')) return;

    fetch(`/admin/usuarios/${id}/reactivar`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
    })
      .then(res => {
        if (!res.ok) throw new Error('No se pudo reactivar');
        return AdminUI.refrescar('Listo ✔');
      })
      .catch(() => AdminUI.error('Ocurrió un error al reactivar la cuenta. Intenta de nuevo.'));
  }

  function crearAdmin() {
    const nombre = document.getElementById('admin-nombre').value.trim();
    const email = document.getElementById('admin-email').value.trim();
    const password = document.getElementById('admin-password').value;
    const passwordConfirm = document.getElementById('admin-password-confirm').value;

    if (!nombre || !email || !password) {
      AdminUI.error('Llena todos los campos.');
      return;
    }
    if (password.length < 8) {
      AdminUI.error('La contraseña debe tener al menos 8 caracteres.');
      return;
    }
    if (password !== passwordConfirm) {
      AdminUI.error('Las contraseñas no coinciden.');
      return;
    }

    fetch('/admin/usuarios/crear-admin', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify({
        nombre: nombre,
        email: email,
        password: password,
        password_confirmation: passwordConfirm,
      }),
    })
      .then(res => res.json().then(data => ({ ok: res.ok, data })))
      .then(({ ok, data }) => {
        if (!ok) {
          let msg = data.message || 'Ocurrió un error al crear la cuenta.';
          if (data.errors) msg = Object.values(data.errors).flat().join(' ');
          AdminUI.error('' + msg);
          return;
        }
        AdminUI.error('Administrador creado correctamente.');
        return AdminUI.refrescar('Listo ✔');
      })
      .catch(() => AdminUI.error('Ocurrió un error de conexión.'));
  }

  function quitarAdmin(btn) {
    const id = btn.closest('tr').dataset.id;
    const nombre = btn.closest('tr').dataset.nombre;
    if (!confirm(`¿Quitarle el rol de administrador a ${nombre}? Va a volver a ser un usuario normal.`)) return;

    fetch(`/admin/usuarios/${id}/quitar-admin`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
    })
      .then(res => res.json().then(data => ({ ok: res.ok, data })))
      .then(({ ok, data }) => {
        if (!ok) { AdminUI.error('' + (data.error || 'Ocurrió un error.')); return; }
        return AdminUI.refrescar('Listo ✔');
      })
      .catch(() => AdminUI.error('Ocurrió un error al quitar el rol de administrador. Intenta de nuevo.'));
  }


  // ===== Panel de usuarios: apartados + filtros (todo en el navegador, sin recargar) =====
  (function () {
    const KEY = 'usrPanelEstado';
    const $ = (id) => document.getElementById(id);
    const norm = (s) => (s || '').toString().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
    const VACIO = { tab: null, q: '', loc: '', modo: '', orden: 'nombre-asc', cuenta: '', sit: '', rol: '', docs: '', reg: '', tam: '25', pag: 1, mas: false };
    let st = Object.assign({}, VACIO);
    try { Object.assign(st, JSON.parse(sessionStorage.getItem(KEY) || '{}')); } catch (e) {}
    const guardar = () => { try { sessionStorage.setItem(KEY, JSON.stringify(st)); } catch (e) {} };

    const CAMPOS = { 'usr-buscar': 'q', 'usr-f-loc': 'loc', 'usr-f-modo': 'modo', 'usr-f-orden': 'orden', 'usr-f-cuenta': 'cuenta', 'usr-f-sit': 'sit', 'usr-f-rol': 'rol', 'usr-f-docs': 'docs', 'usr-f-reg': 'reg', 'usr-f-tam': 'tam' };
    const ETIQ = { q: 'Búsqueda', loc: 'Localidad', modo: 'Modo', cuenta: 'Cuenta', sit: 'Verificación', rol: 'Rol', docs: 'Documentos', reg: 'Registro' };
    const VACIOS_TXT = {
      solicitudes: 'No hay solicitudes de verificación pendientes. 🎉',
      verificados: 'Todavía no hay usuarios verificados.',
      noverif: 'No hay usuarios sin verificar.',
      admins: 'No hay administradores.',
      general: 'No hay usuarios con esos filtros.'
    };

    function sincronizar(panel) {
      Object.keys(CAMPOS).forEach(function (id) { const el = $(id); if (el) el.value = st[CAMPOS[id]]; });
      const mas = $('usr-mas'); if (mas) mas.classList.toggle('abierto', !!st.mas);
      if (!st.tab) {
        const hay = panel.querySelector('.usr-tab[data-tab="solicitudes"].tiene');
        st.tab = hay ? 'solicitudes' : 'general';
      }
    }

    function cumple(tr, f) {
      const d = tr.dataset;
      if (f.tab === 'solicitudes' && d.cat !== 'solicitud') return false;
      if (f.tab === 'verificados' && d.cat !== 'verificado') return false;
      if (f.tab === 'noverif' && d.cat !== 'noverif') return false;
      if (f.tab === 'admins' && d.cat !== 'admin') return false;
      if (f.q) { const palabras = norm(f.q).split(/\s+/); for (const p of palabras) { if (d.buscar.indexOf(p) === -1) return false; } }
      if (f.loc && d.loc !== f.loc) return false;
      if (f.modo && d.modo !== f.modo) return false;
      if (f.cuenta && d.cuenta !== f.cuenta) return false;
      if (f.sit && d.sit !== f.sit) return false;
      if (f.rol === 'admin' && d.admin !== '1') return false;
      if (f.rol === 'user' && d.admin === '1') return false;
      if (f.docs === 'con' && +d.docs === 0) return false;
      if (f.docs === 'sin' && +d.docs > 0) return false;
      if (f.reg) { const limite = Date.now() / 1000 - (+f.reg) * 86400; if (!(+d.fecha >= limite)) return false; }
      return true;
    }

    function aplicar() {
      const panel = $('usr-panel'); if (!panel) return;
      const tbody = $('tbl-usuarios');
      const filas = Array.prototype.slice.call(tbody.querySelectorAll('tr.usr-fila'));

      // pestañas
      panel.querySelectorAll('.usr-tab').forEach(function (b) {
        const on = b.dataset.tab === st.tab;
        b.classList.toggle('is-on', on); b.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      $('usr-ayuda-solic').style.display = st.tab === 'solicitudes' ? 'block' : 'none';

      // filtrar
      const ok = filas.filter(function (tr) { return cumple(tr, st); });

      // ordenar (reacomoda las filas dentro del tbody)
      const [campo, dir] = st.orden.split('-'); const m = dir === 'desc' ? -1 : 1;
      ok.sort(function (a, b) {
        if (campo === 'fecha') return (a.dataset.fecha - b.dataset.fecha) * m;
        return a.dataset.ordnombre.localeCompare(b.dataset.ordnombre) * m;
      });
      filas.forEach(function (tr) { tr.style.display = 'none'; });
      ok.forEach(function (tr) { tbody.appendChild(tr); });

      // paginar
      const tam = parseInt(st.tam, 10) || 25;
      const paginas = Math.max(1, Math.ceil(ok.length / tam));
      if (st.pag > paginas) st.pag = paginas; if (st.pag < 1) st.pag = 1;
      const ini = (st.pag - 1) * tam;
      ok.forEach(function (tr, i) { tr.style.display = (i >= ini && i < ini + tam) ? '' : 'none'; });

      // textos
      $('usr-cuenta').innerHTML = ok.length
        ? 'Mostrando <strong>' + (ini + 1) + '–' + Math.min(ini + tam, ok.length) + '</strong> de <strong>' + ok.length + '</strong>'
        : 'Sin resultados';
      $('usr-pagina').textContent = st.pag + ' / ' + paginas;
      $('usr-prev').disabled = st.pag <= 1; $('usr-next').disabled = st.pag >= paginas;
      const hayFiltros = Object.keys(ETIQ).some(function (k) { return st[k]; });
      $('usr-vacio').style.display = ok.length ? 'none' : 'block';
      $('usr-vacio-txt').textContent = hayFiltros ? 'Ningún usuario coincide con esos filtros.' : VACIOS_TXT[st.tab];
      $('usr-tabla').style.display = ok.length ? '' : 'none';
      $('usr-limpiar').style.display = hayFiltros ? '' : 'none';

      // marcar selects activos + chips
      Object.keys(CAMPOS).forEach(function (id) { const el = $(id), k = CAMPOS[id]; if (el && ETIQ[k]) el.classList.toggle('activo', !!st[k]); });
      const chips = $('usr-chips'); chips.innerHTML = '';
      Object.keys(ETIQ).forEach(function (k) {
        if (!st[k]) return;
        const b = document.createElement('button'); b.type = 'button'; b.className = 'usr-chipf'; b.dataset.quitar = k;
        let v = st[k];
        const sel = $(Object.keys(CAMPOS).find(function (id) { return CAMPOS[id] === k; }));
        if (sel && sel.tagName === 'SELECT') { const op = sel.options[sel.selectedIndex]; if (op) v = op.textContent; }
        b.textContent = ETIQ[k] + ': ' + v; chips.appendChild(b);
      });
      guardar();
    }

    function csv() {
      const filas = Array.prototype.slice.call($('tbl-usuarios').querySelectorAll('tr.usr-fila')).filter(function (tr) { return cumple(tr, st); });
      const cel = function (t) { t = (t || '').toString().replace(/\s+/g, ' ').trim(); if (/^[=+\-@]/.test(t)) t = "'" + t; return '"' + t.replace(/"/g, '""') + '"'; };
      const lineas = [['Nombre', 'Email', 'Teléfono', 'Localidad', 'Modo', 'Verificación', 'Cuenta', 'Registro'].map(cel).join(',')];
      filas.forEach(function (tr) {
        const c = tr.children;
        lineas.push([tr.dataset.nombre, c[0].querySelector('small').textContent, c[1].textContent, c[2].textContent, c[3].textContent, c[4].textContent, c[5].textContent, c[6].textContent].map(cel).join(','));
      });
      const blob = new Blob(['﻿' + lineas.join('\r\n')], { type: 'text/csv;charset=utf-8' });
      const a = document.createElement('a'); a.href = URL.createObjectURL(blob);
      a.download = 'usuarios-' + st.tab + '-' + new Date().toISOString().slice(0, 10) + '.csv';
      document.body.appendChild(a); a.click(); a.remove();
    }

    // Eventos delegados: siguen funcionando aunque AdminUI.refrescar reemplace el panel.
    document.addEventListener('click', function (e) {
      const panel = e.target.closest('#usr-panel'); if (!panel) return;
      const tab = e.target.closest('.usr-tab');
      if (tab) { st.tab = tab.dataset.tab; st.pag = 1; aplicar(); return; }
      const chip = e.target.closest('.usr-chipf');
      if (chip) { st[chip.dataset.quitar] = ''; const id = Object.keys(CAMPOS).find(function (i) { return CAMPOS[i] === chip.dataset.quitar; }); if ($(id)) $(id).value = ''; st.pag = 1; aplicar(); return; }
      if (e.target.closest('#usr-mas-btn')) { st.mas = !st.mas; $('usr-mas').classList.toggle('abierto', st.mas); guardar(); return; }
      if (e.target.closest('#usr-limpiar')) { const tab = st.tab, tam = st.tam, mas = st.mas; st = Object.assign({}, VACIO, { tab: tab, tam: tam, mas: mas }); sincronizar(panel); aplicar(); return; }
      if (e.target.closest('#usr-csv')) { csv(); return; }
      if (e.target.closest('#usr-prev')) { st.pag--; aplicar(); return; }
      if (e.target.closest('#usr-next')) { st.pag++; aplicar(); return; }
    });
    function cambio(e) {
      const k = CAMPOS[e.target.id]; if (!k || !e.target.closest('#usr-panel')) return;
      st[k] = e.target.value; st.pag = 1; aplicar();
    }
    document.addEventListener('input', function (e) { if (e.target.id === 'usr-buscar') cambio(e); });
    document.addEventListener('change', function (e) { if (e.target.id !== 'usr-buscar') cambio(e); });

    // Arranque, y re-arranque si el panel se vuelve a pintar (AdminUI.refrescar).
    function arrancar() {
      const panel = $('usr-panel');
      if (!panel || panel.dataset.listo) return;
      panel.dataset.listo = '1'; sincronizar(panel); aplicar();
    }
    arrancar();
    new MutationObserver(function () { arrancar(); }).observe(document.body, { childList: true, subtree: true });
  })();
</script>




  <script>
    (function () {
      const logoutBtns = document.querySelectorAll('.js-logout');
      if (!logoutBtns.length) return;
      logoutBtns.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          if (!confirm('¿Seguro que quieres cerrar sesión?')) return;
          const csrfMeta = document.querySelector('meta[name="csrf-token"]');
          const csrfToken = csrfMeta ? csrfMeta.content : '';
          fetch('/logout', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
          }).finally(() => { window.location.href = '/'; });
        });
      });
    })();
  </script>
</body>
</html>
