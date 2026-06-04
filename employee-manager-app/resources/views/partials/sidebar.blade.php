@auth
<!-- Sidebar Overlay -->
<div id="sidebarOverlay" class="sidebar-overlay"></div>

<!-- Sidebar Offcanvas -->
<div id="sidebarOffcanvas" class="sidebar-offcanvas">
    <!-- Sidebar Header -->
    <div class="sidebar-header d-flex align-items-center justify-content-between">
        <span class="text-primary font-weight-bold">
            <i class="fas fa-users-cog mr-2"></i>RH<span class="text-white">go24</span>
        </span>
        <button type="button" class="close text-white" id="sidebarClose" aria-label="Close" style="opacity: 0.8; outline: none; box-shadow: none;">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <!-- User Information Panel -->
    <div class="sidebar-user d-flex align-items-center">
        @php
            $nameParts = explode(' ', Auth::user()->name);
            $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
        @endphp
        <div class="avatar-circle mr-3 bg-primary font-weight-bold" style="width: 40px; height: 40px; font-size: 14px; border: 2px solid rgba(255,255,255,0.15);">
            {{ $initials }}
        </div>
        <div class="text-truncate">
            <h6 class="mb-0 text-white font-weight-bold text-truncate" style="font-size: 0.9rem;">{{ Auth::user()->name }}</h6>
            <small class="text-muted text-truncate d-block" style="font-size: 0.75rem;">{{ Auth::user()->email }}</small>
        </div>
    </div>

    <!-- Navigation Menu Options -->
    <ul class="sidebar-menu mt-2">
        <li class="{{ Route::is('employees.index') ? 'active' : '' }}">
            <a href="{{ route('employees.index') }}">
                <i class="fas fa-user-friends text-info"></i>{{ __('Employees') }}
            </a>
        </li>
        <li class="{{ Route::is('logs.index') ? 'active' : '' }}">
            <a href="{{ route('logs.index') }}">
                <i class="fas fa-clipboard-list text-primary"></i>{{ __('Activity Logs') }}
            </a>
        </li>
        <li class="{{ Route::is('employees.trash') ? 'active' : '' }}">
            <a href="{{ route('employees.trash') }}">
                <i class="fas fa-trash-alt text-danger"></i>{{ __('Recycle Bin') }}
            </a>
        </li>
        <li class="{{ Route::is('catalogs.index') ? 'active' : '' }}">
            <a href="{{ route('catalogs.index') }}">
                <i class="fas fa-folder-open text-warning"></i> {{ __('Catalogs') }}
            </a>
        </li>
        <li class="{{ Route::is('contracts.index') ? 'active' : '' }}">
            <a href="{{ route('contracts.index') }}">
                <i class="fas fa-file-signature text-success"></i> {{ __('Contracts') }}
            </a>
        </li>
        
        <li class="mt-4 border-top" style="border-color: rgba(255,255,255,0.05) !important;">
            <a href="{{ route('logout') }}" class="text-warning-muted py-3"
               onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>{{ __('Logout') }}
            </a>
            <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>

<!-- Custom Offcanvas Sidebar Styles -->
<style>
    .sidebar-offcanvas {
        position: fixed;
        top: 0;
        bottom: 0;
        left: -280px; /* Hidden off-screen by default */
        width: 280px;
        z-index: 1060;
        background-color: #2c3e50; /* Dark slate gray/blue */
        color: #ecf0f1;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 4px 0 15px rgba(0,0,0,0.15);
        display: flex;
        flex-direction: column;
    }

    .sidebar-offcanvas.active {
        left: 0; /* Slide into view */
    }

    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(2px);
        z-index: 1050;
        display: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .sidebar-overlay.active {
        display: block;
        opacity: 1;
    }

    .sidebar-header {
        padding: 1.25rem 1.5rem;
        background-color: #222f3e;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .sidebar-user {
        padding: 1.25rem 1.5rem;
        background-color: rgba(0,0,0,0.1);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .sidebar-menu {
        padding: 0;
        list-style: none;
        margin: 0;
        flex-grow: 1;
        overflow-y: auto;
    }

    .sidebar-menu li a {
        display: flex;
        align-items: center;
        padding: 0.9rem 1.5rem;
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 0.95rem;
        font-weight: 500;
        border-left: 4px solid transparent;
    }

    .sidebar-menu li a:hover {
        color: #ffffff;
        background-color: rgba(255,255,255,0.05);
        text-decoration: none;
    }

    .sidebar-menu li.active a {
        color: #ffffff;
        background-color: rgba(255,255,255,0.08);
        border-left-color: #007bff;
        font-weight: 600;
    }

    .sidebar-menu li a i {
        width: 24px;
        font-size: 1.1rem;
        margin-right: 12px;
        text-align: center;
        transition: transform 0.2s ease;
    }

    .sidebar-menu li a:hover i {
        transform: scale(1.1);
    }

    .text-warning-muted {
        color: #f39c12 !important;
    }
    
    .text-warning-muted:hover {
        color: #f1c40f !important;
        background-color: rgba(231, 76, 60, 0.05) !important;
    }
</style>

<!-- Custom Offcanvas Interaction Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var sidebarToggle = document.getElementById('sidebarToggle');
        var sidebarClose = document.getElementById('sidebarClose');
        var sidebarOverlay = document.getElementById('sidebarOverlay');
        var sidebarOffcanvas = document.getElementById('sidebarOffcanvas');

        if (sidebarToggle && sidebarOffcanvas && sidebarOverlay) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                sidebarOffcanvas.classList.add('active');
                sidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        }

        var closeSidebar = function(e) {
            e.preventDefault();
            if (sidebarOffcanvas) sidebarOffcanvas.classList.remove('active');
            if (sidebarOverlay) sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        };

        if (sidebarClose) {
            sidebarClose.addEventListener('click', closeSidebar);
        }
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }
    });
</script>
@endauth
