@php
    $menuAdmin = [
        ['/admin', 'admin', 'mdi-desktop-mac', 'Dashboard', true],
        ['/admin/usuarios', 'admin/usuarios*', 'mdi-account-multiple', 'Usuarios', false],
        ['/admin/vacantes', 'admin/vacantes*', 'mdi-briefcase-search', 'Vacantes', false],
        ['/admin/postulaciones', 'admin/postulaciones*', 'mdi-account-arrow-right', 'Postulaciones', false],
        ['/admin/servicios', 'admin/servicios*', 'mdi-hammer-wrench', 'Servicios', false],
        ['/admin/contrataciones', 'admin/contrataciones*', 'mdi-handshake', 'Contrataciones', false],
        ['/admin/reportes', 'admin/reportes*', 'mdi-alert-octagon', 'Reportes', false],
        ['/admin/testimonios', 'admin/testimonios*', 'mdi-comment-quote', 'Testimonios', false],
        ['/admin/categorias', 'admin/categorias*', 'mdi-shape', 'Categorías', false],
        ['/admin/municipios', 'admin/municipios*', 'mdi-map-marker', 'Municipios', false],
        ['/admin/anuncios', 'admin/anuncios*', 'mdi-bullhorn', 'Anuncios', false],
        ['/admin/solicitudes-anuncio', 'admin/solicitudes-anuncio*', 'mdi-cash-multiple', 'Pagos de anuncios', false],
    ];
@endphp
  <aside class="aside is-placed-left is-expanded">
    <div class="aside-tools">
      <div class="aside-tools-label">
        <span><b>Empleabilidad</b> Zacapoaxtla</span>
      </div>
    </div>
    <div class="menu is-menu-main">
      <p class="menu-label">Panel</p>
      <ul class="menu-list">
        @foreach ($menuAdmin as [$url, $patron, $icono, $texto])
          <li>
            <a href="{{ $url }}" class="has-icon {{ request()->is($patron) ? 'is-active router-link-active' : '' }}">
              <span class="icon"><i class="mdi {{ $icono }}"></i></span>
              <span class="menu-item-label">{{ $texto }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </aside>
