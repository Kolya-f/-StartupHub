@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-gray-50 to-white min-h-screen">
    <!-- Category Header -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-900 via-primary-800 to-secondary-900 text-white">
        <div class="absolute inset-0">
            <div class="absolute top-0 left-0 w-96 h-96 bg-primary-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-secondary-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <nav class="flex justify-center mb-8" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-white/80 hover:text-white">
                                <i class="fas fa-home mr-2"></i>
                                Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-white/40 mx-2"></i>
                                <a href="{{ route('articles.index') }}" class="ml-1 text-sm font-medium text-white/80 hover:text-white md:ml-2">
                                    Articles
                                </a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-white/40 mx-2"></i>
                                <span class="ml-1 text-sm font-medium text-white md:ml-2">
                                    {{ $currentCategory }}
                                </span>
                            </div>
                        </li>
                    </ol>
                </nav>
                
                <h1 class="text-5xl lg:text-6xl font-bold mb-6 tracking-tight">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 via-white to-cyan-400">
                        {{ $currentCategory }}
                    </span>
                </h1>
                
                <p class="text-xl text-primary-100 max-w-3xl mx-auto mb-10">
                    Explore our collection of {{ strtolower($currentCategory) }} articles, guides, and insights for startup founders
                </p>
                
                <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-2xl px-6 py-3">
                    <i class="fas fa-book-open mr-3 text-yellow-400"></i>
                    <span class="font-semibold">{{ count($articles) }} Articles Available</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <!-- Category Navigation -->
        <div class="mb-12">
            <div class="flex flex-wrap gap-3 mb-8">
                <a href="{{ route('articles.index') }}" 
                   class="group px-6 py-3 bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-bold rounded-xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <i class="fas fa-layer-group mr-2"></i>
                    All Articles
                </a>
                @foreach($categories as $category)
                @php
                    $isActive = strtolower($currentCategory) === strtolower($category['name']);
                    $route = isset($category['route']) ? route($category['route'], $category['param'] ?? '') : route('articles.category', strtolower($category['name']));
                @endphp
                <a href="{{ $route }}" 
                   class="group px-6 py-3 rounded-xl font-medium transition-all duration-300 transform hover:-translate-y-1 {{ $isActive ? 'bg-white shadow-lg border-2 border-primary-500 text-primary-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 hover:text-gray-900' }}">
                    {{ $category['name'] }}
                    <span class="ml-2 bg-gray-200 group-hover:bg-gray-300 text-gray-700 text-xs px-2 py-1 rounded-full">
                        {{ $category['count'] }}
                    </span>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Articles Grid -->
        @if(count($articles) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 card-hover">
                <!-- Article Image -->
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $article['image'] }}" 
                         alt="{{ $article['title'] }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="{{ $article['category_color'] ?? 'bg-primary-500' }} text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                            {{ $article['category'] }}
                        </span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span class="bg-black/50 text-white text-xs px-2 py-1 rounded">
                            {{ $article['read_time'] }}
                        </span>
                    </div>
                </div>
                
                <!-- Article Content -->
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary-100 to-secondary-100 flex items-center justify-center text-primary-600 font-bold text-sm mr-3">
                                {{ substr($article['author']['name'], 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $article['author']['name'] }}</div>
                                <div class="text-gray-500 text-sm">{{ $article['published_date'] }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary-600 transition-colors">
                        <a href="{{ route('articles.show', $article['slug']) }}">
                            {{ $article['title'] }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $article['excerpt'] }}</p>
                    
                    <!-- Stats -->
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
                        <div class="flex items-center space-x-4">
                            <span class="flex items-center">
                                <i class="far fa-eye mr-1"></i>
                                {{ $article['views'] ?? '1.2k' }}
                            </span>
                            <span class="flex items-center">
                                <i class="far fa-thumbs-up mr-1"></i>
                                {{ $article['likes'] ?? '0' }}
                            </span>
                        </div>
                        <span class="flex items-center">
                            <i class="far fa-comment mr-1"></i>
                            {{ $article['comments'] ?? '0' }}
                        </span>
                    </div>
                    
                    <!-- Read more button -->
                    <a href="{{ route('articles.show', $article['slug']) }}" 
                       class="w-full inline-flex items-center justify-center bg-gradient-to-r from-primary-50 to-secondary-50 text-primary-600 hover:text-primary-800 font-medium py-3 rounded-xl group/link transition-all duration-300 hover:from-primary-100 hover:to-secondary-100">
                        Read Full Article
                        <i class="fas fa-arrow-right ml-2 group-hover/link:translate-x-2 transition-transform"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-20">
            <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                <i class="fas fa-search text-5xl text-gray-400"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">No Articles Found</h3>
            <p class="text-gray-600 max-w-md mx-auto mb-8">
                We don't have any articles in this category yet. Check back soon or explore other categories.
            </p>
            <a href="{{ route('articles.index') }}" 
               class="inline-flex items-center bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-bold px-8 py-3 rounded-xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <i class="fas fa-arrow-left mr-3"></i>
                Back to All Articles
            </a>
        </div>
        @endif

        <!-- Newsletter CTA -->
        @if(count($articles) > 0)
        <div class="mt-20">
            <div class="relative bg-gradient-to-r from-primary-600 to-secondary-600 rounded-3xl overflow-hidden shadow-2xl">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-32 translate-x-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-24 -translate-x-24"></div>
                
                <div class="relative p-12 text-center text-white">
                    <h2 class="text-3xl font-bold mb-6">
                        Stay Updated with {{ $currentCategory }} Insights
                    </h2>
                    <p class="text-xl text-primary-100 mb-10 max-w-2xl mx-auto">
                        Get the latest {{ strtolower($currentCategory) }} articles and expert advice delivered to your inbox
                    </p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="max-w-xl mx-auto">
                        @csrf
                        <input type="hidden" name="category" value="{{ strtolower($currentCategory) }}">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <input type="email" 
                                   name="email"
                                   placeholder="Enter your email" 
                                   required
                                   class="flex-1 px-6 py-4 rounded-xl bg-white/10 border-2 border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white">
                            <button type="submit" 
                                    class="bg-white text-primary-600 font-bold px-8 py-4 rounded-xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                Subscribe
                            </button>
                        </div>
                        <p class="text-sm text-primary-200 mt-4">
                            Join thousands of founders getting weekly insights
                        </p>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .card-hover {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card-hover:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
    
    .breadcrumb-item {
        position: relative;
    }
    
    .breadcrumb-item:not(:last-child):after {
        content: '/';
        position: absolute;
        right: -12px;
        color: rgba(255, 255, 255, 0.4);
    }
</style>
@endsection
