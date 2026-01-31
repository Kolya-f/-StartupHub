@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-gray-50 to-white min-h-screen">
    <!-- Hero Section with Animated Background -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-900 via-primary-800 to-secondary-900 text-white">
        <!-- Animated background elements -->
        <div class="absolute inset-0">
            <div class="absolute top-0 left-0 w-72 h-72 bg-primary-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-72 h-72 bg-secondary-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse animation-delay-2000"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-10"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="text-center">
                <div class="inline-flex items-center justify-center p-3 bg-white/10 backdrop-blur-sm rounded-2xl mb-6">
                    <i class="fas fa-newspaper text-3xl text-yellow-400 mr-3"></i>
                    <span class="text-lg font-semibold">Startup Insights</span>
                </div>
                <h1 class="text-5xl lg:text-7xl font-bold mb-6 tracking-tight">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 via-white to-cyan-400">
                        Articles
                    </span>
                </h1>
                <p class="text-xl lg:text-2xl text-primary-100 max-w-3xl mx-auto mb-10 leading-relaxed">
                    Expert insights, actionable advice, and real-world strategies from successful founders worldwide
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('get-started') }}" 
                       class="group bg-white text-primary-900 font-bold px-8 py-4 rounded-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105 inline-flex items-center justify-center">
                        <i class="fas fa-rocket mr-3 group-hover:rotate-12 transition-transform"></i>
                        Start Learning Free
                    </a>
                    <a href="#featured" 
                       class="group bg-transparent border-2 border-white/50 text-white font-bold px-8 py-4 rounded-xl hover:bg-white/10 transition-all duration-300 inline-flex items-center justify-center">
                        Explore Articles
                        <i class="fas fa-arrow-down ml-3 group-hover:translate-y-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Animated scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
            <div class="animate-bounce">
                <i class="fas fa-chevron-down text-2xl text-white/60"></i>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <!-- Slider/Carousel -->
        <div class="mb-20" x-data="{
            currentSlide: 0,
            slides: {{ count($sliderArticles) }},
            autoPlay: true,
            interval: 5000,
            init() {
                if (this.autoPlay) {
                    setInterval(() => {
                        this.nextSlide();
                    }, this.interval);
                }
            },
            nextSlide() {
                this.currentSlide = this.currentSlide === this.slides - 1 ? 0 : this.currentSlide + 1;
            },
            prevSlide() {
                this.currentSlide = this.currentSlide === 0 ? this.slides - 1 : this.currentSlide - 1;
            }
        }">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 shadow-2xl">
                <!-- Animated gradient border -->
                <div class="absolute inset-0 bg-gradient-to-r from-primary-500/20 via-transparent to-secondary-500/20 rounded-3xl"></div>
                
                <!-- Slides Container -->
                <div class="relative h-[500px] lg:h-[600px]">
                    @foreach($sliderArticles as $index => $article)
                    <div x-show="currentSlide === {{ $index }}" 
                         x-transition:enter="transition ease-out duration-700"
                         x-transition:enter-start="opacity-0 scale-110"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-90"
                         class="absolute inset-0 flex items-center">
                        <div class="absolute inset-0">
                            <img src="{{ $article['image'] }}" 
                                 alt="{{ $article['title'] }}" 
                                 class="w-full h-full object-cover opacity-40">
                            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-transparent"></div>
                        </div>
                        
                        <div class="relative z-10 max-w-3xl px-8 lg:px-16 text-white">
                            <span class="inline-block {{ $article['category_color'] }} text-white text-sm font-bold px-4 py-2 rounded-full mb-6 shadow-lg transform -rotate-1">
                                <i class="fas fa-tag mr-2"></i>
                                {{ $article['category'] }}
                            </span>
                            <h2 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight tracking-tight">
                                {{ $article['title'] }}
                            </h2>
                            <p class="text-xl text-gray-200 mb-8 leading-relaxed max-w-2xl">{{ $article['excerpt'] }}</p>
                            <div class="flex items-center mb-10">
                                <div class="flex items-center bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                                    <div class="relative">
                                        <div class="w-14 h-14 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                            {{ substr($article['author']['name'], 0, 1) }}
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 rounded-full border-2 border-gray-900"></div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-bold text-lg">{{ $article['author']['name'] }}</div>
                                        <div class="text-gray-300 text-sm">{{ $article['author']['role'] }}</div>
                                    </div>
                                </div>
                                <div class="ml-8 text-gray-300">
                                    <div class="flex items-center">
                                        <i class="far fa-calendar mr-2"></i>
                                        {{ $article['published_date'] }}
                                    </div>
                                    <div class="flex items-center mt-1">
                                        <i class="far fa-clock mr-2"></i>
                                        {{ $article['read_time'] }}
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('articles.show', $article['slug']) }}" 
                               class="group inline-flex items-center bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-bold px-10 py-4 rounded-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105">
                                <span>Read Full Article</span>
                                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Navigation Arrows -->
                <button @click="prevSlide" @mouseenter="autoPlay = false" @mouseleave="autoPlay = true"
                        class="group absolute left-6 top-1/2 transform -translate-y-1/2 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white w-14 h-14 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-xl">
                    <i class="fas fa-chevron-left text-xl group-hover:-translate-x-1 transition-transform"></i>
                </button>
                <button @click="nextSlide" @mouseenter="autoPlay = false" @mouseleave="autoPlay = true"
                        class="group absolute right-6 top-1/2 transform -translate-y-1/2 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white w-14 h-14 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-xl">
                    <i class="fas fa-chevron-right text-xl group-hover:translate-x-1 transition-transform"></i>
                </button>
                
                <!-- Dots Indicator -->
                <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3">
                    @foreach($sliderArticles as $index => $article)
                    <button @click="currentSlide = {{ $index }}" @mouseenter="autoPlay = false" @mouseleave="autoPlay = true"
                            :class="{ 'bg-gradient-to-r from-primary-400 to-secondary-400 w-10': currentSlide === {{ $index }}, 'bg-white/30 w-3': currentSlide !== {{ $index }} }"
                            class="h-3 rounded-full transition-all duration-500 hover:scale-125"></button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Categories Navigation -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-primary-600 to-secondary-600">
                        Browse by Category
                    </span>
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Explore articles by topic to find exactly what you need</p>
            </div>
            
            <div class="flex flex-wrap justify-center gap-3 mb-8">
                @foreach($categories as $category)
                @php
                    $route = isset($category['route']) ? route($category['route'], $category['param'] ?? '') : route('articles.category', strtolower($category['name']));
                @endphp
                <a href="{{ $route }}" 
                   class="group relative px-6 py-3 rounded-full bg-white border-2 border-gray-200 text-gray-700 font-medium hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                    <!-- Animated background -->
                    <div class="absolute inset-0 bg-gradient-to-r from-primary-500 to-secondary-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <span class="relative z-10 flex items-center">
                        {{ $category['name'] }}
                        <span class="ml-2 bg-gray-100 group-hover:bg-white/20 text-gray-700 group-hover:text-white text-xs px-2 py-1 rounded-full transition-colors">
                            {{ $category['count'] }}
                        </span>
                    </span>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Featured Articles -->
        <div id="featured" class="mb-20 scroll-mt-20">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-2">
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-primary-600 to-secondary-600">
                            Featured Articles
                        </span>
                    </h2>
                    <p class="text-gray-600">Hand-picked by our editorial team</p>
                </div>
                <a href="{{ route('articles.category', 'featured') }}" 
                   class="group text-primary-600 hover:text-primary-800 font-bold flex items-center">
                    View All Featured
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-4 gap-8">
                @foreach($featuredArticles as $index => $article)
                <div class="group relative bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <!-- Number badge -->
                    <div class="absolute top-4 left-4 z-10 w-10 h-10 bg-gradient-to-br from-primary-500 to-secondary-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                        0{{ $index + 1 }}
                    </div>
                    
                    <!-- Image container -->
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $article['image'] }}" 
                             alt="{{ $article['title'] }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <span class="{{ $article['category_color'] }} text-white text-xs font-bold px-3 py-1 rounded-full">
                                {{ $article['category'] }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary-100 to-secondary-100 flex items-center justify-center text-primary-600 font-bold text-sm mr-3">
                                    {{ substr($article['author']['name'], 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900">{{ $article['author']['name'] }}</div>
                                    <div class="text-gray-500 text-sm">{{ $article['author']['role'] }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary-600 transition-colors">
                            <a href="{{ route('articles.show', $article['slug']) }}">
                                {{ $article['title'] }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ $article['excerpt'] }}</p>
                        
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span class="flex items-center">
                                <i class="far fa-clock mr-2"></i>
                                {{ $article['read_time'] }}
                            </span>
                            <span class="flex items-center">
                                <i class="far fa-calendar-alt mr-2"></i>
                                {{ $article['published_date'] }}
                            </span>
                        </div>
                        
                        <!-- Read more button -->
                        <a href="{{ route('articles.show', $article['slug']) }}" 
                           class="mt-6 inline-flex items-center text-primary-600 hover:text-primary-800 font-medium group/link">
                            Read Article
                            <i class="fas fa-arrow-right ml-2 group-hover/link:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Trending Articles -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center p-2 bg-red-50 rounded-full mb-4">
                    <i class="fas fa-fire text-2xl text-red-500 mr-2"></i>
                    <span class="text-red-600 font-bold">TRENDING NOW</span>
                </div>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                    What Founders Are Reading
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">The most popular articles this week based on reads, shares, and engagement</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                @foreach($trendingArticles as $index => $article)
                <div class="group relative bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary-300 hover:shadow-2xl transition-all duration-500">
                    <!-- Trend number -->
                    <div class="absolute -top-4 -left-4 w-16 h-16 bg-gradient-to-br from-red-500 to-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-2xl shadow-lg rotate-12">
                        #{{ $index + 1 }}
                    </div>
                    
                    <!-- Content -->
                    <div class="pt-4">
                        <div class="mb-6">
                            <span class="{{ $article['category_color'] }} text-white text-xs font-bold px-3 py-1 rounded-full">
                                {{ $article['category'] }}
                            </span>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-primary-600 transition-colors">
                            <a href="{{ route('articles.show', $article['slug']) }}">
                                {{ $article['title'] }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 mb-6">{{ $article['excerpt'] }}</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary-100 to-secondary-100 flex items-center justify-center text-primary-600 font-bold text-sm mr-3">
                                    {{ substr($article['author']['name'], 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900">{{ $article['author']['name'] }}</div>
                                    <div class="text-gray-500 text-sm">{{ $article['published_date'] }}</div>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <div class="text-sm text-gray-500 mb-1">{{ $article['read_time'] }}</div>
                                <div class="text-sm text-gray-500 flex items-center">
                                    <i class="far fa-eye mr-1"></i>
                                    {{ $article['views'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- In Case You Missed It -->
        <div class="mb-20">
            <div class="relative bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 rounded-3xl overflow-hidden shadow-2xl">
                <!-- Background pattern -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.4"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                </div>
                
                <div class="relative p-8 lg:p-12 text-white">
                    <div class="flex items-center mb-10">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-yellow-500 to-orange-500 flex items-center justify-center mr-6 shadow-lg">
                            <i class="fas fa-exclamation-triangle text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl lg:text-4xl font-bold mb-2">In Case You Missed It</h2>
                            <p class="text-gray-300">Essential reads you shouldn't overlook from our archives</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($missedArticles as $article)
                        <a href="{{ route('articles.show', $article['slug']) }}" 
                           class="group bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/15 transition-all duration-300 border border-white/10 hover:border-white/30">
                            <div class="flex items-start justify-between mb-4">
                                <span class="text-xs font-medium bg-white/20 text-white px-3 py-1 rounded-full">
                                    {{ $article['category'] }}
                                </span>
                                <span class="text-xs text-gray-300">{{ $article['read_time'] }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-white mb-3 group-hover:text-yellow-300 transition-colors">
                                {{ $article['title'] }}
                            </h3>
                            <p class="text-gray-300 text-sm mb-6">{{ $article['excerpt'] }}</p>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white font-bold text-sm mr-3">
                                    {{ substr($article['author']['name'], 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-white font-medium">{{ $article['author']['name'] }}</div>
                                    <div class="text-gray-400 text-xs">{{ $article['published_date'] }}</div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Newsletter CTA -->
        <div class="mb-20">
            <div class="relative bg-gradient-to-br from-primary-500 via-primary-600 to-secondary-600 rounded-3xl overflow-hidden shadow-2xl">
                <!-- Animated background -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-32 translate-x-32 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-24 -translate-x-24 animate-pulse animation-delay-1000"></div>
                
                <div class="relative p-8 lg:p-12 text-white">
                    <div class="max-w-3xl mx-auto text-center">
                        <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
                            <i class="fas fa-envelope-open-text text-3xl"></i>
                        </div>
                        
                        <h2 class="text-3xl lg:text-4xl font-bold mb-6">
                            Join 50,000+ Founders Getting Weekly Insights
                        </h2>
                        
                        <p class="text-xl text-primary-100 mb-10 max-w-2xl mx-auto">
                            Get the latest articles, case studies, and expert advice delivered directly to your inbox. No spam, just pure value.
                        </p>
                        
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="max-w-xl mx-auto">
                            @csrf
                            <div class="flex flex-col sm:flex-row gap-4">
                                <div class="flex-1">
                                    <div class="relative">
                                        <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                        <input type="email" 
                                               name="email"
                                               placeholder="Enter your work email" 
                                               required
                                               class="w-full pl-12 pr-4 py-4 rounded-xl bg-white/10 border-2 border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent">
                                    </div>
                                </div>
                                <button type="submit" 
                                        class="bg-white text-primary-600 font-bold px-8 py-4 rounded-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 hover:scale-105">
                                    Subscribe Now
                                </button>
                            </div>
                        </form>
                        
                        <div class="mt-8 flex flex-wrap justify-center gap-6 text-sm text-primary-200">
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt mr-2"></i>
                                <span>We never share your data</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-times-circle mr-2"></i>
                                <span>Unsubscribe anytime</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-bolt mr-2"></i>
                                <span>Weekly insights</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Navigation -->
        <div class="text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Explore More Content</h3>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('courses.index') }}" 
                   class="group px-6 py-3 bg-gradient-to-r from-primary-50 to-secondary-50 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center">
                        <i class="fas fa-graduation-cap text-primary-600 text-xl mr-3"></i>
                        <span class="font-medium text-gray-700">Online Courses</span>
                    </div>
                </a>
                <a href="{{ route('podcasts.index') }}" 
                   class="group px-6 py-3 bg-gradient-to-r from-primary-50 to-secondary-50 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center">
                        <i class="fas fa-podcast text-primary-600 text-xl mr-3"></i>
                        <span class="font-medium text-gray-700">Podcasts</span>
                    </div>
                </a>
                <a href="{{ route('founder-interviews.index') }}" 
                   class="group px-6 py-3 bg-gradient-to-r from-primary-50 to-secondary-50 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center">
                        <i class="fas fa-microphone text-primary-600 text-xl mr-3"></i>
                        <span class="font-medium text-gray-700">Founder Interviews</span>
                    </div>
                </a>
                <a href="{{ route('events.index') }}" 
                   class="group px-6 py-3 bg-gradient-to-r from-primary-50 to-secondary-50 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-alt text-primary-600 text-xl mr-3"></i>
                        <span class="font-medium text-gray-700">Events & Webinars</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom animations */
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes pulse-glow {
        0%, 100% { opacity: 0.2; }
        50% { opacity: 0.4; }
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    .animate-pulse-glow {
        animation: pulse-glow 2s ease-in-out infinite;
    }
    
    .animation-delay-1000 {
        animation-delay: 1s;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    /* Gradient text */
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Glass morphism */
    .glass {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    /* Custom scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 4px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #7c3aed);
    }
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    /* Gradient borders */
    .gradient-border {
        position: relative;
        border-radius: 1rem;
        background: linear-gradient(white, white) padding-box,
                    linear-gradient(135deg, #3b82f6, #8b5cf6) border-box;
        border: 2px solid transparent;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .article-card {
            margin-bottom: 1.5rem;
        }
        
        .featured-article {
            height: 300px;
        }
        
        .featured-title {
            font-size: 1.5rem;
        }
    }
    
    /* Line clamp utilities */
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
    }
    
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
    
    .line-clamp-3 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
    }
    
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
    
    /* Custom transitions */
    .transition-transform-custom {
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Card hover effects */
    .card-hover {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card-hover:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
</style>
@endsection
