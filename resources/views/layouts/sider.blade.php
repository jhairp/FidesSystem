<style>
  .rotate-180 {
    transform: rotate(180deg);
    transition: transform 0.3s ease;
  }
.text-secondary {
        color: #9ca3af !important; /* gris apagado */
    }
    /* Elimina cualquier flecha insertada automáticamente */
.nav-item-has-children > a::after {
    display: none !important;
}
.text-sacramento-inactivo {
    color: #9aa4ca !important;
  }
</style>

<aside class="sidebar-nav-wrapper">
      <div class="navbar-logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('backend/assets/images/logo/logo_fidessystem.png') }}" alt="logo" style="height: 50px;" />
        </a>
    </div>
      <nav class="sidebar-nav">
        <ul>
          @php
              $user = auth()->user();
              $isEventos = Request::is('eventos') || Request::is('eventos/*');
              $isFielDocs = Request::is('fiel/documentos') || Request::is('fiel/documentos/*');
          @endphp

          {{-- Elementos restringidos --}}
          @if($user->id_rol_1 != 9)

          {{-- Dashboard --}}
          @php $isDashboard = Request::is('/') @endphp
          <li class="nav-item">
            <a href="{{ url('/') }}"
              class="nav-link {{ $isDashboard ? 'fw-bold text-dark' : '' }}">
              <span class="icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                  xmlns="http://www.w3.org/2000/svg" class="{{ $isDashboard ? 'text-primary' : '' }}">
                  <path d="M8.74999 18.3333C12.2376 18.3333 15.1364 15.8128 15.7244 12.4941C15.8448 11.8143 15.2737 11.25 14.5833 11.25H9.99999C9.30966 11.25 8.74999 10.6903 8.74999 10V5.41666C8.74999 4.7263 8.18563 4.15512 7.50586 4.27556C4.18711 4.86357 1.66666 7.76243 1.66666 11.25C1.66666 15.162 4.83797 18.3333 8.74999 18.3333Z"/>
                  <path d="M17.0833 10C17.7737 10 18.3432 9.43708 18.2408 8.75433C17.7005 5.14918 14.8508 2.29947 11.2457 1.75912C10.5629 1.6568 10 2.2263 10 2.91665V9.16666C10 9.62691 10.3731 10 10.8333 10H17.0833Z"/>
                </svg>
              </span>
              <span class="text">Dashboard</span>
            </a>
          </li>

          {{-- Capillas (solo para roles menores a 5) --}}
          @if($user->id_rol_1 < 5)
            @php $isCapillas = Request::is('capillas') || Request::is('capillas/*') @endphp
            <li class="nav-item">
              <a href="{{ url('capillas') }}"
                class="nav-link {{ $isCapillas ? 'fw-bold text-dark' : '' }}">
                <span class="icon">
                  <i class="bi bi-tag-fill {{ $isCapillas ? 'text-primary' : '' }}"></i>
                </span>
                <span class="text">Parroquias</span>
              </a>
            </li>
          @endif

          {{-- Parroquias --}}
          @php $isParroquias = Request::is('parroquias') || Request::is('parroquias/*') @endphp
          <li class="nav-item">
            <a href="{{ url('parroquias') }}"
              class="nav-link {{ $isParroquias ? 'fw-bold text-dark' : '' }}">
              <span class="icon">
                <i class="bi bi-house-door-fill {{ $isParroquias ? 'text-primary' : '' }}"></i>
              </span>
              <span class="text">Capillas</span>
            </a>
          </li>

            <li class="nav-item">
                @php
                    $activo = Request::is('usuarios*');
                @endphp
                <a href="{{ route('usuarios.index') }}"
                  class="nav-link {{ $activo ? 'fw-bold text-dark' : '' }}">
                    <span class="icon">
                        <i class="bi bi-people-fill {{ $activo ? 'text-primary' : '' }}"></i>
                    </span>
                    <span class="text">Usuarios</span>
                </a>
            </li>

            @php $isPersonas = Request::is('personas') || Request::is('personas/*') @endphp
            <li class="nav-item">
                <a href="{{ route('personas.index') }}" class="nav-link {{ $isPersonas ? 'fw-bold text-dark' : '' }}">
                    <span class="icon">
                        <i class="bi bi-person-fill {{ $isPersonas ? 'text-primary' : '' }}"></i>
                    </span>
                    <span class="text">Personas</span>
                </a>
            </li>

           @php
                $isSacramentos = Request::is('bautizos*') || Request::is('comunion*') || Request::is('confirmacion*') || Request::is('matrimonio*') || Request::is('bautizo_pendiente*');
            @endphp

            <li class="nav-item nav-item-has-children">
              <a href="javascript:void(0);" class="nav-link d-flex align-items-center toggle-sacramentos {{ $isSacramentos ? '' : 'collapsed' }}">
                <span class="icon me-2">
                  <i class="bi bi-journal-medical {{ $isSacramentos ? 'text-primary' : 'text-sacramento-inactivo' }}"></i>
                </span>
                <span class="text flex-grow-1 {{ $isSacramentos ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">Sacramentos</span>
                <i class="bi bi-chevron-down rotate-icon {{ $isSacramentos ? 'rotate-180 text-dark' : 'text-sacramento-inactivo' }}"></i>
              </a>

              <ul id="ddmenu_sacramentos" class="dropdown-nav p-0 m-0 {{ $isSacramentos ? '' : 'd-none' }}">
                <li class="py-0.9 ps-5">
                  <a href="{{ url('/bautizos') }}" class="d-flex align-items-center {{ Request::is('bautizos*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-droplet-fill me-2 {{ Request::is('bautizos*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Bautizo
                  </a>
                </li>
                <li class="py-0.9 ps-5">
                  <a href="{{ url('/comuniones') }}" class="d-flex align-items-center {{ Request::is('comuniones*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-star-fill me-2 {{ Request::is('comuniones*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Primera Comunión
                  </a>
                </li>
                <li class="py-0.9 ps-5">
                  <a href="{{ url('/confirmaciones') }}" class="d-flex align-items-center {{ Request::is('confirmaciones*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-check-circle-fill me-2 {{ Request::is('confirmaciones*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Confirmación
                  </a>
                </li>
                <li class="py-0.9 ps-5">
                  <a href="{{ url('/matrimonios') }}" class="d-flex align-items-center {{ Request::is('matrimonio*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-heart-fill me-2 {{ Request::is('matrimonio*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Matrimonio
                  </a>
                </li>
                <li class="py-0.9 ps-5">
                  <a href="{{ url('/bautizo_pendiente') }}" class="d-flex align-items-center {{ Request::is('bautizo_pendiente*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-droplet-fill me-2 {{ Request::is('bautizo_pendiente*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Bautizos Pendientes
                  </a>
                </li>
              </ul>
            </li>

            {{-- Comprobantes --}}
            @php $isComprobantes = Request::is('comprobantes') || Request::is('comprobantes/*') @endphp
            <li class="nav-item" hidden>
              <a href="{{ url('comprobantes') }}"
                class="nav-link {{ $isComprobantes ? 'fw-bold text-dark' : '' }}">
                <span class="icon">
                  <i class="bi bi-cash-coin {{ $isComprobantes ? 'text-primary' : '' }}"></i>
                </span>
                <span class="text">Comprobantes</span>
              </a>
            </li>
          @endif

            @php $isEventos = Request::is('eventos') || Request::is('eventos/*') || Request::is('eventos-*') @endphp
            <li class="nav-item">
                <a href="{{ route('eventos.index') }}" class="nav-link {{ $isEventos ? 'fw-bold text-dark' : '' }}">
                    <span class="icon">
                    <i class="bi bi-calendar-event-fill {{ $isEventos ? 'text-primary' : '' }}"></i>
                    </span>
                    <span class="text">Eventos</span>
                </a>
            </li>
            @if($user->id_rol_1 == 9)
                @php $isFielDocs = Request::is('fiel/documentos') || Request::is('fiel/documentos/*') @endphp
                <li class="nav-item">
                    <a href="{{ route('fiel.documentos.index') }}" class="nav-link {{ $isFielDocs ? 'fw-bold text-dark' : '' }}">
                        <span class="icon">
                            <i class="bi bi-folder-fill {{ $isFielDocs ? 'text-primary' : '' }}"></i>
                        </span>
                        <span class="text">Documentos</span>
                    </a>
                </li>
            @endif
        </ul>
      </nav>
    </aside>
    <div class="overlay"></div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.querySelector('.toggle-sacramentos');
        const submenu = document.getElementById('ddmenu_sacramentos');
        const icon = toggle.querySelector('.rotate-icon');

        toggle.addEventListener('click', function () {
            submenu.classList.toggle('d-none');
            icon.classList.toggle('rotate-180');
        });
    });
    </script>