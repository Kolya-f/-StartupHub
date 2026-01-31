@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Account</h1>
                    <p class="text-gray-600 mt-2">Welcome back, {{ Auth::user()->name }}!</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="font-medium text-gray-900">{{ Auth::user()->name }}</div>
                        <div class="text-sm text-gray-500">Pro Member</div>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-primary-600 to-secondary-600 flex items-center justify-center text-white font-bold text-xl">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Left Sidebar - Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <!-- User Info -->
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-r from-primary-600 to-secondary-600 flex items-center justify-center text-white font-bold text-3xl mb-4">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">{{ Auth::user()->name }}</h3>
                        <p class="text-gray-500 text-sm">Member since {{ Auth::user()->created_at->format('Y') }}</p>
                    </div>

                    <!-- Navigation -->
                    <nav class="space-y-2">
                        <a href="#overview" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-home mr-3"></i> Overview
                        </a>
                        <a href="#email-login" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-envelope mr-3"></i> Email & Login
                        </a>
                        <a href="#personal-profile" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-user mr-3"></i> Personal Profile
                        </a>
                        <a href="#skills" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-star mr-3"></i> Skills & Experiences
                        </a>
                        <a href="#startup-profile" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-rocket mr-3"></i> Startup Profile
                        </a>
                        <a href="#interests" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-heart mr-3"></i> Your Interests & Goals
                        </a>
                        <a href="#billing" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-credit-card mr-3"></i> Billing
                        </a>
                        <a href="#notifications" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-bell mr-3"></i> Notifications
                        </a>
                        <a href="#support" class="block py-3 px-4 rounded-xl text-gray-700 hover:bg-gray-50 hover:text-primary-600 font-medium">
                            <i class="fas fa-headset mr-3"></i> Support & Feedback
                        </a>
                        <a href="#delete" class="block py-3 px-4 rounded-xl text-red-600 hover:bg-red-50 font-medium">
                            <i class="fas fa-trash mr-3"></i> Delete Account
                        </a>
                    </nav>
                </div>

                <!-- Quick Links -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h4 class="text-lg font-bold text-gray-900 mb-4">Quick Links</h4>
                    <div class="space-y-3">
                        <a href="{{ route('sitemap') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-sitemap mr-3"></i> Sitemaps
                        </a>
                        <a href="{{ route('home') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-home mr-3"></i> Home
                        </a>
                        <a href="{{ route('courses.index') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-graduation-cap mr-3"></i> Education
                        </a>
                        <a href="{{ route('events.index') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-calendar-alt mr-3"></i> Events
                        </a>
                        <a href="{{ route('funding-resources') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-money-bill-wave mr-3"></i> Funding
                        </a>
                        <a href="{{ route('answers') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-question-circle mr-3"></i> Answers
                        </a>
                        <a href="#" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-users mr-3"></i> Members
                        </a>
                        <a href="{{ route('perks') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-gift mr-3"></i> Perks
                        </a>
                        <a href="{{ route('tour') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-play-circle mr-3"></i> Tour
                        </a>
                        <a href="{{ route('about') }}" class="flex items-center text-gray-700 hover:text-primary-600">
                            <i class="fas fa-info-circle mr-3"></i> About
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Overview Section -->
                <div id="overview" class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Overview</h2>
                    
                    <!-- Account Alerts -->
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Account Alerts</h3>
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-yellow-700">Your email has not yet been confirmed.</p>
                                    <button class="mt-2 text-sm font-medium text-yellow-700 hover:text-yellow-600">
                                        Confirm Email →
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl font-bold text-blue-900">0</div>
                                    <div class="text-blue-700">Active Courses</div>
                                </div>
                                <i class="fas fa-book-open text-blue-400 text-2xl"></i>
                            </div>
                        </div>
                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl font-bold text-green-900">0</div>
                                    <div class="text-green-700">Events Attended</div>
                                </div>
                                <i class="fas fa-calendar-check text-green-400 text-2xl"></i>
                            </div>
                        </div>
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl font-bold text-purple-900">0</div>
                                    <div class="text-purple-700">Connections</div>
                                </div>
                                <i class="fas fa-users text-purple-400 text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Your Fundraises -->
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Your Fundraises</h3>
                        <div class="bg-gray-50 rounded-xl p-6 text-center">
                            <i class="fas fa-chart-line text-gray-400 text-4xl mb-4"></i>
                            <p class="text-gray-600 mb-4">No fundraises yet.</p>
                            <button class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-6 py-2 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                Start a Fundraise
                            </button>
                        </div>
                    </div>

                    <!-- Your Member Matches -->
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Your Member Matches</h3>
                        <div class="bg-gray-50 rounded-xl p-6 text-center">
                            <i class="fas fa-users text-gray-400 text-4xl mb-4"></i>
                            <p class="text-gray-600 mb-4">No member searches yet.</p>
                            <button class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-6 py-2 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                Find Members
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Contact Us Section -->
                <div id="support" class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Contact Us For Additional Help</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Email -->
                        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4">
                                <i class="fas fa-envelope text-blue-600 text-xl"></i>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">Email</h4>
                            <p class="text-gray-600 text-sm mb-4">Send us an email at:</p>
                            <p class="text-primary-600 font-medium">support@startups.com</p>
                        </div>

                        <!-- Live Chat -->
                        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center mb-4">
                                <i class="fas fa-comments text-green-600 text-xl"></i>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">Live Chat</h4>
                            <p class="text-gray-600 text-sm mb-4">Get real-time assistance with live on-site chat support.</p>
                            <button class="text-primary-600 font-medium hover:text-primary-700">
                                Start Chat →
                            </button>
                        </div>

                        <!-- Support Ticket -->
                        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center mb-4">
                                <i class="fas fa-ticket-alt text-purple-600 text-xl"></i>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">Support Ticket</h4>
                            <p class="text-gray-600 text-sm mb-4">Submit a ticket to our support team and they'll follow up.</p>
                            <button class="text-primary-600 font-medium hover:text-primary-700">
                                Submit Ticket →
                            </button>
                        </div>

                        <!-- Phone -->
                        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center mb-4">
                                <i class="fas fa-phone text-orange-600 text-xl"></i>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">Phone</h4>
                            <p class="text-gray-600 text-sm mb-4">You can call us at:</p>
                            <p class="text-primary-600 font-medium">+1 888-391-7544</p>
                        </div>
                    </div>
                </div>

                <!-- Email & Login Section -->
                <div id="email-login" class="bg-white rounded-2xl shadow-lg p-8 mt-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Email & Login</h2>
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" name="email" value="{{ Auth::user()->email }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                                <input type="password" name="current_password" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent" 
                                       placeholder="Enter current password to make changes">
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" 
                                        class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300">
                                    Update Email & Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Personal Profile Section -->
                <div id="personal-profile" class="bg-white rounded-2xl shadow-lg p-8 mt-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Personal Profile</h2>
                    <form>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" value="{{ explode(' ', Auth::user()->name)[0] ?? '' }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" value="{{ explode(' ', Auth::user()->name)[1] ?? '' }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                                <input type="text" placeholder="City, Country" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" placeholder="+1 (555) 123-4567" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                            <textarea rows="4" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl" 
                                      placeholder="Tell us about yourself..."></textarea>
                        </div>
                        
                        <div class="flex justify-end mt-6">
                            <button type="button" 
                                    class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-6 py-3 rounded-xl font-medium hover:shadow-lg transition-all duration-300">
                                Save Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    nav a.active {
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        color: #667eea;
        font-weight: 600;
    }
    
    .scrollspy-nav {
        position: sticky;
        top: 2rem;
    }
</style>

<script>
    // Smooth scrolling for navigation
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('nav a[href^="#"]');
        
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    // Update active state
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Scroll to element
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Set active link based on scroll position
        const sections = document.querySelectorAll('[id]');
        window.addEventListener('scroll', function() {
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 150)) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    });
</script>
@endsection
