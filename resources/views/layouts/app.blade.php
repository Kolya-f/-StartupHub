<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'StartupHub') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        secondary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-slide-up {
            animation: slideUp 0.5s ease-out;
        }
        
        .card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(102, 126, 234, 0.3);
        }
        
        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .nav-link {
            color: #4b5563;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: #667eea;
        }
        
        .nav-link.active {
            color: #667eea;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Burger Menu Styles */
        .burger-menu-item {
            transition: all 0.2s ease;
        }
        
        .burger-menu-item:hover {
            transform: translateX(5px);
            background-color: rgba(102, 126, 234, 0.1);
        }
        
        .burger-menu-sidebar {
            box-shadow: 0 0 50px rgba(0,0,0,0.3);
        }
        
        /* Simple burger menu animations */
        .burger-overlay {
            transition: opacity 0.3s ease;
        }
        
        .burger-sidebar {
            transition: transform 0.3s ease;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen" x-data="{ mobileMenuOpen: false, burgerMenuOpen: false }">
        <!-- Navigation -->
        <nav class="bg-white border-b border-gray-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-primary-600 to-secondary-600 flex items-center justify-center">
                                <i class="fas fa-rocket text-white"></i>
                            </div>
                            <span class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">
                                StartupHub
                            </span>
                        </a>
                    </div>

                    <!-- Desktop Navigation Links -->
                    <div class="hidden md:flex items-center space-x-8">
                        <!-- Regular navigation links -->
                        <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('startup-directory.index') }}" class="nav-link {{ request()->routeIs('startup-directory.*') ? 'active' : '' }}">
                            Directory
                        </a>
                        <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                            Courses
                        </a>
                        <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                            Articles
                        </a>
                        <!-- Burger Menu Button -->
                        <button @click="burgerMenuOpen = true" class="text-gray-700 hover:text-primary-600 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>

                    <!-- Right Side Of Navbar -->
                    <div class="hidden md:flex items-center space-x-4">
                        @guest
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary-600 font-medium">
                                Login
                            </a>
                            <a href="{{ route('get-started') }}" class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-6 py-3 rounded-xl font-bold hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                Get Started
                            </a>
                        @else
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('dashboard') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl font-medium hover:bg-gray-200 transition-colors duration-300">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                </a>
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-primary-600 to-secondary-600 flex items-center justify-center text-white font-bold">
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        </div>
                                    </button>
                                    
                                    <!-- Dropdown menu -->
                                    <div x-show="open" @click.away="open = false" 
                                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl border border-gray-100 py-2 z-50">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors">
                                            <i class="fas fa-user-circle mr-2"></i> Profile
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors">
                                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endguest
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile menu -->
            <div x-show="mobileMenuOpen" x-cloak class="md:hidden bg-white border-t border-gray-100">
                <div class="px-4 py-6 space-y-4">
                    <a href="{{ url('/') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-home mr-3"></i> Home
                    </a>
                    <a href="{{ route('startup-directory.index') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-building mr-3"></i> Startup Directory
                    </a>
                    <a href="{{ route('courses.index') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-graduation-cap mr-3"></i> Courses
                    </a>
                    <a href="{{ route('articles.index') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-newspaper mr-3"></i> Articles
                    </a>
                    <a href="{{ route('podcasts.index') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-podcast mr-3"></i> Podcasts
                    </a>
                    <a href="{{ route('founder-interviews.index') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-microphone mr-3"></i> Interviews
                    </a>
                    <a href="{{ route('events.index') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-calendar-alt mr-3"></i> Events
                    </a>
                    <a href="{{ route('about') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-info-circle mr-3"></i> About
                    </a>
                    <a href="{{ route('sitemap') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-sitemap mr-3"></i> Sitemaps
                    </a>
                    <a href="{{ route('get-started') }}" class="block py-3 text-gray-700 hover:text-primary-600 font-medium">
                        <i class="fas fa-play-circle mr-3"></i> Get Started
                    </a>
                    
                    <div class="pt-4 border-t border-gray-100">
                        @guest
                            <div class="space-y-3">
                                <a href="{{ route('login') }}" class="block text-center py-3 text-gray-700 hover:text-primary-600 font-medium">
                                    Login
                                </a>
                                <a href="{{ route('get-started') }}" class="block text-center bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-3 rounded-xl font-bold">
                                    Get Started
                                </a>
                            </div>
                        @else
                            <div class="space-y-3">
                                <a href="{{ route('dashboard') }}" class="block text-center bg-gray-100 text-gray-700 py-3 rounded-xl font-medium">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                </a>
                                <a href="{{ route('profile.edit') }}" class="block text-center py-3 text-gray-700 hover:text-primary-600 font-medium">
                                    <i class="fas fa-user-circle mr-2"></i> Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-center py-3 text-gray-700 hover:text-primary-600 font-medium">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <!-- Burger Menu Overlay -->
        <div x-show="burgerMenuOpen" x-cloak 
             class="hidden md:block fixed inset-0 bg-black bg-opacity-50 z-40 burger-overlay"
             :class="{ 'opacity-0': !burgerMenuOpen, 'opacity-100': burgerMenuOpen }"
             @click="burgerMenuOpen = false">
        </div>

        <!-- Burger Menu Sidebar (Desktop only) -->
        <div x-show="burgerMenuOpen" x-cloak
             class="hidden md:block fixed inset-y-0 left-0 w-80 bg-white shadow-2xl z-50 burger-sidebar"
             :class="{ '-translate-x-full': !burgerMenuOpen, 'translate-x-0': burgerMenuOpen }">
            
            <div class="h-full flex flex-col">
                <!-- Sidebar Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-primary-600 to-secondary-600 flex items-center justify-center">
                            <i class="fas fa-rocket text-white"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Menu</span>
                    </div>
                    <button @click="burgerMenuOpen = false" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <!-- Sidebar Navigation -->
                <div class="flex-1 overflow-y-auto p-6 space-y-1">
                    @foreach([
                        ['route' => 'home', 'icon' => 'fa-home', 'label' => 'Home'],
                        ['route' => 'startup-directory.index', 'icon' => 'fa-building', 'label' => 'Startup Directory'],
                        ['route' => 'courses.index', 'icon' => 'fa-graduation-cap', 'label' => 'Courses'],
                        ['route' => 'articles.index', 'icon' => 'fa-newspaper', 'label' => 'Articles'],
                        ['route' => 'podcasts.index', 'icon' => 'fa-podcast', 'label' => 'Podcasts'],
                        ['route' => 'founder-interviews.index', 'icon' => 'fa-microphone', 'label' => 'Interviews'],
                        ['route' => 'events.index', 'icon' => 'fa-calendar-alt', 'label' => 'Events'],
                        ['route' => 'about', 'icon' => 'fa-info-circle', 'label' => 'About'],
                        ['route' => 'sitemap', 'icon' => 'fa-sitemap', 'label' => 'Sitemaps'],
                        ['route' => 'get-started', 'icon' => 'fa-play-circle', 'label' => 'Get Started']
                    ] as $item)
                    <a href="{{ route($item['route']) }}" 
                       class="flex items-center py-3 px-4 rounded-lg burger-menu-item transition-all duration-200 {{ request()->routeIs($item['route'].'*') || request()->is($item['route'].'*') ? 'bg-primary-50 text-primary-600' : 'text-gray-700 hover:bg-gray-100 hover:text-primary-600' }}"
                       @click="burgerMenuOpen = false">
                        <i class="fas {{ $item['icon'] }} mr-3"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                    @endforeach
                </div>
                
                <!-- Sidebar Footer -->
                <div class="p-6 border-t border-gray-200">
                    @guest
                        <div class="space-y-3">
                            <a href="{{ route('login') }}" 
                               class="block text-center py-2.5 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-gray-100 transition-colors duration-200"
                               @click="burgerMenuOpen = false">
                                Login
                            </a>
                            <a href="{{ route('get-started') }}" 
                               class="block text-center bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-2.5 rounded-lg font-bold hover:shadow-lg transition-all duration-200"
                               @click="burgerMenuOpen = false">
                                Get Started
                            </a>
                        </div>
                    @else
                        <div class="space-y-3">
                            <a href="{{ route('dashboard') }}" 
                               class="flex items-center justify-center py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors duration-200"
                               @click="burgerMenuOpen = false">
                                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                            </a>
                            <a href="{{ route('profile.edit') }}" 
                               class="flex items-center justify-center py-2.5 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-gray-100 transition-colors duration-200"
                               @click="burgerMenuOpen = false">
                                <i class="fas fa-user-circle mr-2"></i> Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center justify-center w-full py-2.5 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-gray-100 transition-colors duration-200"
                                        @click="burgerMenuOpen = false">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    @endguest
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Brand -->
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-primary-600 to-secondary-600 flex items-center justify-center">
                                <i class="fas fa-rocket text-white"></i>
                            </div>
                            <span class="text-2xl font-bold">StartupHub</span>
                        </div>
                        <p class="text-gray-400">Empowering entrepreneurs worldwide</p>
                        <div class="flex items-center space-x-2">
                            <span class="bg-primary-600 text-xs font-bold px-3 py-1 rounded-full">Pro Member</span>
                        </div>
                    </div>

                    <!-- Learn -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Learn</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('courses.index') }}" class="text-gray-400 hover:text-white transition-colors">All Courses</a></li>
                            <li><a href="{{ route('articles.index') }}" class="text-gray-400 hover:text-white transition-colors">Articles</a></li>
                            <li><a href="{{ route('founder-interviews.index') }}" class="text-gray-400 hover:text-white transition-colors">Interviews</a></li>
                            <li><a href="{{ route('podcasts.index') }}" class="text-gray-400 hover:text-white transition-colors">Podcasts</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Videos</a></li>
                        </ul>
                    </div>

                    <!-- Build -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Build</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('startup-directory.index') }}" class="text-gray-400 hover:text-white transition-colors">Startup Directory</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Pitch Deck Builder</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Business Plan</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Financial Calculator</a></li>
                            <li><a href="{{ route('events.index') }}" class="text-gray-400 hover:text-white transition-colors">Events</a></li>
                        </ul>
                    </div>

                    <!-- Scale -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Scale</h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Forum</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Networking</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Startup Knowledge Hub</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Startup Knowledge Hub -->
                <div class="mt-12 pt-8 border-t border-gray-800">
                    <h4 class="text-xl font-bold mb-4">Startup Knowledge Hub</h4>
                    <p class="text-gray-400 max-w-3xl">
                        Expert insights, practical guides, and proven strategies from successful founders and industry leaders.
                    </p>
                </div>

                <!-- Copyright -->
                <div class="mt-12 pt-8 border-t border-gray-800 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} StartupHub. All rights reserved.</p>
                    <p class="mt-2 text-sm">Part of the Startups Platform family</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Alpine.js for interactivity -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        /* Hide elements with x-cloak until Alpine.js is loaded */
        [x-cloak] { display: none !important; }
    </style>
    
    <script>
        // Simple burger menu functionality as fallback
        document.addEventListener('DOMContentLoaded', function() {
            // You can add any additional JavaScript here
        });
    </script>
    
    @yield('scripts')
</body>
</html>
