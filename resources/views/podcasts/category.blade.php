@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Category Header -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        @php
            $categoryColors = [
                'founder stories' => 'from-purple-500 to-pink-500',
                'funding' => 'from-green-500 to-emerald-500',
                'product' => 'from-blue-500 to-cyan-500',
                'team' => 'from-yellow-500 to-orange-500',
                'growth' => 'from-red-500 to-pink-500',
                'technology' => 'from-indigo-500 to-blue-500',
                'marketing' => 'from-pink-500 to-rose-500'
            ];
            $color = $categoryColors[strtolower($currentCategory)] ?? 'from-purple-600 to-pink-500';
        @endphp
        
        <div class="absolute inset-0 bg-gradient-to-r {{ $color }}"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1478737270239-2f02b77fc618?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-16 text-center">
            <div class="max-w-3xl mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-microphone-alt text-3xl text-white"></i>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 capitalize">
                    {{ $currentCategory }} <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Podcasts</span>
                </h1>
                <p class="text-xl text-white/90 mb-6">
                    Listen to conversations about {{ strtolower($currentCategory) }} with successful founders and industry experts.
                </p>
                <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2">
                    <i class="fas fa-headphones text-white/80 mr-2"></i>
                    <span class="text-white font-semibold">{{ count($podcasts) }} Episodes</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Navigation -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
            <a href="{{ $cat['name'] == 'All' ? route('podcasts.index') : route('podcasts.category', strtolower($cat['name'])) }}"
               class="px-5 py-2.5 rounded-xl font-medium transition-all duration-300 {{ strtolower($cat['name']) == strtolower($currentCategory) ? 'bg-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fas fa-microphone-alt mr-2"></i> {{ $cat['name'] }}
                <span class="ml-2 text-xs opacity-75">{{ $cat['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Podcasts Grid -->
    @if(count($podcasts) > 0)
    <div class="mb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($podcasts as $podcast)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <span class="{{ $podcast['category_color'] }} text-white px-3 py-1 rounded-full text-xs font-bold mb-3 inline-block">
                                {{ $podcast['category'] }}
                            </span>
                            <div class="text-sm text-gray-500">{{ $podcast['episode'] }}</div>
                        </div>
                        <button class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 flex items-center justify-center group-hover:from-purple-200 group-hover:to-pink-200 transition-all duration-300">
                            <i class="fas fa-play text-purple-600"></i>
                        </button>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                        {{ $podcast['title'] }}
                    </h3>
                    <p class="text-gray-600 mb-6 line-clamp-3">{{ $podcast['description'] }}</p>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                                {{ $podcast['host']['avatar'] }}
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Host</div>
                                <div class="text-sm font-semibold text-gray-900">{{ $podcast['host']['name'] }}</div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                                {{ $podcast['guest']['avatar'] }}
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Guest</div>
                                <div class="text-sm font-semibold text-gray-900">{{ $podcast['guest']['name'] }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span class="flex items-center">
                                <i class="far fa-clock mr-1"></i> {{ $podcast['duration'] }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-headphones mr-1"></i> {{ $podcast['listens'] }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors duration-300 group">
                                <i class="far fa-heart text-gray-500 group-hover:text-red-500"></i>
                            </button>
                            <a href="{{ route('podcasts.show', $podcast['slug']) }}" 
                               class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center hover:bg-purple-200 transition-colors duration-300">
                                <i class="fas fa-arrow-right text-purple-600"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <!-- Empty State -->
    <div class="card p-12 text-center">
        <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center">
            <i class="fas fa-microphone-alt text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-4">No Podcasts Found</h3>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
            We don't have any podcasts in the "{{ $currentCategory }}" category yet. Check back soon or browse other categories.
        </p>
        <a href="{{ route('podcasts.index') }}" 
           class="inline-flex items-center px-6 py-3 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700 transition-colors duration-300">
            <i class="fas fa-arrow-left mr-2"></i> Back to All Podcasts
        </a>
    </div>
    @endif

    <!-- Back to All Podcasts -->
    <div class="text-center mb-12">
        <a href="{{ route('podcasts.index') }}" 
           class="inline-flex items-center px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition-colors duration-300">
            <i class="fas fa-arrow-left mr-2"></i> View All Podcasts
        </a>
    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
