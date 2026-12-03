/*
 * Panel de administrador: utilidades compartidas por TODAS las pantallas.
 *
 *  - AdminUI.refrescar()    Actualiza la lista en pantalla SIN recargar la página: no se pierde el lugar
 *                           donde ibas (scroll), ni lo que escribiste en el buscador/filtros.
 *  - AdminUI.datos(id)      Trae datos frescos (JSON) de la misma página, para pantallas que se pintan con JS.
 *  - AdminUI.toast / ok / error   Avisos pequeños arriba a la derecha (en vez de alert()).
 *  - AdminUI.esc(texto)     Escapa HTML (evita que un título con <etiquetas> rompa o inyecte código en los modales).
 *  - AdminUI.enviar(url, opciones)  fetch con CSRF + manejo de errores y de sesión vencida.
 */
(function () {
  'use strict';

  var esc = function (t) {
    return String(t == null ? '' : t).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  };

  // ---------- Avisos (toasts) ----------
  function contenedorToasts() {
    var c = document.getElementById('admin-toasts');
    if (!c) {
      c = document.createElement('div');
      c.id = 'admin-toasts';
      c.setAttribute('aria-live', 'polite');
      document.body.appendChild(c);
    }
    return c;
  }

  function toast(mensaje, tipo) {
    tipo = tipo || 'ok';
    var t = document.createElement('div');
    t.className = 'admin-toast admin-toast--' + tipo;
    var icono = tipo === 'error' ? 'mdi-alert-circle' : (tipo === 'info' ? 'mdi-information' : 'mdi-check-circle');
    t.innerHTML = '<i class="mdi ' + icono + '"></i><span></span>';
    t.querySelector('span').textContent = mensaje;
    contenedorToasts().appendChild(t);
    requestAnimationFrame(function () { t.classList.add('visible'); });
    var ms = tipo === 'error' ? 6000 : 3000;
    setTimeout(function () {
      t.classList.remove('visible');
      setTimeout(function () { t.remove(); }, 300);
    }, ms);
  }

  // ---------- Sesión vencida ----------
  function sesionVencida(res) {
    if (res.status === 401 || res.status === 419) return true;
    if (res.redirected) {
      try { return !new URL(res.url).pathname.startsWith('/admin'); } catch (e) { return false; }
    }
    return false;
  }

  function irAlLogin() {
    toast('Tu sesión venció. Entra de nuevo.', 'error');
    setTimeout(function () { window.location.href = '/acceso?sesion=expirada'; }, 1200);
  }

  // ---------- Pedir al servidor (guarda y devuelve JSON) ----------
  function csrf() {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.content : '';
  }

  function enviar(url, opciones) {
    opciones = opciones || {};
    var cabeceras = { 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    var cuerpo = opciones.body;
    if (cuerpo && !(cuerpo instanceof FormData) && typeof cuerpo === 'object') {
      cabeceras['Content-Type'] = 'application/json';
      cuerpo = JSON.stringify(cuerpo);
    }
    return fetch(url, {
      method: opciones.method || 'POST',
      headers: cabeceras,
      body: cuerpo,
      credentials: 'same-origin',
    }).then(function (res) {
      if (sesionVencida(res)) { irAlLogin(); throw new Error('sesion'); }
      return res.json().catch(function () { return {}; }).then(function (datos) {
        if (!res.ok) {
          var msg = datos && (datos.error || datos.message);
          if (datos && datos.errors) { msg = Object.keys(datos.errors).map(function (k) { return datos.errors[k][0]; }).join(' '); }
          var e = new Error(msg || 'Ocurrió un error. Intenta de nuevo.');
          e.mostrar = true;
          throw e;
        }
        return datos;
      });
    });
  }

  // Muestra el error de una petición (si fue por sesión vencida ya se avisó)
  function fallo(e, mensajePorDefecto) {
    if (e && e.message === 'sesion') return;
    toast((e && e.mostrar && e.message) ? e.message : (mensajePorDefecto || 'Ocurrió un error. Intenta de nuevo.'), 'error');
  }

  // ---------- Traer la página fresca (sin recargar) ----------
  var traer = null;
  function paginaFresca() {
    return fetch(window.location.href, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
      credentials: 'same-origin',
      cache: 'no-store',
    }).then(function (res) {
      if (sesionVencida(res)) { irAlLogin(); throw new Error('sesion'); }
      if (!res.ok) throw new Error('http');
      return res.text();
    }).then(function (html) {
      return new DOMParser().parseFromString(html, 'text/html');
    });
  }

  // Lee un bloque <script type="application/json" id="..."> de la página fresca
  function datos(ids) {
    return paginaFresca().then(function (doc) {
      var salida = {};
      [].concat(ids).forEach(function (id) {
        var el = doc.getElementById(id);
        salida[id] = el ? JSON.parse(el.textContent) : null;
      });
      return salida;
    });
  }

  // Vuelve a aplicar buscadores y filtros que la persona ya tenía escritos
  function reaplicarFiltros() {
    document.querySelectorAll('input[id^="buscar-"]').forEach(function (i) { i.dispatchEvent(new Event('input', { bubbles: true })); });
    document.querySelectorAll('select[id^="filtro-"]').forEach(function (s) { s.dispatchEvent(new Event('change', { bubbles: true })); });
  }

  // Actualiza en su lugar: tablas (tbody con id) y bloques marcados con data-refrescable="nombre"
  function refrescar(mensaje) {
    var y = window.scrollY;
    return paginaFresca().then(function (doc) {
      doc.querySelectorAll('[data-refrescable]').forEach(function (nuevo) {
        var nombre = nuevo.getAttribute('data-refrescable');
        var actual = document.querySelector('[data-refrescable="' + nombre + '"]');
        if (actual) actual.replaceWith(nuevo);
      });
      doc.querySelectorAll('tbody[id]').forEach(function (nuevo) {
        var actual = document.getElementById(nuevo.id);
        if (actual) actual.replaceWith(nuevo);
      });
      reaplicarFiltros();
      window.scrollTo(0, y);
      document.dispatchEvent(new CustomEvent('admin:refrescado'));
      if (mensaje) toast(mensaje, 'ok');
    }).catch(function (e) {
      if (e && e.message === 'sesion') return;
      window.location.reload(); // último recurso, si no se pudo actualizar en su lugar
    });
  }

  // Marca un botón como "trabajando" mientras dura una petición
  function ocupado(btn, activo) {
    if (!btn) return;
    btn.disabled = !!activo;
    btn.classList.toggle('is-loading', !!activo);
  }

  window.AdminUI = {
    esc: esc,
    toast: toast,
    ok: function (m) { toast(m, 'ok'); },
    error: function (m) { toast(m, 'error'); },
    info: function (m) { toast(m, 'info'); },
    enviar: enviar,
    fallo: fallo,
    datos: datos,
    refrescar: refrescar,
    ocupado: ocupado,
  };
})();
