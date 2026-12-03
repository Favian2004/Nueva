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
    .espacios-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 14px; }
    .espacio { border: 1px solid #eee; border-radius: 14px; padding: 14px 16px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.04); }
    .espacio-cab { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; }
    .espacio-cab b { font-size: 1.05rem; }
    .espacio .thumbs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; min-height: 44px; }
    .thumb { position: relative; width: 74px; height: 50px; border-radius: 8px; overflow: hidden; border: 2px solid transparent; cursor: pointer; background: #f3f3f3; }
    .thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .thumb.vencido img { filter: grayscale(1); opacity: .45; }
    .thumb.vigente { border-color: #1c7c3f; } .thumb.por_vencer { border-color: #f0a000; } .thumb.vencido { border-color: #c0392b; } .thumb.sin_vencimiento { border-color: #bbb; }
    .thumb .chip { position: absolute; left: 0; right: 0; bottom: 0; font-size: 10px; font-weight: 700; text-align: center; color: #fff; background: rgba(0,0,0,.6); padding: 1px 0; }
    .vig { display: inline-block; padding: 2px 9px; border-radius: 20px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .vig.vigente { background: #e6f7ec; color: #1c7c3f; } .vig.por_vencer { background: #fff3d6; color: #9c6d00; }
    .vig.vencido { background: #fdeaea; color: #c0392b; } .vig.sin_vencimiento { background: #eee; color: #666; }
    .tabla-thumb { width: 64px; height: 44px; object-fit: cover; border-radius: 6px; cursor: pointer; }
    #tbl-anuncios td { vertical-align: middle; }
    #tbl-anuncios tr.es-vencido { opacity: .65; }
    .modal-imgs { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 12px; }
    .img-card { border: 1px solid #eee; border-radius: 10px; padding: 8px; text-align: center; }
    .img-card img { width: 100%; height: 100px; object-fit: cover; border-radius: 6px; cursor: pointer; }
    .img-card small { display: block; margin: 4px 0; overflow-wrap: anywhere; }
    .detalle-img { width: 100%; max-height: 300px; object-fit: contain; background: #f6f6f6; border-radius: 10px; margin-bottom: 12px; }
    .detalle-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 16px; }
    .detalle-grid .et { font-size: .72rem; text-transform: uppercase; letter-spacing: .03em; color: #888; }
    .detalle-grid .full { grid-column: 1 / -1; }
    .barras { display: flex; align-items: flex-end; gap: 3px; height: 130px; }
    .barras .b { flex: 1; background: #8a1232; border-radius: 3px 3px 0 0; min-height: 3px; opacity: .85; position: relative; }
    .barras .b.cero { background: #ddd; opacity: 1; }
    .barras .b:hover { opacity: 1; }
    .barras-eje { display: flex; justify-content: space-between; font-size: 11px; color: #888; margin-top: 4px; }
    .barras-meses { display: flex; align-items: flex-end; gap: 10px; height: 130px; }
    .barras-meses .col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; font-size: 11px; }
    .barras-meses .b { width: 100%; background: #8a1232; border-radius: 4px 4px 0 0; min-height: 3px; }
    .meses-pie { display: flex; gap: 10px; margin-top: 4px; font-size: 11px; color: #666; text-align: center; }
    .meses-pie div { flex: 1; } .meses-pie b { display: block; color: #1c7c3f; }
    .aviso-pagados { background: #fff6e0; border: 1px solid #f0a000; border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .delta { font-size: 11px; font-weight: 700; margin-left: 4px; } .delta.sube { color: #1c7c3f; } .delta.baja { color: #c0392b; }
    .caja-subida { border: 2px dashed #d9c3c9; border-radius: 12px; padding: 14px; background: #fffafb; }
    .caja-subida .upload input[type=file] { position: absolute; left: 0; top: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .form-vigencia { border-top: 1px solid #eee; margin-top: 14px; padding-top: 12px; }
    @media (max-width: 768px) { .detalle-grid { grid-template-columns: 1fr; } .thumb { width: 64px; height: 44px; } }
  </style>

  <link rel="stylesheet" href="{{ asset('assets/admin/css/theme-conectaya-admin.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/css/admin-pro.css') }}">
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
            <li>Anuncios</li>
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
            <h1 class="title">Anuncios (negocios destacados)</h1>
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

    <div id="aviso-pagados"></div>

    <div class="field mb-4">
      <div class="control">
        <div class="select">
          <select id="filtro-municipio-anuncio">
            @foreach ($municipios as $m)
              <option value="{{ $m->id }}">{{ $m->nombre }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>

    <div class="admin-resumen" id="resumen-anuncios"></div>

    <div class="columns">
      <div class="column is-7">
        <div class="card">
          <header class="card-header"><p class="card-header-title"><span class="icon"><i class="mdi mdi-chart-bar default"></i></span>Anuncios publicados por día <small class="has-text-grey ml-2">últimos 30 días</small></p></header>
          <div class="card-content"><div id="grafica-dias"></div></div>
        </div>
      </div>
      <div class="column is-5">
        <div class="card">
          <header class="card-header"><p class="card-header-title"><span class="icon"><i class="mdi mdi-calendar-month default"></i></span>Por mes <small class="has-text-grey ml-2">últimos 6 meses</small></p></header>
          <div class="card-content"><div id="grafica-meses"></div><div id="planes-vendidos" class="mt-3"></div></div>
        </div>
      </div>
    </div>

    <div class="card mb-5">
      <header class="card-header"><p class="card-header-title"><span class="icon"><i class="mdi mdi-view-carousel default"></i></span>Espacios del carrusel <small class="has-text-grey ml-2">(se muestran en las páginas públicas y en el dashboard)</small></p></header>
      <div class="card-content">
        <div id="col-derecha" class="espacios-grid"></div>
      </div>
    </div>

    <div class="card has-table">
      <header class="card-header">
        <p class="card-header-title"><span class="icon"><i class="mdi mdi-bullhorn default"></i></span>Anuncios publicados</p>
      </header>
      <div class="card-content">
        <div class="field is-grouped is-grouped-multiline mb-3">
          <div class="control has-icons-left is-expanded">
            <input class="input" type="text" id="buscar-anuncio" placeholder="Buscar por negocio, encargado o teléfono...">
            <span class="icon is-small is-left"><i class="mdi mdi-magnify"></i></span>
          </div>
          <div class="control"><div class="select"><select id="filtro-vigencia">
            <option value="">Todos</option><option value="por_vencer">Por vencer (7 días)</option><option value="vigente">Vigentes</option><option value="vencido">Vencidos</option><option value="sin_vencimiento">Sin vencimiento</option>
          </select></div></div>
          <div class="control"><div class="select"><select id="filtro-plan">
            <option value="">Todos los planes</option><option value="basico">Básico</option><option value="mensual">Mensual</option><option value="anual">Anual</option><option value="admin">Subidos por el admin</option>
          </select></div></div>
        </div>
        <p class="admin-conteo" id="conteo-anuncios"></p>
        <div class="table-container">
          <table class="table is-fullwidth is-striped is-hoverable">
            <thead><tr><th></th><th>Negocio</th><th>Lo publicó</th><th>Plan / pagó</th><th>Publicado</th><th>Vence</th><th>Estado</th><th class="is-actions-cell">Acciones</th></tr></thead>
            <tbody id="tbl-anuncios"></tbody>
          </table>
        </div>
      </div>
    </div>

    <div id="modal-anuncio" class="modal">
      <div class="modal-background" onclick="cerrarModalAnuncio()"></div>
      <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title">Espacio <span id="modal-anuncio-titulo"></span></p>
          <button class="delete" aria-label="close" onclick="cerrarModalAnuncio()"></button>
        </header>
        <section class="modal-card-body">
          <p class="help mb-3">Máximo 15 imágenes por espacio. Todas dejan de mostrarse solas al vencer su plazo.</p>
          <div id="modal-anuncio-imgs" class="modal-imgs"></div>
          <div class="caja-subida mt-4">
            <p class="label mb-2"><span class="icon"><i class="mdi mdi-upload"></i></span> Agregar un anuncio al carrusel</p>
            <div class="columns is-multiline is-mobile">
              <div class="column is-12-mobile is-6-tablet">
                <label class="label is-small">Nombre del negocio <span class="has-text-grey">(opcional)</span></label>
                <input class="input" id="nuevo-negocio" maxlength="150" placeholder="Ej. Tacos El Güero">
              </div>
              <div class="column is-12-mobile is-6-tablet">
                <label class="label is-small">¿Por cuánto tiempo se muestra? <span class="has-text-danger">*</span></label>
                <div class="select is-fullwidth"><select id="nueva-duracion">
                  <option value="">Elige la duración...</option>
                  <option value="7d">7 días</option><option value="15d">15 días</option><option value="1m">1 mes</option>
                  <option value="3m">3 meses</option><option value="6m">6 meses</option><option value="1a">1 año</option>
                  <option value="custom">Otro (escribir días)</option><option value="ninguna">Sin vencimiento</option>
                </select></div>
              </div>
              <div class="column is-6-mobile is-6-tablet" id="caja-dias" style="display:none;">
                <label class="label is-small">Días</label>
                <input class="input" id="nuevos-dias" type="number" min="1" max="1830" placeholder="Ej. 45">
              </div>
              <div class="column is-6-mobile is-6-tablet">
                <label class="label is-small">Cuánto cobraste <span class="has-text-grey">(opcional)</span></label>
                <input class="input" id="nuevo-monto" type="number" min="0" step="1" placeholder="$ 0">
              </div>
            </div>
            <div class="file is-fullwidth">
              <label class="upload control" style="width:100%;">
                <a class="button is-primary is-fullwidth" id="btn-agregar-imagen"><span class="icon"><i class="mdi mdi-image-plus"></i></span><span>Elegir imagen y publicar</span></a>
                <input type="file" id="input-nueva-imagen" accept="image/*">
              </label>
            </div>
            <p class="help mt-2">Al llegar la fecha de vencimiento, el anuncio deja de mostrarse solo en el sitio.</p>
          </div>
        </section>
        <footer class="modal-card-foot"><button class="button" onclick="cerrarModalAnuncio()">Cerrar</button></footer>
      </div>
    </div>

    <div id="modal-detalle" class="modal">
      <div class="modal-background" onclick="cerrarDetalle()"></div>
      <div class="modal-card">
        <header class="modal-card-head">
          <p class="modal-card-title">Detalle del anuncio</p>
          <button class="delete" aria-label="close" onclick="cerrarDetalle()"></button>
        </header>
        <section class="modal-card-body" id="modal-detalle-body"></section>
        <footer class="modal-card-foot">
          <button class="button is-danger is-light" id="btn-detalle-quitar"><span class="icon"><i class="mdi mdi-trash-can"></i></span><span>Quitar anuncio</span></button>
          <button class="button" onclick="cerrarDetalle()">Cerrar</button>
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
  // Todo se actualiza en pantalla sin recargar la página.
  let ANUNCIOS = @json($anuncios);
  const STATS = @json($estadisticas);

  const $ = id => document.getElementById(id);
  const esc = AdminUI.esc;
  const selMun = $('filtro-municipio-anuncio');
  const dinero = n => Number(n || 0).toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 });
  const fecha = iso => iso ? new Date(iso + 'T00:00:00').toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';
  const fechaCorta = iso => new Date(iso + 'T00:00:00').toLocaleDateString('es-MX', { day: 'numeric', month: 'short' });
  const mesCorto = ym => new Date(ym + '-01T00:00:00').toLocaleDateString('es-MX', { month: 'short', year: '2-digit' });
  const PLANES = { basico: 'Básico (15 días)', mensual: 'Mensual', anual: 'Anual', admin: 'Subidos por el admin' };

  function espaciosDelMunicipio() {
    const munId = parseInt(selMun.value, 10);
    return ANUNCIOS.filter(a => a.municipio_id === munId && a.posicion === 'derecha').sort((a, b) => a.orden - b.orden);
  }
  function todasLasImagenes() {
    const lista = [];
    espaciosDelMunicipio().forEach(a => a.imagenes.forEach(i => lista.push({ ...i, espacio: a.orden, anuncio_id: a.id })));
    return lista;
  }

  function badge(i, largo) {
    if (i.vigencia === 'sin_vencimiento') return '<span class="vig sin_vencimiento">Sin vencimiento</span>';
    const d = i.dias_restantes;
    if (i.vigencia === 'vencido') return `<span class="vig vencido">Venció hace ${Math.abs(d)} d${largo ? ' · ya no se muestra' : ''}</span>`;
    if (d === 0) return '<span class="vig por_vencer">Vence hoy</span>';
    if (i.vigencia === 'por_vencer') return `<span class="vig por_vencer">Vence en ${d} día${d === 1 ? '' : 's'}</span>`;
    return `<span class="vig vigente">${d} días restantes</span>`;
  }
  function chip(i) {
    if (i.vigencia === 'sin_vencimiento') return '∞';
    if (i.vigencia === 'vencido') return 'Vencido';
    return i.dias_restantes === 0 ? 'Hoy' : i.dias_restantes + ' d';
  }

  // ---------- Resumen ----------
  function delta(actual, anterior) {
    if (!anterior && !actual) return '';
    if (!anterior) return '<span class="delta sube">▲ nuevo</span>';
    const p = Math.round(((actual - anterior) / anterior) * 100);
    if (p === 0) return '<span class="delta">= igual que el mes pasado</span>';
    return `<span class="delta ${p > 0 ? 'sube' : 'baja'}">${p > 0 ? '▲' : '▼'} ${Math.abs(p)}% vs mes pasado</span>`;
  }
  function pintarResumen() {
    const imgs = todasLasImagenes();
    const n = v => imgs.filter(i => i.vigencia === v).length;
    $('resumen-anuncios').innerHTML = `
      <div class="dato es-filtro verde" onclick="filtrarVigencia('vigente')"><div><strong>${n('vigente') + n('por_vencer')}</strong><small>Anuncios vigentes</small></div></div>
      <div class="dato es-filtro amarillo" onclick="filtrarVigencia('por_vencer')"><div><strong>${n('por_vencer')}</strong><small>Vencen en 7 días</small></div></div>
      <div class="dato es-filtro rojo" onclick="filtrarVigencia('vencido')"><div><strong>${n('vencido')}</strong><small>Vencidos (ya se retiraron del sitio)</small></div></div>
      <div class="dato azul"><div><strong>${STATS.publicados_hoy}</strong><small>Publicados hoy</small></div></div>
      <div class="dato azul"><div><strong>${STATS.publicados_mes}</strong><small>Publicados este mes ${delta(STATS.publicados_mes, STATS.publicados_mes_pasado)}</small></div></div>
      <div class="dato verde"><div><strong>${dinero(STATS.ingresos_mes)}</strong><small>Ingresos del mes ${delta(STATS.ingresos_mes, STATS.ingresos_mes_pasado)}</small></div></div>
      <div class="dato gris"><div><strong>${dinero(STATS.ingresos_total)}</strong><small>Ingresos totales</small></div></div>`;
    $('aviso-pagados').innerHTML = STATS.pagados_sin_activar > 0
      ? `<div class="aviso-pagados"><span class="icon"><i class="mdi mdi-cash-check mdi-24px"></i></span><div><b>${STATS.pagados_sin_activar} anuncio(s) ya pagaron y esperan que los actives.</b><br><small>El negocio ya pagó; falta publicarlo.</small></div><a class="button is-warning" href="/admin/solicitudes-anuncio?estado=pagado">Ir a activarlos</a></div>`
      : '';
  }

  // ---------- Gráficas ----------
  function pintarGraficas() {
    const dias = STATS.por_dia, max = Math.max(1, ...dias.map(d => d.publicados));
    const total = dias.reduce((t, d) => t + d.publicados, 0);
    $('grafica-dias').innerHTML = `
      <p class="mb-2"><b>${total}</b> publicados en 30 días · promedio <b>${(total / 30).toFixed(1)}</b> por día</p>
      <div class="barras">${dias.map(d => `<div class="b ${d.publicados ? '' : 'cero'}" style="height:${Math.round((d.publicados / max) * 100)}%" title="${fechaCorta(d.fecha)}: ${d.publicados} publicado(s)"></div>`).join('')}</div>
      <div class="barras-eje"><span>${fechaCorta(dias[0].fecha)}</span><span>${fechaCorta(dias[14].fecha)}</span><span>${fechaCorta(dias[29].fecha)}</span></div>`;
    const meses = STATS.por_mes, maxM = Math.max(1, ...meses.map(m => m.publicados));
    $('grafica-meses').innerHTML = `
      <div class="barras-meses">${meses.map(m => `<div class="col"><span>${m.publicados}</span><div class="b" style="height:${Math.round((m.publicados / maxM) * 90)}%" title="${mesCorto(m.mes)}: ${m.publicados} publicados · ${dinero(m.ingresos)}"></div></div>`).join('')}</div>
      <div class="meses-pie">${meses.map(m => `<div>${mesCorto(m.mes)}<b>${dinero(m.ingresos)}</b></div>`).join('')}</div>`;
    const planes = STATS.por_plan || {};
    const claves = Object.keys(planes);
    $('planes-vendidos').innerHTML = claves.length
      ? '<small class="has-text-grey">Planes vendidos (total):</small><br>' + claves.map(k => `<span class="tag is-light mr-1">${esc(PLANES[k] || k)}: <b class="ml-1">${planes[k]}</b></span>`).join('')
      : '';
  }

  // ---------- Espacios ----------
  function pintarEspacios() {
    const lista = espaciosDelMunicipio();
    $('col-derecha').innerHTML = lista.map(a => {
      const thumbs = a.imagenes.map(i => `<div class="thumb ${i.vigencia}" onclick="verDetalle(${i.id})" title="${esc(i.negocio)}"><img src="${esc(i.imagen)}" alt=""><span class="chip">${chip(i)}</span></div>`).join('') || '<span class="has-text-grey">Sin imágenes</span>';
      const vig = a.imagenes.filter(i => i.vigencia !== 'vencido').length, ven = a.imagenes.length - vig;
      return `<div class="espacio">
        <div class="espacio-cab"><b>Espacio ${a.orden}</b><span class="tag ${a.estado === 'activo' ? 'is-success' : 'is-grey-dark'}">${a.estado}</span></div>
        <p class="help mb-2">${vig} en el carrusel${ven ? ` · <span class="has-text-danger">${ven} vencida(s)</span>` : ''}</p>
        <div class="thumbs">${thumbs}</div>
        <div class="buttons">
          <button class="button is-small is-info" onclick="abrirModalAnuncio(${a.id})"><span class="icon"><i class="mdi mdi-image-multiple"></i></span><span>Gestionar imágenes</span></button>
          <button class="button is-small ${a.estado === 'activo' ? 'is-warning' : 'is-success'}" onclick="toggleAnuncio(${a.id}, this)" title="${a.estado === 'activo' ? 'Ocultar este espacio del sitio' : 'Mostrar este espacio en el sitio'}"><span class="icon"><i class="mdi ${a.estado === 'activo' ? 'mdi-eye-off' : 'mdi-eye'}"></i></span></button>
        </div></div>`;
    }).join('') || '<p class="has-text-grey">Este municipio no tiene espacios configurados.</p>';
  }

  // ---------- Tabla ----------
  const ORDEN_VIG = { por_vencer: 0, vigente: 1, sin_vencimiento: 2, vencido: 3 };
  function pintarTabla() {
    const f = $('buscar-anuncio').value.trim().toLowerCase();
    const vig = $('filtro-vigencia').value, plan = $('filtro-plan').value;
    const todas = todasLasImagenes();
    const lista = todas.filter(i => {
      const s = i.solicitud || {};
      const texto = [i.negocio, s.encargado, s.telefono, s.whatsapp, s.email].join(' ').toLowerCase();
      const planImg = i.solicitud ? s.plan : 'admin';
      return (!f || texto.includes(f)) && (!vig || i.vigencia === vig) && (!plan || planImg === plan);
    }).sort((a, b) => (ORDEN_VIG[a.vigencia] - ORDEN_VIG[b.vigencia]) || ((a.dias_restantes ?? 9999) - (b.dias_restantes ?? 9999)));
    $('conteo-anuncios').textContent = (f || vig || plan) ? `Mostrando ${lista.length} de ${todas.length} anuncios` : `${todas.length} anuncios en total`;
    $('tbl-anuncios').innerHTML = lista.map(i => {
      const s = i.solicitud, p = i.pago;
      const quien = s ? `${esc(s.encargado || '—')}<br><small class="has-text-grey"><i class="mdi mdi-phone"></i> ${esc(s.telefono || '—')}</small>` : '<span class="has-text-grey">Lo subió el admin</span>';
      const plan = s ? `<span class="tag is-light">${esc(PLANES[s.plan] || s.plan)}</span>` : '<span class="tag is-light">Directo (admin)</span>';
      return `<tr class="${i.vigencia === 'vencido' ? 'es-vencido' : ''}">
        <td><img class="tabla-thumb" src="${esc(i.imagen)}" onclick="verDetalle(${i.id})" alt=""></td>
        <td data-label="Negocio"><strong>${esc(i.negocio)}</strong><br><small class="has-text-grey">Espacio ${i.espacio}${i.eslogan ? ' · ' + esc(i.eslogan) : ''}</small></td>
        <td data-label="Lo publicó">${quien}</td>
        <td data-label="Plan / pagó">${plan}<br><small>${p && p.monto != null ? dinero(p.monto) : '—'}</small></td>
        <td data-label="Publicado"><small>${fecha((p && p.inicio) || i.publicado_el)}</small></td>
        <td data-label="Vence"><small>${p && p.vence ? fecha(p.vence) : 'No vence'}</small></td>
        <td data-label="Estado">${badge(i, false)}</td>
        <td class="is-actions-cell"><div class="buttons is-right">
          <button class="button is-small is-primary" title="Ver detalle completo" onclick="verDetalle(${i.id})"><span class="icon"><i class="mdi mdi-eye"></i></span></button>
          <button class="button is-small is-danger" title="Quitar anuncio" onclick="quitarImagen(${i.id})"><span class="icon"><i class="mdi mdi-trash-can"></i></span></button>
        </div></td></tr>`;
    }).join('') || '<tr><td colspan="8" class="has-text-centered has-text-grey">No hay anuncios con ese filtro.</td></tr>';
  }
  function filtrarVigencia(v) {
    const sel = $('filtro-vigencia');
    sel.value = (sel.value === v) ? '' : v;
    pintarTabla();
    $('tbl-anuncios').scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function pintarTodo() { pintarResumen(); pintarEspacios(); pintarTabla(); if (modalAnuncioId) pintarImagenesModal(); }

  // ---------- Detalle ----------
  let detalleId = null;
  function buscarImagen(id) { return todasLasImagenes().find(i => i.id === id); }
  function verDetalle(id) {
    const i = buscarImagen(id); if (!i) return;
    detalleId = id;
    const s = i.solicitud, p = i.pago;
    const dato = (et, v, full) => `<div class="${full ? 'full' : ''}"><div class="et">${et}</div><div>${v}</div></div>`;
    const wa = s && s.whatsapp ? `<a href="https://wa.me/52${esc(s.whatsapp.replace(/\D/g, ''))}" target="_blank" rel="noopener">${esc(s.whatsapp)}</a>` : '—';
    $('modal-detalle-body').innerHTML = `
      <img class="detalle-img" src="${esc(i.imagen)}" alt="">
      <div class="detalle-grid">
        ${dato('Estado', badge(i, true), true)}
        ${dato('Negocio', `<b>${esc(i.negocio)}</b>`)}
        ${s ? '' : dato('Origen', 'Subido por el admin desde el panel')}
        ${s ? dato('Lo publicó (encargado)', esc(s.encargado || '—')) : ''}
        ${s ? dato('Teléfono', s.telefono ? `<a href="tel:${esc(s.telefono)}">${esc(s.telefono)}</a>` : '—') : ''}
        ${s ? dato('WhatsApp', wa) : ''}
        ${s ? dato('Correo', esc(s.email || '—')) : ''}
        ${s ? dato('Dirección', esc(s.direccion || '—'), true) : ''}
        ${i.eslogan ? dato('Eslogan', esc(i.eslogan), true) : ''}
        ${s ? dato('Plan', esc(PLANES[s.plan] || s.plan)) : ''}
        ${p && p.monto != null ? dato('Cuánto pagó', `<b>${dinero(p.monto)}</b>${p.directo && s ? ' <small class="has-text-grey">(directo, sin Mercado Pago)</small>' : ''}`) : ''}
        ${p && p.fecha_pago ? dato('Fecha de pago', fecha(p.fecha_pago)) : ''}
        ${dato('Publicado el', fecha((p && p.inicio) || i.publicado_el))}
        ${dato('Vence el', p && p.vence ? fecha(p.vence) : 'No vence')}
        ${dato('Espacio del carrusel', 'Espacio ' + i.espacio)}
      </div>
      ${s ? '' : `<div class="form-vigencia">
        <p class="label mb-2">Cambiar vigencia <small class="has-text-grey">(cuenta desde hoy)</small></p>
        <div class="field has-addons">
          <div class="control is-expanded"><div class="select is-fullwidth"><select id="det-duracion">
            <option value="">Elige la duración...</option><option value="7d">7 días</option><option value="15d">15 días</option><option value="1m">1 mes</option>
            <option value="3m">3 meses</option><option value="6m">6 meses</option><option value="1a">1 año</option><option value="custom">Otro (días)</option><option value="ninguna">Sin vencimiento</option>
          </select></div></div>
          <div class="control" id="det-caja-dias" style="display:none;"><input class="input" id="det-dias" type="number" min="1" max="1830" placeholder="Días" style="width:90px;"></div>
          <div class="control"><button class="button is-primary" id="btn-guardar-vigencia">Guardar</button></div>
        </div>
      </div>`}`;
    $('modal-detalle').classList.add('is-active');
    const dd = $('det-duracion');
    if (dd) {
      dd.addEventListener('change', () => { $('det-caja-dias').style.display = dd.value === 'custom' ? '' : 'none'; });
      $('btn-guardar-vigencia').addEventListener('click', () => guardarVigencia(id, $('btn-guardar-vigencia')));
    }
  }
  function cerrarDetalle() { $('modal-detalle').classList.remove('is-active'); detalleId = null; }
  $('btn-detalle-quitar').addEventListener('click', () => { const id = detalleId; if (quitarImagen(id)) cerrarDetalle(); });

  // ---------- Acciones ----------
  function toggleAnuncio(id, btn) {
    AdminUI.ocupado(btn, true);
    AdminUI.enviar(`/admin/anuncios/${id}/toggle`, { method: 'PATCH' })
      .then(() => {
        const a = ANUNCIOS.find(x => x.id === id);
        a.estado = a.estado === 'activo' ? 'inactivo' : 'activo';
        pintarTodo();
        AdminUI.ok(a.estado === 'activo' ? 'Espacio visible en el sitio' : 'Espacio oculto del sitio');
      })
      .catch(e => { AdminUI.ocupado(btn, false); AdminUI.fallo(e, 'No se pudo actualizar el espacio.'); });
  }

  function quitarImagen(id) {
    const i = buscarImagen(id);
    const nombre = i ? `"${i.negocio}"` : 'esta imagen';
    if (!confirm(`¿Quitar ${nombre} del carrusel? Dejará de mostrarse en el sitio.`)) return false;
    AdminUI.enviar(`/admin/anuncio-imagenes/${id}`, { method: 'DELETE' })
      .then(() => {
        ANUNCIOS.forEach(a => { a.imagenes = a.imagenes.filter(x => x.id !== id); });
        pintarTodo();
        AdminUI.ok('Anuncio quitado');
      })
      .catch(e => AdminUI.fallo(e, 'No se pudo quitar el anuncio.'));
    return true;
  }

  // ---------- Gestionar imágenes de un espacio ----------
  let modalAnuncioId = null;
  function abrirModalAnuncio(id) {
    modalAnuncioId = id;
    const a = ANUNCIOS.find(x => x.id === id);
    $('modal-anuncio-titulo').textContent = '#' + a.orden;
    pintarImagenesModal();
    $('modal-anuncio').classList.add('is-active');
  }
  function cerrarModalAnuncio() { $('modal-anuncio').classList.remove('is-active'); modalAnuncioId = null; }
  function pintarImagenesModal() {
    const a = ANUNCIOS.find(x => x.id === modalAnuncioId); if (!a) return;
    $('modal-anuncio-imgs').innerHTML = a.imagenes.map((i, idx) => `
      <div class="img-card">
        <img src="${esc(i.imagen)}" onclick="verDetalle(${i.id})" alt="">
        <small><b>${esc(i.negocio)}</b></small>
        ${badge(i, false)}
        <div class="mt-2"><button class="button is-small is-danger" onclick="quitarImagen(${i.id})"><span class="icon"><i class="mdi mdi-trash-can"></i></span><span>Quitar</span></button></div>
      </div>`).join('') || '<p class="has-text-grey">Este espacio no tiene imágenes.</p>';
    const btn = $('btn-agregar-imagen');
    const lleno = a.imagenes.length >= 15;
    btn.classList.toggle('is-static', lleno);
    btn.querySelector('span:last-child').textContent = lleno ? 'Máximo de 15 imágenes alcanzado' : 'Agregar imagen al carrusel (sin vencimiento)';
  }
  function reemplazarImagen(nueva) {
    ANUNCIOS.forEach(a => { a.imagenes = a.imagenes.map(x => x.id === nueva.id ? nueva : x); });
  }
  function guardarVigencia(id, btn) {
    const duracion = $('det-duracion').value;
    if (!duracion) { AdminUI.error('Elige la duración.'); return; }
    const dias = $('det-dias').value;
    if (duracion === 'custom' && !dias) { AdminUI.error('Escribe cuántos días.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar(`/admin/anuncio-imagenes/${id}/vigencia`, { method: 'PATCH', body: { duracion, dias: duracion === 'custom' ? dias : null } })
      .then(r => { reemplazarImagen(r.imagen); pintarTodo(); verDetalle(id); AdminUI.ok('Vigencia actualizada'); })
      .catch(e => { AdminUI.ocupado(btn, false); AdminUI.fallo(e, 'No se pudo cambiar la vigencia.'); });
  }

  $('nueva-duracion').addEventListener('change', e => { $('caja-dias').style.display = e.target.value === 'custom' ? '' : 'none'; });
  $('input-nueva-imagen').addEventListener('change', function (e) {
    const a = ANUNCIOS.find(x => x.id === modalAnuncioId);
    const file = e.target.files[0];
    if (!file || !a) return;
    const duracion = $('nueva-duracion').value;
    if (!duracion) { AdminUI.error('Primero elige por cuánto tiempo se va a mostrar.'); $('nueva-duracion').focus(); e.target.value = ''; return; }
    if (duracion === 'custom' && !$('nuevos-dias').value) { AdminUI.error('Escribe cuántos días.'); $('nuevos-dias').focus(); e.target.value = ''; return; }
    if (a.imagenes.length >= 15) { AdminUI.error('Este espacio ya tiene el máximo de 15 imágenes.'); e.target.value = ''; return; }
    const fd = new FormData();
    fd.append('imagen', file);
    fd.append('duracion', duracion);
    if (duracion === 'custom') fd.append('dias', $('nuevos-dias').value);
    if ($('nuevo-negocio').value.trim()) fd.append('nombre_negocio', $('nuevo-negocio').value.trim());
    if ($('nuevo-monto').value !== '') fd.append('monto', $('nuevo-monto').value);
    AdminUI.ocupado($('btn-agregar-imagen'), true);
    AdminUI.enviar(`/admin/anuncios/${a.id}/imagenes`, { method: 'POST', body: fd })
      .then(r => {
        a.imagenes.push(r.imagen);
        ['nuevo-negocio', 'nuevo-monto', 'nuevos-dias'].forEach(id => { $(id).value = ''; });
        $('nueva-duracion').value = ''; $('caja-dias').style.display = 'none';
        pintarTodo();
        AdminUI.ok('Anuncio agregado');
      })
      .catch(err => AdminUI.fallo(err, 'No se pudo subir la imagen.'))
      .finally(() => { e.target.value = ''; AdminUI.ocupado($('btn-agregar-imagen'), false); });
  });

  selMun.addEventListener('change', pintarTodo);
  $('buscar-anuncio').addEventListener('input', pintarTabla);
  $('filtro-vigencia').addEventListener('change', pintarTabla);
  $('filtro-plan').addEventListener('change', pintarTabla);

  pintarGraficas();
  pintarTodo();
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
