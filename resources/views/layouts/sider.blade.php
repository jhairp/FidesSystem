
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
          <img src="{{ asset('backend/assets/images/logo/logo.svg')}}" alt="logo" />
        </a>
      </div>
      <nav class="sidebar-nav">
        <ul>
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

          {{-- Parroquias --}}
          @php $isParroquias = Request::is('parroquias') || Request::is('parroquias/*') @endphp
          <li class="nav-item">
            <a href="{{ url('parroquias') }}"
              class="nav-link {{ $isParroquias ? 'fw-bold text-dark' : '' }}">
              <span class="icon">
                <i class="bi bi-house-door-fill {{ $isParroquias ? 'text-primary' : '' }}"></i>
              </span>
              <span class="text">Parroquias</span>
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
                $isSacramentos = Request::is('bautizos*') || Request::is('comunion*') || Request::is('confirmacion*') || Request::is('matrimonio*');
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
                  <a href="{{ url('/comunion') }}" class="d-flex align-items-center {{ Request::is('comunion*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-star-fill me-2 {{ Request::is('comunion*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Primera Comunión
                  </a>
                </li>
                <li class="py-0.9 ps-5">
                  <a href="{{ url('/confirmacion') }}" class="d-flex align-items-center {{ Request::is('confirmacion*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-check-circle-fill me-2 {{ Request::is('confirmacion*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Confirmación
                  </a>
                </li>
                <li class="py-0.9 ps-5">
                  <a href="{{ url('/matrimonio') }}" class="d-flex align-items-center {{ Request::is('matrimonio*') ? 'fw-bold text-dark' : 'text-sacramento-inactivo' }}">
                    <i class="bi bi-heart-fill me-2 {{ Request::is('matrimonio*') ? 'text-primary' : 'text-sacramento-inactivo' }}"></i> Matrimonio
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
                <a href="eventos.html" class="nav-link">
                    <span class="icon">
                    <i class="bi bi-calendar-event-fill"></i>
                    </span>
                    <span class="text">Eventos</span>
                </a>
            </li>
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

