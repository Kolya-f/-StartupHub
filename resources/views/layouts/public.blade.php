<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Startups Platform'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600 hover:text-indigo-800 transition">
                                StartupsPlatform
                            </a>
                        </div>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <a href="{{ route('startups.public.index') }}" 
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('startups.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                                Startups
                            </a>
                            <a href="{{ route('articles.public.index') }}" 
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('articles.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                                Articles
                            </a>
                            <a href="{{ route('forum.index') }}" 
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('forum.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                                Community
                            </a>
                            <a href="{{ route('about') }}" 
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('about') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                                About
                            </a>
                            <a href="#" 
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700">
                                Tools
                            </a>
                        </div>
                    </div>
                    
                    <!-- Search and Auth -->
                    <div class="flex items-center space-x-4">
                        <!-- Search Form -->
                        <form method="GET" action="{{ route('search') }}" class="hidden sm:block">
                            <div class="relative">
                                <input type="text" name="q" 
                                       class="w-48 px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                       placeholder="Search...">
                                <button type="submit" class="absolute right-3 top-2.5">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </form>

                        @auth
                            <div class="relative group">
                                <button class="flex items-center text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium">
                                    <span class="mr-2">{{ Auth::user()->name }}</span>
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 hidden group-hover:block">
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                                    <a href="{{ route('startups.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Add Startup</a>
                                    <a href="{{ route('articles.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Write Article</a>
                                    <a href="{{ route('forum.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Start Discussion</a>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Log Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium">
                                Log in
                            </a>
                            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 transition">
                                Get Started
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-4">StartupsPlatform</h3>
                        <p class="text-sm text-gray-600">
                            Empowering entrepreneurs to build, grow, and scale their startups.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 uppercase mb-4">Platform</h4>
                        <ul class="space-y-2">
                            <li><a href="{{ route('startups.public.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Startups</a></li>
                            <li><a href="{{ route('articles.public.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Articles</a></li>
                            <li><a href="{{ route('forum.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Community</a></li>
                            <li><a href="{{ route('about') }}" class="text-sm text-gray-600 hover:text-gray-900">About Us</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 uppercase mb-4">Resources</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-sm text-gray-600 hover:text-gray-900">Tools</a></li>
                            <li><a href="#" class="text-sm text-gray-600 hover:text-gray-900">Templates</a></li>
                            <li><a href="#" class="text-sm text-gray-600 hover:text-gray-900">Guides</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 uppercase mb-4">Connect</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-sm text-gray-600 hover:text-gray-900">Twitter</a></li>
                            <li><a href="#" class="text-sm text-gray-600 hover:text-gray-900">LinkedIn</a></li>
                            <li><a href="#" class="text-sm text-gray-600 hover:text-gray-900">Newsletter</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-200 text-center">
                    <p class="text-base text-gray-400">
                        &copy; {{ date('Y') }} Startups Platform. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
