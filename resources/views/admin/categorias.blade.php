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
    .fila-item.es-cat { cursor: pointer; }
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
      #btn-agregar-cat span:last-child, #btn-agregar-sub span:last-child { display: none; }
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
            <li>Categorías</li>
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
            <h1 class="title">Categorías y subcategorías</h1>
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
      <div class="dato azul"><div><strong id="st-cats">0</strong><small>Categorías</small></div></div>
      <div class="dato verde"><div><strong id="st-subs">0</strong><small>Subcategorías</small></div></div>
      <div class="dato amarillo"><div><strong id="st-vacias">0</strong><small>Categorías sin subcategorías</small></div></div>
    </div>

    <div class="columns">
      <div class="column is-5" id="panel-cats">
        <div class="card has-table">
          <header class="card-header">
            <p class="card-header-title"><span class="icon"><i class="mdi mdi-shape default"></i></span>Categorías</p>
          </header>
          <div class="card-content">
            <div class="field has-addons mb-3">
              <div class="control is-expanded"><input class="input" id="nueva-categoria" maxlength="150" placeholder="Nueva categoría..." autocomplete="off"></div>
              <div class="control"><button class="button is-primary" id="btn-agregar-cat"><span class="icon"><i class="mdi mdi-plus"></i></span><span>Agregar</span></button></div>
            </div>
            <div class="control mb-3 has-icons-left">
              <input class="input is-small" id="buscar-categoria" placeholder="Buscar categoría..." autocomplete="off">
              <span class="icon is-small is-left"><i class="mdi mdi-magnify"></i></span>
            </div>
            <div id="lista-categorias" class="lista-scroll"></div>
          </div>
        </div>
      </div>
      <div class="column is-7" id="panel-subs">
        <div class="card has-table">
          <header class="card-header">
            <p class="card-header-title"><span class="icon"><i class="mdi mdi-shape-outline default"></i></span><span id="titulo-subcategorias">Selecciona una categoría</span></p>
            <a class="card-header-icon is-hidden-tablet" id="btn-volver-cats" title="Volver a categorías"><span class="icon"><i class="mdi mdi-arrow-up-circle-outline"></i></span></a>
          </header>
          <div class="card-content">
            <div class="field has-addons mb-3">
              <div class="control is-expanded"><input class="input" id="nueva-subcategoria" maxlength="150" placeholder="Nueva subcategoría / oficio..." autocomplete="off" disabled></div>
              <div class="control"><button class="button is-primary" id="btn-agregar-sub" disabled><span class="icon"><i class="mdi mdi-plus"></i></span><span>Agregar</span></button></div>
            </div>
            <div class="control mb-3 has-icons-left">
              <input class="input is-small" id="buscar-subcategoria" placeholder="Buscar dentro de esta categoría..." autocomplete="off">
              <span class="icon is-small is-left"><i class="mdi mdi-magnify"></i></span>
            </div>
            <div id="lista-subcategorias" class="lista-scroll"></div>
            <p id="vacio-subcategorias" class="has-text-centered has-text-grey mt-4" style="display:none;"></p>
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

<script type="application/json" id="datos-categorias">@json($categoriasJson)</script>
<script type="application/json" id="datos-subcategorias">@json($subcategoriasJson)</script>
<script type="text/javascript" src="{{ asset('assets/admin/js/main.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/admin-pro.js') }}"></script>
<script>
  // Todo se actualiza en pantalla al instante: nunca se recarga la página, se queda la categoría que tenías elegida.
  let categorias = JSON.parse(document.getElementById('datos-categorias').textContent);
  let subcategorias = JSON.parse(document.getElementById('datos-subcategorias').textContent);
  let catSel = null;
  let editando = null; // { tipo: 'cat' | 'sub', id }

  const $ = id => document.getElementById(id);
  const esMovil = () => window.innerWidth < 769;
  const ordenar = lista => [...lista].sort((a, b) => a.nombre.localeCompare(b.nombre, 'es'));
  const subsDe = catId => ordenar(subcategorias.filter(s => s.categoria_id === catId));
  const igual = (a, b) => a.trim().toLowerCase() === b.trim().toLowerCase();

  function pintarResumen() {
    $('st-cats').textContent = categorias.length;
    $('st-subs').textContent = subcategorias.length;
    $('st-vacias').textContent = categorias.filter(c => subsDe(c.id).length === 0).length;
  }

  function pintarCategorias() {
    const f = $('buscar-categoria').value.trim().toLowerCase();
    const lista = ordenar(categorias).filter(c => c.nombre.toLowerCase().includes(f));
    const cont = $('lista-categorias');
    if (!lista.length) { cont.innerHTML = '<p class="has-text-grey has-text-centered">No hay categorías que coincidan.</p>'; return; }
    cont.innerHTML = lista.map(c => {
      if (editando && editando.tipo === 'cat' && editando.id === c.id) {
        return `<div class="fila-item editando" data-id="${c.id}">
          <div class="campos"><input class="input js-edit" maxlength="150" value="${AdminUI.esc(c.nombre)}"></div>
          <div class="acciones">
            <button class="btn-icono guardar" data-accion="guardar-cat" title="Guardar"><i class="mdi mdi-check"></i></button>
            <button class="btn-icono" data-accion="cancelar" title="Cancelar"><i class="mdi mdi-close"></i></button>
          </div></div>`;
      }
      const n = subsDe(c.id).length;
      return `<div class="fila-item es-cat ${c.id === catSel ? 'activa' : ''}" data-id="${c.id}" data-accion="sel">
        <span class="nombre">${AdminUI.esc(c.nombre)}</span>
        <span class="acciones">
          <span class="tag ${n === 0 ? 'is-warning' : 'is-light'}" title="Subcategorías">${n}</span>
          <button class="btn-icono editar" data-accion="editar-cat" title="Editar nombre"><i class="mdi mdi-pencil"></i></button>
          <button class="btn-icono borrar" data-accion="borrar-cat" title="Eliminar"><i class="mdi mdi-trash-can-outline"></i></button>
        </span></div>`;
    }).join('');
  }

  function pintarSubcategorias() {
    const cat = categorias.find(c => c.id === catSel);
    $('titulo-subcategorias').textContent = cat ? `Subcategorías de "${cat.nombre}"` : 'Selecciona una categoría';
    $('nueva-subcategoria').disabled = !cat;
    $('btn-agregar-sub').disabled = !cat;
    const cont = $('lista-subcategorias'), vacio = $('vacio-subcategorias');
    if (!cat) { cont.innerHTML = ''; vacio.style.display = 'none'; return; }
    const f = $('buscar-subcategoria').value.trim().toLowerCase();
    const lista = subsDe(cat.id).filter(s => s.nombre.toLowerCase().includes(f));
    if (!lista.length) {
      cont.innerHTML = '';
      vacio.style.display = 'block';
      vacio.textContent = f ? 'No hay ninguna que coincida con tu búsqueda.' : 'Esta categoría todavía no tiene subcategorías. Agrega la primera arriba.';
      return;
    }
    vacio.style.display = 'none';
    cont.innerHTML = lista.map(s => {
      if (editando && editando.tipo === 'sub' && editando.id === s.id) {
        const opciones = ordenar(categorias).map(c => `<option value="${c.id}" ${c.id === s.categoria_id ? 'selected' : ''}>${AdminUI.esc(c.nombre)}</option>`).join('');
        return `<div class="fila-item editando" data-id="${s.id}">
          <div class="campos">
            <input class="input js-edit" maxlength="150" value="${AdminUI.esc(s.nombre)}">
            <div class="select"><select class="js-edit-cat" title="Mover a otra categoría">${opciones}</select></div>
          </div>
          <div class="acciones">
            <button class="btn-icono guardar" data-accion="guardar-sub" title="Guardar"><i class="mdi mdi-check"></i></button>
            <button class="btn-icono" data-accion="cancelar" title="Cancelar"><i class="mdi mdi-close"></i></button>
          </div></div>`;
      }
      return `<div class="fila-item" data-id="${s.id}">
        <span class="nombre">${AdminUI.esc(s.nombre)}</span>
        <span class="acciones">
          <button class="btn-icono editar" data-accion="editar-sub" title="Editar"><i class="mdi mdi-pencil"></i></button>
          <button class="btn-icono borrar" data-accion="borrar-sub" title="Eliminar"><i class="mdi mdi-trash-can-outline"></i></button>
        </span></div>`;
    }).join('');
  }

  function pintarTodo() {
    pintarResumen(); pintarCategorias(); pintarSubcategorias();
    const inp = document.querySelector('.js-edit');
    if (inp) { inp.focus(); inp.select(); }
  }

  function primeraCategoria() { const p = ordenar(categorias)[0]; return p ? p.id : null; }

  function seleccionar(id, desdeToque) {
    catSel = id;
    editando = null;
    $('buscar-subcategoria').value = '';
    pintarTodo();
    if (desdeToque && esMovil()) $('panel-subs').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // ---------- Agregar ----------
  function agregarCategoria() {
    const input = $('nueva-categoria'), btn = $('btn-agregar-cat');
    const nombre = input.value.trim();
    if (!nombre) { input.focus(); return; }
    if (categorias.some(c => igual(c.nombre, nombre))) { AdminUI.error('Ya existe una categoría con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/categorias', { method: 'POST', body: { nombre } })
      .then(r => {
        categorias.push(r.categoria);
        input.value = '';
        $('buscar-categoria').value = '';
        seleccionar(r.categoria.id, false);
        AdminUI.ok('Categoría agregada');
      })
      .catch(e => AdminUI.fallo(e, 'No se pudo agregar la categoría.'))
      .finally(() => AdminUI.ocupado(btn, false));
  }

  function agregarSubcategoria() {
    const input = $('nueva-subcategoria'), btn = $('btn-agregar-sub');
    const nombre = input.value.trim();
    if (!nombre || !catSel) { input.focus(); return; }
    if (subsDe(catSel).some(s => igual(s.nombre, nombre))) { AdminUI.error('Esa categoría ya tiene una subcategoría con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/subcategorias', { method: 'POST', body: { nombre, categoria_id: catSel } })
      .then(r => {
        subcategorias.push(r.subcategoria);
        input.value = '';
        $('buscar-subcategoria').value = '';
        pintarTodo();
        input.focus();
        AdminUI.ok('Subcategoría agregada');
      })
      .catch(e => AdminUI.fallo(e, 'No se pudo agregar la subcategoría.'))
      .finally(() => AdminUI.ocupado(btn, false));
  }

  // ---------- Editar ----------
  function guardarCategoria(fila, btn) {
    const id = parseInt(fila.dataset.id, 10);
    const nombre = fila.querySelector('.js-edit').value.trim();
    const c = categorias.find(x => x.id === id);
    if (!nombre) { AdminUI.error('El nombre no puede quedar vacío.'); return; }
    if (nombre === c.nombre) { editando = null; pintarTodo(); return; }
    if (categorias.some(x => x.id !== id && igual(x.nombre, nombre))) { AdminUI.error('Ya existe una categoría con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/categorias/' + id, { method: 'PUT', body: { nombre } })
      .then(r => { c.nombre = r.categoria.nombre; editando = null; pintarTodo(); AdminUI.ok('Categoría actualizada'); })
      .catch(e => { AdminUI.ocupado(btn, false); AdminUI.fallo(e, 'No se pudo guardar el cambio.'); });
  }

  function guardarSubcategoria(fila, btn) {
    const id = parseInt(fila.dataset.id, 10);
    const nombre = fila.querySelector('.js-edit').value.trim();
    const catId = parseInt(fila.querySelector('.js-edit-cat').value, 10);
    const s = subcategorias.find(x => x.id === id);
    if (!nombre) { AdminUI.error('El nombre no puede quedar vacío.'); return; }
    if (nombre === s.nombre && catId === s.categoria_id) { editando = null; pintarTodo(); return; }
    if (subcategorias.some(x => x.id !== id && x.categoria_id === catId && igual(x.nombre, nombre))) { AdminUI.error('Esa categoría ya tiene una subcategoría con ese nombre.'); return; }
    AdminUI.ocupado(btn, true);
    AdminUI.enviar('/admin/subcategorias/' + id, { method: 'PUT', body: { nombre, categoria_id: catId } })
      .then(r => {
        const movida = r.subcategoria.categoria_id !== s.categoria_id;
        s.nombre = r.subcategoria.nombre; s.categoria_id = r.subcategoria.categoria_id;
        editando = null; pintarTodo();
        if (movida) { const d = categorias.find(c => c.id === s.categoria_id); AdminUI.ok('Movida a "' + (d ? d.nombre : 'otra categoría') + '"'); }
        else AdminUI.ok('Subcategoría actualizada');
      })
      .catch(e => { AdminUI.ocupado(btn, false); AdminUI.fallo(e, 'No se pudo guardar el cambio.'); });
  }

  // ---------- Eliminar ----------
  function borrarCategoria(id) {
    const c = categorias.find(x => x.id === id);
    const n = subsDe(id).length;
    const aviso = n ? `¿Eliminar "${c.nombre}"? También se eliminarán sus ${n} subcategorías.` : `¿Eliminar "${c.nombre}"?`;
    if (!confirm(aviso)) return;
    AdminUI.enviar('/admin/categorias/' + id, { method: 'DELETE' })
      .then(() => {
        categorias = categorias.filter(x => x.id !== id);
        subcategorias = subcategorias.filter(s => s.categoria_id !== id);
        if (catSel === id) catSel = primeraCategoria();
        editando = null; pintarTodo();
        AdminUI.ok('Categoría eliminada');
      })
      .catch(e => AdminUI.fallo(e, 'No se pudo eliminar la categoría.'));
  }

  function borrarSubcategoria(id) {
    const s = subcategorias.find(x => x.id === id);
    if (!confirm(`¿Eliminar "${s.nombre}"?`)) return;
    AdminUI.enviar('/admin/subcategorias/' + id, { method: 'DELETE' })
      .then(() => { subcategorias = subcategorias.filter(x => x.id !== id); editando = null; pintarTodo(); AdminUI.ok('Subcategoría eliminada'); })
      .catch(e => AdminUI.fallo(e, 'No se pudo eliminar la subcategoría.'));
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
      case 'editar-cat': editando = { tipo: 'cat', id }; pintarTodo(); break;
      case 'editar-sub': editando = { tipo: 'sub', id }; pintarTodo(); break;
      case 'cancelar': editando = null; pintarTodo(); break;
      case 'guardar-cat': guardarCategoria(fila, btn); break;
      case 'guardar-sub': guardarSubcategoria(fila, btn); break;
      case 'borrar-cat': borrarCategoria(id); break;
      case 'borrar-sub': borrarSubcategoria(id); break;
    }
  }
  function manejarTeclas(e) {
    if (!e.target.closest('.fila-item.editando')) return;
    const fila = e.target.closest('.fila-item');
    if (e.key === 'Escape') { editando = null; pintarTodo(); }
    if (e.key === 'Enter') {
      e.preventDefault();
      const btn = fila.querySelector('[data-accion^="guardar"]');
      btn.dataset.accion === 'guardar-cat' ? guardarCategoria(fila, btn) : guardarSubcategoria(fila, btn);
    }
  }
  $('lista-categorias').addEventListener('click', manejarClick);
  $('lista-subcategorias').addEventListener('click', manejarClick);
  $('lista-categorias').addEventListener('keydown', manejarTeclas);
  $('lista-subcategorias').addEventListener('keydown', manejarTeclas);
  $('btn-agregar-cat').addEventListener('click', agregarCategoria);
  $('btn-agregar-sub').addEventListener('click', agregarSubcategoria);
  $('nueva-categoria').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); agregarCategoria(); } });
  $('nueva-subcategoria').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); agregarSubcategoria(); } });
  $('buscar-categoria').addEventListener('input', pintarCategorias);
  $('buscar-subcategoria').addEventListener('input', pintarSubcategorias);
  $('btn-volver-cats').addEventListener('click', () => $('panel-cats').scrollIntoView({ behavior: 'smooth', block: 'start' }));

  catSel = primeraCategoria();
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
