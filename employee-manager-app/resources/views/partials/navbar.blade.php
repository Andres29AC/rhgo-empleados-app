<nav class="navbar navbar-dark bg-dark shadow-sm py-2">
    <div class="container-fluid px-md-5 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            @auth
                <!-- Hamburger Sidebar Toggle Button -->
                <button class="btn btn-link text-white p-0 border-0 mr-3" type="button" id="sidebarToggle" style="font-size: 1.25rem; text-decoration: none; outline: none; box-shadow: none;">
                    <i class="fas fa-bars"></i>
                </button>
            @endauth

            <a class="navbar-brand font-weight-bold text-primary mb-0" href="{{ url('/') }}" style="letter-spacing: 0.5px;">
                <i class="fas fa-users-cog mr-2"></i>RH<span class="text-white">go24</span>
            </a>
        </div>

        <div class="d-flex align-items-center">
            <!-- Selector de Idioma -->
            <div class="dropdown mr-3">
                <a id="localeDropdown" class="dropdown-toggle font-weight-bold text-white text-decoration-none" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: 0.9rem;">
                    <i class="fas fa-globe mr-1"></i>
                    {{ strtoupper(app()->getLocale()) }}
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" aria-labelledby="localeDropdown" style="border-radius: 10px; margin-top: 10px;">
                    <a class="dropdown-item py-2 {{ app()->getLocale() == 'es' ? 'active' : '' }}" href="{{ route('locale', 'es') }}">
                        🇪🇸 Español
                    </a>
                    <a class="dropdown-item py-2 {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('locale', 'en') }}">
                        🇺🇸 English
                    </a>
                </div>
            </div>

            <!-- Authentication Links -->
            @guest
                <a class="text-white font-weight-bold mr-3 text-decoration-none" href="{{ route('login') }}" style="font-size: 0.9rem;">{{ __('Login') }}</a>
            @else
                <div class="dropdown">
                    <a id="navbarDropdown" class="dropdown-toggle text-white font-weight-bold text-decoration-none" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: 0.9rem;">
                        <i class="fas fa-user-circle mr-1 text-primary" style="font-size: 1.1rem;"></i> {{ Auth::user()->name }}
                    </a>

                    <div class="dropdown-menu dropdown-menu-right shadow border-0" aria-labelledby="navbarDropdown" style="border-radius: 10px; margin-top: 10px;">
                        <a class="dropdown-item text-danger py-2" href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt mr-2"></i> {{ __('Logout') }}
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</nav>
