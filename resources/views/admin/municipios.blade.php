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

    .lista-scroll { max-height: 620px; overflow-y: auto; }
    .fila-item { display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 10px; margin-bottom: 4px; border: 1px solid transparent; transition: .15s; }
    .fila-item.es-mun { cursor: pointer; }
    .fila-item:hover { background: #f7f7f7; }
    .fila-item.activa { background: #fbeef1; border-color: #8a1232; font-weight: 700; }
    .fila-item .nombre { flex: 1; min-width: 0; overflow-wrap: anywhere; }
    .fila-item .acciones { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
    .fila-item .tag { flex-shrink: 0; }
    .btn-icono { background: #fff; border: 1px solid #e5e5e5; color: #666; cursor: pointer; width: 34px; height: 34px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; line-height: 1; }
    .btn-icono:hover { background: #f0f0f0; }
    .btn-icono.editar:hover { color: #2b5fa8; border-color: #2b5fa8; }
    .btn-icono.borrar:hover { color: #c0392b; border-color: #c0392b; background: #fdeaea; }
    .btn-icono.guardar { background: #1c7c3f; color: #fff; border-color: #1c7c3f; }
    .fila-item.editando { background: #fff8e6; border-color: #f0a000; flex-wrap: wrap; }
    .fila-item.editando .campos { flex: 1 1 200px; display: flex; flex-direction: column; gap: 6px; min-width: 0; }
    .fila-item.editando .input, .fila-item.editando select { width: 100%; }
    @media (max-width: 768px) {
      .btn-icono { width: 40px; height: 40px; font-size: 19px; }
      .fila-item { padding: 10px 8px; }
      .lista-scroll { max-height: none; }
      #btn-agregar-mun span:last-child, #btn-agregar-loc span:last-child { display: none; }
    }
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
            <li>Municipios</li>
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
            <h1 class="title">Municipios y localidades</h1>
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

    <div class="admin-resumen">
      <div class="dato azul"><div><strong id="st-muns">0</strong><small>Municipios</small></div></div>
      <div class="dato verde"><div><strong id="st-locs">0</strong><small>Localidades</small></div></div>
      <div class="dato amarillo"><div><strong id="st-vacias">0</strong><small>Municipios sin localidades</small></div></div>
      <div class="dato gris"><div><strong id="st-usuarios">0</strong><small>Usuarios con localidad</small></div></div>
    </div>

    <div class="columns">
      <div class="column is-5" id="panel-muns">
        <div class="card has-table">
          <header class="card-header">
            <p class="card-header-title"><span class="icon"><i class="mdi mdi-map-marker default"></i></span>Municipios</p>
          </header>
          <div class="card-content">
            <div class="field has-addons mb-3">
              <div class="control is-expanded"><input class="input" id="nuevo-municipio" maxlength="150" placeholder="Nuevo municipio..." autocomplete="off"></div>
              <div class="control"><button class="button is-primary" id="btn-agregar-mun"><span class="icon"><i class="mdi mdi-plus"></i></span><span>Agregar</span></button></div>
            </div>
            <div class="control mb-3 has-icons-left">
              <input class="input is-small" id="buscar-municipio" placeholder="Buscar municipio..." autocomplete="off">
              <span class="icon is-small is-left"><i class="mdi mdi-magnify"></i></span>
            </div>
            <div id="lista-municipios" class="lista-scroll"></div>
          </div>
        </div>
      </div>
      <div class="column is-7" id="panel-locs">
        <div class="card has-table">
          <header class="card-header">
            <p class="card-header-title"><span class="icon"><i class="mdi mdi-map-marker-outline default"></i></span><span id="titulo-localidades">Selecciona un municipio</span></p>
            <a class="card-header-icon is-hidden-tablet" id="btn-volver-muns" title="Volver a municipios"><span class="icon"><i class="mdi mdi-arrow-up-circle-outline"></i></span></a>
          </header>
          <div class="card-content">
            <div class="field has-addons mb-3">
              <div class="control is-expanded"><input class="input" id="nueva-localidad" maxlength="150" placeholder="Nueva localidad..." autocomplete="off" disabled></div>
              <div class="control"><button class="button is-primary" id="btn-agregar-loc" disabled><span class="icon"><i class="mdi mdi-plus"></i></span><span>Agregar</span></button></div>
            </div>
            <div class="control mb-3 has-icons-left">
              <input class="input is-small" id="buscar-localidad" placeholder="Buscar dentro de este municipio..." autocomplete="off">
              <span class="icon is-small is-left"><i class="mdi mdi-magnify"></i></span>
            </div>
            <div id="lista-localidades" class="lista-scroll"></div>
            <p id="vacio-localidades" class="has-text-centered has-text-grey mt-4" style="display:none;"></p>
          </div>
        </div>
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

<script type="application/json" id="datos-municipios">@json($municipiosJson)</script>
<script type="application/json" id="datos-localidades">@json($localidadesJson)</script>
<script type="text/javascript" src="{{ asset('assets/admin/js/main.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/admin-pro.js') }}"></script>
<script>
  // Todo se actualiza en pantalla al instante: nunca se recarga la página, se queda la municipio que tenías elegida.
  let municipios = JSON.parse(document.getElementById('datos-municipios').textContent);
  let localidades = JSON.parse(document.getElementById('datos-localidades').textContent);
  let munSel = null;
  let editando = null; // { tipo: 'mun' | 'loc', id }

  const $ = id => document.getElementById(id);
  const esMovil = () => window.innerWidth < 769;
  const ordenar = lista => [...lista].sort((a, b) => a.nombre.localeCompare(b.nombre, 'es'));
  const locsDe = catId => ordenar(localidades.filter(s => s.municipio_id === catId));
  const igual = (a, b) => a.trim().toLowerCase() === b.trim().toLowerCase();

  function pintarResumen() {
    $('st-muns').textContent = municipios.length;
    $('st-locs').textContent = localidades.length;
    $('st-usuarios').textContent = localidades.reduce((t, l) => t + (l.usuarios_count || 0), 0);
    $('st-vacias').textContent = municipios.filter(c => locsDe(c.id).length === 0).length;
  }

  function pintarMunicipios() {
    const f = $('buscar-municipio').value.trim().toLowerCase();
    const lista = ordenar(municipios).filter(c => c.nombre.toLowerCase().includes(f));
    const cont = $('lista-municipios');
    if (!lista.length) { cont.innerHTML = '<p class="has-text-grey has-text-centered">No hay municipios que coincidan.</p>'; return; }
    cont.innerHTML = lista.map(c => {
      if (editando && editando.tipo === 'mun' && editando.id === c.id) {
        return `<div class="fila-item editando" data-id="${c.id}">
          <div class="campos"><input class="input js-edit" maxlength="150" value="${AdminUI.esc(c.nombre)}"></div>
          <div class="acciones">
            <button class="btn-icono guardar" data-accion="guardar-mun" title="Guardar"><i class="mdi mdi-check"></i></button>
            <button class="btn-icono" data-accion="cancelar" title="Cancelar"><i class="mdi mdi-close"></i></button>
          </div></div>`;
      }
      const n = locsDe(c.id).length;
      return `<div class="fila-item es-mun ${c.id === munSel ? 'activa' : ''}" data-id="${c.id}" data-accion="sel">
        <span class="nombre">${AdminUI.esc(c.nombre)}</span>
        <span class="acciones">
          <span class="tag ${n === 0 ? 'is-warning' : 'is-light'}" title="Localidades">${n}</span>
          <button class="btn-icono editar" data-accion="editar-mun" title="Editar nombre"><i class="mdi mdi-pencil"></i></button>
          <button class="btn-icono borrar" data-accion="borrar-mun" title="Eliminar"><i class="mdi mdi-trash-can-outline"></i></button>
        </span></div>`;
    }).join('');
  }

  function pintarLocalidades() {
    const cat = municipios.find(c => c.id === munSel);
    $('titulo-localidades').textContent = cat ? `Localidades de "${cat.nombre}"` : 'Selecciona un municipio';
    $('nueva-localidad').disabled = !cat;
    $('btn-agregar-loc').disabled = !cat;
    const cont = $('lista-localidades'), vacio = $('vacio-localidades');
    if (!cat) { cont.innerHTML = ''; vacio.style.display = 'none'; return; }
    const f = $('buscar-localidad').value.trim().toLowerCase();
    const lista = locsDe(cat.id).filter(s => s.nombre.toLowerCase().includes(f));
    if (!lista.length) {
      cont.innerHTML = '';
      vacio.style.display = 'block';
      vacio.textContent = f ? 'No hay ninguna que coincida con tu búsqueda.' : 'Este municipio todavía no tiene localidades. Agrega la primera arriba.';
      return;
    }
    vacio.style.display = 'none';
    cont.innerHTML = lista.map(s => {
      if (editando && editando.tipo === 'loc' && editando.id === s.id) {
        const opciones = ordenar(municipios).map(c => `<option value="${c.id}" ${c.id === s.municipio_id ? 'selected' : ''}>${AdminUI.esc(c.nombre)}</option>`).join('');
        return `<div class="fila-item editando" data-id="${s.id}">
          <div class="campos">
            <input class="input js-edit" maxlength="150" value="${AdminUI.esc(s.nombre)}">
            <div class="select"><select class="js-edit-cat" title="Mover a otro municipio">${opciones}</select></div>
          </div>
          <div class="acciones">
            <button class="btn-icono guardar" data-accion="guardar-loc" title="Guardar"><i class="mdi mdi-check"></i></button>
            <button class="btn-icono" data-accion="cancelar" title="Cancelar"><i class="mdi mdi-close"></i></button>
          </div></div>`;
      }
      return `<div class="fila-item" data-id="${s.id}">
        <span class="nombre">${AdminUI.esc(s.nombre)}${s.usuarios_count > 0 ? ` <span class="tag is-info is-light" title="Usuarios registrados aquí"><i class="mdi mdi-account"></i>&nbsp;${s.usuarios_count}</span>` : ''}</span>
        <span class="acciones">
          <button class="btn-icono editar" data-accion="editar-loc" title="Editar"><i class="mdi mdi-pencil"></i></button>
          <button class="btn-icono borrar" data-accion="borrar-loc" title="Eliminar"><i class="mdi mdi-trash-can-outline"></i></button>
        </span></div>`;
    }).join('');
  }

  function pintarTodo() {
    pintarResumen(); pintarMunicipios(); pintarLocalidades();
    const inp = document.querySelector('.js-edit');
    if (inp) { inp.focus(); inp.select(); }
  }

  function primerMunicipio() { const p = ordenar(municipios)[0]; return p ? p.id : null; }

  function seleccionar(id, desdeToque) {
    munSel = id;
    editando = null;
    $('buscar-localidad').value = '';
    pintarTodo();
    if (desdeToque && esMovil()) $('panel-locs').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // ---------- Agregar ----------
  function agregarMunicipio() {
    const input = $('nuevo-municipio'), btn = $('btn-agregar-mun');
    const nombre = input.value.trim();
    if (!nombre) { input.focus(); return; }
    if (municipios.some(c => igual(c.nombre, nombre))) { AdminUI.error('Ya existe un municipio con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/municipios', { method: 'POST', body: { nombre } })
      .then(r => {
        municipios.push(r.municipio);
        input.value = '';
        $('buscar-municipio').value = '';
        seleccionar(r.municipio.id, false);
        AdminUI.ok('Municipio agregado');
      })
      .catch(e => AdminUI.fallo(e, 'No se pudo agregar el municipio.'))
      .finally(() => AdminUI.ocupado(btn, false));
  }

  function agregarLocalidad() {
    const input = $('nueva-localidad'), btn = $('btn-agregar-loc');
    const nombre = input.value.trim();
    if (!nombre || !munSel) { input.focus(); return; }
    if (locsDe(munSel).some(s => igual(s.nombre, nombre))) { AdminUI.error('Ese municipio ya tiene una localidad con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/localidades', { method: 'POST', body: { nombre, municipio_id: munSel } })
      .then(r => {
        localidades.push(r.localidad);
        input.value = '';
        $('buscar-localidad').value = '';
        pintarTodo();
        input.focus();
        AdminUI.ok('Localidad agregada');
      })
      .catch(e => AdminUI.fallo(e, 'No se pudo agregar la localidad.'))
      .finally(() => AdminUI.ocupado(btn, false));
  }

  // ---------- Editar ----------
  function guardarMunicipio(fila, btn) {
    const id = parseInt(fila.dataset.id, 10);
    const nombre = fila.querySelector('.js-edit').value.trim();
    const c = municipios.find(x => x.id === id);
    if (!nombre) { AdminUI.error('El nombre no puede quedar vacío.'); return; }
    if (nombre === c.nombre) { editando = null; pintarTodo(); return; }
    if (municipios.some(x => x.id !== id && igual(x.nombre, nombre))) { AdminUI.error('Ya existe un municipio con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/municipios/' + id, { method: 'PUT', body: { nombre } })
      .then(r => { c.nombre = r.municipio.nombre; editando = null; pintarTodo(); AdminUI.ok('Municipio actualizado'); })
      .catch(e => { AdminUI.ocupado(btn, false); AdminUI.fallo(e, 'No se pudo guardar el cambio.'); });
  }

  function guardarLocalidad(fila, btn) {
    const id = parseInt(fila.dataset.id, 10);
    const nombre = fila.querySelector('.js-edit').value.trim();
    const catId = parseInt(fila.querySelector('.js-edit-cat').value, 10);
    const s = localidades.find(x => x.id === id);
    if (!nombre) { AdminUI.error('El nombre no puede quedar vacío.'); return; }
    if (nombre === s.nombre && catId === s.municipio_id) { editando = null; pintarTodo(); return; }
    if (localidades.some(x => x.id !== id && x.municipio_id === catId && igual(x.nombre, nombre))) { AdminUI.error('Ese municipio ya tiene una localidad con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/localidades/' + id, { method: 'PUT', body: { nombre, municipio_id: catId } })
      .then(r => {
        const movida = r.localidad.municipio_id !== s.municipio_id;
        s.nombre = r.localidad.nombre; s.municipio_id = r.localidad.municipio_id;
        editando = null; pintarTodo();
        if (movida) { const d = municipios.find(c => c.id === s.municipio_id); AdminUI.ok('Movida a "' + (d ? d.nombre : 'otro municipio') + '"'); }
        else AdminUI.ok('Localidad actualizada');
      })
      .catch(e => { AdminUI.ocupado(btn, false); AdminUI.fallo(e, 'No se pudo guardar el cambio.'); });
  }

  // ---------- Eliminar ----------
  function borrarMunicipio(id) {
    const c = municipios.find(x => x.id === id);
    const n = locsDe(id).length;
    const usuarios = locsDe(id).reduce((t, l) => t + (l.usuarios_count || 0), 0);
    if (usuarios > 0) { AdminUI.error(`No se puede eliminar "${c.nombre}": hay ${usuarios} usuario(s) registrados en sus localidades.`); return; }
    const aviso = n ? `¿Eliminar "${c.nombre}"? También se eliminarán sus ${n} localidades.` : `¿Eliminar "${c.nombre}"?`;
    if (!confirm(aviso)) return;
    AdminUI.enviar('/admin/municipios/' + id, { method: 'DELETE' })
      .then(() => {
        municipios = municipios.filter(x => x.id !== id);
        localidades = localidades.filter(s => s.municipio_id !== id);
        if (munSel === id) munSel = primerMunicipio();
        editando = null; pintarTodo();
        AdminUI.ok('Municipio eliminado');
      })
      .catch(e => AdminUI.fallo(e, 'No se pudo eliminar el municipio.'));
  }

  function borrarLocalidad(id) {
    const s = localidades.find(x => x.id === id);
    if (s.usuarios_count > 0) { AdminUI.error(`No se puede eliminar: ${s.usuarios_count} usuario(s) viven en "${s.nombre}". Muévelos o cámbialos primero.`); return; }
    if (!confirm(`¿Eliminar "${s.nombre}"?`)) return;
    AdminUI.enviar('/admin/localidades/' + id, { method: 'DELETE' })
      .then(() => { localidades = localidades.filter(x => x.id !== id); editando = null; pintarTodo(); AdminUI.ok('Localidad eliminada'); })
      .catch(e => AdminUI.fallo(e, 'No se pudo eliminar la localidad.'));
  }

  // ---------- Eventos (un solo lugar; no se pierde nada al volver a pintar) ----------
  function manejarClick(e) {
    const btn = e.target.closest('button[data-accion]');
    const fila = e.target.closest('.fila-item');
    if (!fila) return;
    const id = parseInt(fila.dataset.id, 10);
    const accion = btn ? btn.dataset.accion : fila.dataset.accion;
    if (e.target.closest('.js-edit, .js-edit-cat')) return;
    e.stopPropagation();
    switch (accion) {
      case 'sel': if (!fila.classList.contains('editando')) seleccionar(id, true); break;
      case 'editar-mun': editando = { tipo: 'mun', id }; pintarTodo(); break;
      case 'editar-loc': editando = { tipo: 'loc', id }; pintarTodo(); break;
      case 'cancelar': editando = null; pintarTodo(); break;
      case 'guardar-mun': guardarMunicipio(fila, btn); break;
      case 'guardar-loc': guardarLocalidad(fila, btn); break;
      case 'borrar-mun': borrarMunicipio(id); break;
      case 'borrar-loc': borrarLocalidad(id); break;
    }
  }
  function manejarTeclas(e) {
    if (!e.target.closest('.fila-item.editando')) return;
    const fila = e.target.closest('.fila-item');
    if (e.key === 'Escape') { editando = null; pintarTodo(); }
    if (e.key === 'Enter') {
      e.preventDefault();
      const btn = fila.querySelector('[data-accion^="guardar"]');
      btn.dataset.accion === 'guardar-mun' ? guardarMunicipio(fila, btn) : guardarLocalidad(fila, btn);
    }
  }
  $('lista-municipios').addEventListener('click', manejarClick);
  $('lista-localidades').addEventListener('click', manejarClick);
  $('lista-municipios').addEventListener('keydown', manejarTeclas);
  $('lista-localidades').addEventListener('keydown', manejarTeclas);
  $('btn-agregar-mun').addEventListener('click', agregarMunicipio);
  $('btn-agregar-loc').addEventListener('click', agregarLocalidad);
  $('nuevo-municipio').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); agregarMunicipio(); } });
  $('nueva-localidad').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); agregarLocalidad(); } });
  $('buscar-municipio').addEventListener('input', pintarMunicipios);
  $('buscar-localidad').addEventListener('input', pintarLocalidades);
  $('btn-volver-muns').addEventListener('click', () => $('panel-muns').scrollIntoView({ behavior: 'smooth', block: 'start' }));

  munSel = primerMunicipio();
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
