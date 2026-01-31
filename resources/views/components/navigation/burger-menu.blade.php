<!-- Burger Menu Button -->
<div class="hidden md:flex items-center">
    <button @click="burgerMenuOpen = !burgerMenuOpen" class="text-gray-700 hover:text-primary-600 focus:outline-none mr-4">
        <i class="fas fa-bars text-xl"></i>
    </button>
</div>

<!-- Burger Menu Overlay -->
<div x-show="burgerMenuOpen" @click="burgerMenuOpen = false" 
     class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden transition-opacity duration-300"
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
</div>

<!-- Burger Menu Sidebar -->
<div x-show="burgerMenuOpen" 
     @click.away="burgerMenuOpen = false"
     class="fixed inset-y-0 left-0 w-64 bg-white shadow-2xl z-50 transform transition-transform duration-300 ease-in-out"
     :class="{ '-translate-x-full': !burgerMenuOpen }"
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full">
    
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
                ['route' => 'members.index', 'icon' => 'fa-users', 'label' => 'Members'],
                ['route' => 'funding.index', 'icon' => 'fa-money-bill-wave', 'label' => 'Funding'],
                ['route' => 'perks', 'icon' => 'fa-gift', 'label' => 'Perks'],
                ['route' => 'answers', 'icon' => 'fa-question-circle', 'label' => 'Answers'],
                ['route' => 'about', 'icon' => 'fa-info-circle', 'label' => 'About'],
                ['route' => 'sitemap', 'icon' => 'fa-sitemap', 'label' => 'Sitemaps'],
                ['route' => 'get-started', 'icon' => 'fa-play-circle', 'label' => 'Get Started']
            ] as $item)
            <a href="{{ route($item['route']) }}" 
               class="flex items-center py-3 px-4 rounded-lg burger-menu-item transition-all duration-200 {{ request()->routeIs($item['route'].'*') || request()->is($item['route'].'*') ? 'bg-primary-50 text-primary-600' : 'text-gray-700 hover:bg-gray-100 hover:text-primary-600' }}">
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
                       class="block text-center py-2.5 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        Login
                    </a>
                    <a href="{{ route('get-started') }}" 
                       class="block text-center bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-2.5 rounded-lg font-bold hover:shadow-lg transition-all duration-200">
                        Get Started
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center justify-center py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors duration-200">
                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                    </a>
                    <a href="{{ route('profile.edit') }}" 
                       class="flex items-center justify-center py-2.5 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <i class="fas fa-user-circle mr-2"></i> Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" 
                                class="flex items-center justify-center w-full py-2.5 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-gray-100 transition-colors duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            @endguest
        </div>
    </div>
</div>
