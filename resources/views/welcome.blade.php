@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-primary-500 via-secondary-500 to-primary-600 opacity-90"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-16 md:py-24">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    Launch Your <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Startup</span> Journey
                </h1>
                <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                    Learn from successful founders, build with modern tools, and scale with our community of entrepreneurs.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('courses.index') }}" 
                       class="btn-primary px-8 py-4 rounded-2xl text-lg font-semibold shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-rocket mr-3"></i> Start Learning Free
                    </a>
                    <a href="#" 
                       class="bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white px-8 py-4 rounded-2xl text-lg font-semibold hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-play-circle mr-3"></i> Watch Demo
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl animate-float"></div>
        <div class="absolute bottom-10 right-10 w-32 h-32 bg-secondary-500/20 rounded-full blur-xl animate-float" style="animation-delay: 1s"></div>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
        <div class="card p-6 text-center transform hover:scale-105 transition-all duration-300">
            <div class="text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2">3,000+</div>
            <div class="text-gray-600 font-medium">Active Startups</div>
            <div class="text-xs text-gray-400 mt-2">From 50+ countries</div>
        </div>
        <div class="card p-6 text-center transform hover:scale-105 transition-all duration-300">
            <div class="text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2">85%</div>
            <div class="text-gray-600 font-medium">Success Rate</div>
            <div class="text-xs text-gray-400 mt-2">Higher than industry average</div>
        </div>
        <div class="card p-6 text-center transform hover:scale-105 transition-all duration-300">
            <div class="text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2">50+</div>
            <div class="text-gray-600 font-medium">Expert Mentors</div>
            <div class="text-xs text-gray-400 mt-2">VCs & Successful Founders</div>
        </div>
        <div class="card p-6 text-center transform hover:scale-105 transition-all duration-300">
            <div class="text-4xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent mb-2">24/7</div>
            <div class="text-gray-600 font-medium">Community Support</div>
            <div class="text-xs text-gray-400 mt-2">Always here to help</div>
        </div>
    </div>

    <!-- Featured Courses -->
    <div class="mb-12">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">Courses</span></h2>
                <p class="text-gray-600 mt-2">Learn from industry experts and successful founders</p>
            </div>
            <a href="{{ route('courses.index') }}" class="text-primary-600 hover:text-primary-700 font-semibold flex items-center">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Startup Idea Validation', 'desc' => 'Validate your idea before building', 'color' => 'from-blue-500 to-cyan-500', 'icon' => 'fa-lightbulb', 'lessons' => '12 lessons'],
                ['title' => 'Product Development', 'desc' => 'Build products users love', 'color' => 'from-purple-500 to-pink-500', 'icon' => 'fa-code', 'lessons' => '16 lessons'],
                ['title' => 'Growth Marketing', 'desc' => 'Scale your startup fast', 'color' => 'from-orange-500 to-red-500', 'icon' => 'fa-chart-line', 'lessons' => '14 lessons']
            ] as $course)
            <div class="card group overflow-hidden">
                <div class="h-48 relative">
                    <div class="absolute inset-0 bg-gradient-to-br {{ $course['color'] }} opacity-90"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <i class="fas {{ $course['icon'] }} text-white text-6xl opacity-30 group-hover:scale-110 transition-transform duration-500"></i>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span class="badge">Bestseller</span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $course['title'] }}</h3>
                    <p class="text-gray-600 mb-4">{{ $course['desc'] }}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center text-gray-500">
                            <i class="fas fa-play-circle mr-2"></i>
                            <span class="text-sm">{{ $course['lessons'] }}</span>
                        </div>
                        <a href="{{ route('courses.index') }}" class="text-primary-600 hover:text-primary-700 font-semibold text-sm">
                            Enroll Now <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- CTA Section -->
    <div class="relative rounded-3xl overflow-hidden mb-12">
        <div class="absolute inset-0 bg-gradient-to-r from-primary-500 to-secondary-600"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-10"></div>
        
        <div class="relative px-8 py-16 text-center">
            <h2 class="text-4xl font-bold text-white mb-6">Ready to Transform Your Idea into Reality?</h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                Join thousands of entrepreneurs who have successfully launched their startups with our platform.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" 
                   class="bg-white text-primary-600 px-8 py-4 rounded-2xl text-lg font-bold hover:bg-gray-100 transition-all duration-300 transform hover:scale-105 shadow-2xl">
                    <i class="fas fa-user-plus mr-3"></i> Start Free Trial
                </a>
                <a href="#" 
                   class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-2xl text-lg font-semibold hover:bg-white/10 transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-calendar mr-3"></i> Book a Demo
                </a>
            </div>
            <p class="text-white/70 mt-6 text-sm">No credit card required • 14-day free trial</p>
        </div>
    </div>

    <!-- Features -->
    <div class="mb-12">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Why Choose <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">Startups Platform</span></h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['icon' => 'fa-graduation-cap', 'title' => 'Expert-Led Courses', 'desc' => 'Learn from successful founders and industry experts with real-world experience'],
                ['icon' => 'fa-users', 'title' => 'Vibrant Community', 'desc' => 'Connect with like-minded entrepreneurs and get feedback on your ideas'],
                ['icon' => 'fa-tools', 'title' => 'Powerful Tools', 'desc' => 'Access our suite of startup tools for pitch decks, business plans, and more']
            ] as $feature)
            <div class="card p-8 text-center hover:shadow-xl transition-all duration-300 group">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-primary-100 to-secondary-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas {{ $feature['icon'] }} text-3xl bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $feature['title'] }}</h3>
                <p class="text-gray-600">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Testimonials -->
    <div class="mb-12">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">What Our <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">Entrepreneurs</span> Say</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['name' => 'Alex Chen', 'role' => 'Founder, TechFlow', 'text' => 'The validation course saved me 6 months of building the wrong product. Priceless!', 'avatar' => 'AC'],
                ['name' => 'Sarah Johnson', 'role' => 'CEO, MarketBoost', 'text' => 'The community feedback helped me pivot at the right time. Highly recommended!', 'avatar' => 'SJ'],
                ['name' => 'Michael Rodriguez', 'role' => 'Co-founder, ScaleFast', 'text' => 'The tools and templates alone are worth the subscription. Game changer!', 'avatar' => 'MR']
            ] as $testimonial)
            <div class="card p-6 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="avatar w-12 h-12 rounded-xl flex items-center justify-center bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-bold mr-4">
                        {{ $testimonial['avatar'] }}
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">{{ $testimonial['name'] }}</div>
                        <div class="text-sm text-gray-500">{{ $testimonial['role'] }}</div>
                    </div>
                </div>
                <p class="text-gray-600 italic">"{{ $testimonial['text'] }}"</p>
                <div class="flex mt-4">
                    @for($i = 0; $i < 5; $i++)
                    <i class="fas fa-star text-yellow-400 mr-1"></i>
                    @endfor
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
