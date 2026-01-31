@if(!request()->is('courses/*'))
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*')">
                        {{ __('Courses') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*')">
                {{ __('Courses') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
@endif

<!-- Sidebar Mobile Menu -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarMenu">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold text-primary">
            <i class="bi bi-rocket-takeoff me-2"></i>
            StartupsPlatform
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <!-- Mobile Navigation -->
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <i class="bi bi-house-door me-2"></i> Home
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link fw-medium {{ request()->routeIs('startups.*') ? 'active' : '' }}" href="{{ route('startups.public.index') }}">
                    <i class="bi bi-building me-2"></i> Startups
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link fw-medium {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.public.index') }}">
                    <i class="bi bi-newspaper me-2"></i> Articles
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link fw-medium {{ request()->is('forum*') ? 'active' : '' }}" href="{{ route('forum.index') }}">
                    <i class="bi bi-chat-square-text me-2"></i> Forum
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link fw-medium {{ request()->is('chats*') ? 'active' : '' }}" href="{{ route('chats.index') }}">
                    <i class="bi bi-chat-dots me-2"></i> Live Chats
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link fw-medium {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                    <i class="bi bi-info-circle me-2"></i> About
                </a>
            </li>
            
            <li class="nav-item mt-3">
                <h6 class="text-uppercase small text-muted mb-2">Tools</h6>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action border-0 px-0 py-2">
                        <i class="bi bi-graph-up me-2"></i> Analytics
                    </a>
                    <a href="#" class="list-group-item list-group-item-action border-0 px-0 py-2">
                        <i class="bi bi-file-earmark-text me-2"></i> Templates
                    </a>
                    <a href="#" class="list-group-item list-group-item-action border-0 px-0 py-2">
                        <i class="bi bi-calendar-check me-2"></i> Planning
                    </a>
                </div>
            </li>
            
            @auth
            <li class="nav-item mt-4">
                <h6 class="text-uppercase small text-muted mb-2">Account</h6>
                <div class="list-group list-group-flush">
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action border-0 px-0 py-2">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action border-0 px-0 py-2">
                        <i class="bi bi-person-circle me-2"></i> Profile
                    </a>
                    @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.panel') }}" class="list-group-item list-group-item-action border-0 px-0 py-2">
                        <i class="bi bi-shield-check me-2"></i> Admin Panel
                    </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="list-group-item list-group-item-action border-0 px-0 py-2 text-start w-100">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
            @else
            <li class="nav-item mt-4">
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                </div>
            </li>
            @endauth
        </ul>
    </div>
</div>

<!-- Add mobile menu toggle button next to logo -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add mobile sidebar toggle button
    const navbarToggler = document.querySelector('.navbar-toggler');
    navbarToggler.addEventListener('click', function() {
        const sidebar = new bootstrap.Offcanvas(document.getElementById('sidebarMenu'));
        sidebar.show();
    });
});
</script>

<style>
.navbar {
    padding: 0.75rem 0;
    backdrop-filter: blur(10px);
    background-color: rgba(255, 255, 255, 0.95) !important;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.nav-link {
    color: #4b5563 !important;
    font-weight: 500;
    padding: 0.5rem 1rem !important;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}

.nav-link:hover,
.nav-link.active {
    color: #667eea !important;
    background-color: rgba(102, 126, 234, 0.1);
}

.navbar-brand {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.navbar-toggler {
    padding: 0.25rem;
    border: none !important;
    box-shadow: none !important;
}

.navbar-toggler:focus {
    box-shadow: none !important;
}

.offcanvas {
    width: 300px !important;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border-radius: 10px;
    padding: 0.5rem;
}

.dropdown-item {
    border-radius: 0.375rem;
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: rgba(102, 126, 234, 0.1);
    color: #667eea;
}

@media (max-width: 992px) {
    .navbar-nav {
        padding-top: 1rem;
    }
}
</style>
