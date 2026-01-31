@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 to-secondary-600">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center opacity-20"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    About <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">StartupHub</span>
                </h1>
                <p class="text-2xl text-white/90 mb-10 max-w-3xl mx-auto">
                    Empowering entrepreneurs worldwide to build, launch, and scale successful startups
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Navigation Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            @foreach([
                ['icon' => 'fa-sitemap', 'title' => 'Sitemaps', 'color' => 'from-blue-500 to-cyan-500', 'route' => 'sitemap'],
                ['icon' => 'fa-play-circle', 'title' => 'Tour', 'color' => 'from-purple-500 to-pink-500', 'route' => 'tour'],
                ['icon' => 'fa-info-circle', 'title' => 'About', 'color' => 'from-green-500 to-emerald-500', 'route' => 'about'],
                ['icon' => 'fa-headset', 'title' => 'Support Options', 'color' => 'from-orange-500 to-red-500', 'route' => 'support']
            ] as $nav)
            <a href="{{ route($nav['route']) }}" class="block">
                <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-transparent hover:border-primary-500">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-r {{ $nav['color'] }} flex items-center justify-center">
                        <i class="fas {{ $nav['icon'] }} text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $nav['title'] }}</h3>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Support Options Section -->
        <div class="bg-white rounded-3xl shadow-xl p-8 mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Support Options</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Email -->
                <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center mb-4">
                        <i class="fas fa-envelope text-blue-600 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Email</h4>
                    <p class="text-gray-600 text-sm mb-4">Send us an email at:</p>
                    <p class="text-primary-600 font-bold text-lg">support@startups.com</p>
                    <button class="mt-4 text-primary-600 hover:text-primary-700 font-medium">
                        Send Email <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>

                <!-- Live Chat -->
                <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center mb-4">
                        <i class="fas fa-comments text-green-600 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Live Chat</h4>
                    <p class="text-gray-600 text-sm mb-4">Get real-time assistance with live on-site chat support.</p>
                    <button class="mt-4 text-primary-600 hover:text-primary-700 font-medium">
                        Start Chat <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>

                <!-- Support Ticket -->
                <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 rounded-full bg-purple-100 flex items-center justify-center mb-4">
                        <i class="fas fa-ticket-alt text-purple-600 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Support Ticket</h4>
                    <p class="text-gray-600 text-sm mb-4">Submit a ticket to our support team and they'll follow up.</p>
                    <button class="mt-4 text-primary-600 hover:text-primary-700 font-medium">
                        Submit Ticket <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>

                <!-- Phone -->
                <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 rounded-full bg-orange-100 flex items-center justify-center mb-4">
                        <i class="fas fa-phone text-orange-600 text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Phone</h4>
                    <p class="text-gray-600 text-sm mb-4">You can call us at:</p>
                    <p class="text-primary-600 font-bold text-lg">+1 888-391-7544</p>
                    <button class="mt-4 text-primary-600 hover:text-primary-700 font-medium">
                        Call Now <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Help Articles Section -->
        <div class="bg-white rounded-3xl shadow-xl p-8 mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Help Articles</h2>
            
            <div class="space-y-8">
                <!-- Email Account Setup Section -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Email Account Setup</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Gmail -->
                        <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mr-4">
                                    <i class="fab fa-google text-red-600 text-xl"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900">Connecting a Gmail or Google Workspace Account</h4>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">Step-by-step guide to connect your Gmail or Google Workspace email to our platform.</p>
                            <a href="{{ route('email-setup') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                                Read Guide <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>

                        <!-- Apple iCloud -->
                        <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mr-4">
                                    <i class="fab fa-apple text-gray-800 text-xl"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900">Connecting an Apple iCloud Email Account</h4>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">Learn how to connect your iCloud email account for seamless communication.</p>
                            <a href="{{ route('email-setup') }}?type=icloud" class="text-primary-600 hover:text-primary-700 font-medium">
                                Read Guide <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>

                        <!-- Microsoft 365 -->
                        <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                                    <i class="fab fa-microsoft text-blue-600 text-xl"></i>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900">Connecting a Microsoft 365 or Outlook Email Account</h4>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">Complete instructions for connecting your Microsoft 365 or Outlook email.</p>
                            <a href="{{ route('email-setup') }}?type=microsoft" class="text-primary-600 hover:text-primary-700 font-medium">
                                Read Guide <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Links Section -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Quick Links</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach([
                    ['title' => 'Home', 'route' => 'home', 'icon' => 'fa-home'],
                    ['title' => 'Answers', 'route' => 'answers', 'icon' => 'fa-question-circle'],
                    ['title' => 'Perks', 'route' => 'perks', 'icon' => 'fa-gift'],
                    ['title' => 'Tour', 'route' => 'tour', 'icon' => 'fa-play-circle'],
                    ['title' => 'Membership Plans', 'route' => 'membership-plans', 'icon' => 'fa-crown'],
                    ['title' => 'Tour', 'route' => 'tour', 'icon' => 'fa-map-marked-alt'],
                    ['title' => 'Support', 'route' => 'support', 'icon' => 'fa-headset'],
                    ['title' => 'Terms of Service', 'route' => 'terms', 'icon' => 'fa-file-contract'],
                    ['title' => 'Privacy Policy', 'route' => 'privacy', 'icon' => 'fa-shield-alt'],
                    ['title' => 'Sitemaps', 'route' => 'sitemap', 'icon' => 'fa-sitemap'],
                    ['title' => 'Get Started', 'route' => 'get-started', 'icon' => 'fa-rocket']
                ] as $link)
                <a href="{{ route($link['route']) }}" class="block">
                    <div class="bg-white rounded-xl shadow-md p-4 text-center hover:shadow-lg transition-all duration-300 hover:bg-gray-50">
                        <i class="fas {{ $link['icon'] }} text-primary-600 text-lg mb-2"></i>
                        <div class="text-sm font-medium text-gray-900">{{ $link['title'] }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        <!-- About StartupHub Section -->
        <div class="bg-gradient-to-r from-primary-500 to-secondary-600 rounded-3xl shadow-2xl p-8 md:p-12 text-white">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl font-bold mb-6">About StartupHub</h2>
                <p class="text-xl mb-8 opacity-90">
                    StartupHub is the world's largest startup platform, helping entrepreneurs from idea to IPO. 
                    We provide the tools, education, and community needed to build successful companies.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                    <div class="text-center">
                        <div class="text-5xl font-bold mb-2">1M+</div>
                        <div class="text-lg opacity-90">Startups</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold mb-2">$700M+</div>
                        <div class="text-lg opacity-90">Raised</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold mb-2">50+</div>
                        <div class="text-lg opacity-90">Countries</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
    }
    
    .gradient-border {
        position: relative;
        background: white;
    }
    
    .gradient-border::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1rem;
        z-index: -1;
    }
</style>

<script>
    // Add smooth scrolling for anchor links
    document.addEventListener('DOMContentLoaded', function() {
        const links = document.querySelectorAll('a[href^="#"]');
        
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endsection
