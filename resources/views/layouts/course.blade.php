<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Tailwind CSS CDN fallback -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#4F46E5',
                    }
                }
            }
        }
    </script>
    
    <style>
        .lesson-item {
            transition: all 0.2s ease;
        }
        
        .lesson-item:hover {
            transform: translateX(2px);
        }
        
        .aspect-w-16 {
            position: relative;
            padding-bottom: 56.25%;
        }
        
        .aspect-w-16 iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        .module-sidebar-nav.active {
            background-color: #e0e7ff;
            color: #3730a3;
            border-color: #c7d2fe;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    @yield('content')

    @stack('scripts')
</body>
</html>
