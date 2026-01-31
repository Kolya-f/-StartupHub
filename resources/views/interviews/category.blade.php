@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Category Header -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        @php
            $categoryColors = [
                'tech founders' => 'from-blue-500 to-cyan-500',
                'visionaries' => 'from-red-500 to-orange-500',
                'female founders' => 'from-pink-500 to-rose-500',
                'comeback stories' => 'from-green-500 to-emerald-500',
                'social impact' => 'from-yellow-500 to-amber-500',
                'global entrepreneurs' => 'from-orange-500 to-red-500'
            ];
            $color = $categoryColors[strtolower($currentCategory)] ?? 'from-indigo-600 to-purple-500';
        @endphp
        
        <div class="absolute inset-0 bg-gradient-to-r {{ $color }}"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-16 text-center">
            <div class="max-w-3xl mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-user-tie text-3xl text-white"></i>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 capitalize">
                    {{ $currentCategory }} <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Interviews</span>
                </h1>
                <p class="text-xl text-white/90 mb-6">
                    Exclusive conversations with {{ strtolower($currentCategory) }}. Learn from their journeys and insights.
                </p>
                <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2">
                    <i class="fas fa-play-circle text-white/80 mr-2"></i>
                    <span class="text-white font-semibold">{{ count($interviews) }} Interviews</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Navigation -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
            <a href="{{ $cat['name'] == 'All' ? route('founder-interviews.index') : route('founder-interviews.category', strtolower($cat['name'])) }}"
               class="px-5 py-2.5 rounded-xl font-medium transition-all duration-300 {{ strtolower($cat['name']) == strtolower($currentCategory) ? 'bg-indigo-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fas fa-user-tie mr-2"></i> {{ $cat['name'] }}
                <span class="ml-2 text-xs opacity-75">{{ $cat['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Interviews Grid -->
    @if(count($interviews) > 0)
    <div class="mb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($interviews as $interview)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $interview['thumbnail'] }}" alt="{{ $interview['title'] }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Play Button -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-600 to-purple-500 flex items-center justify-center text-white">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Category -->
                    <div class="absolute top-4 left-4">
                        <span class="{{ $interview['category_color'] }} text-white px-3 py-1 rounded-full text-xs font-bold">
                            {{ $interview['category'] }}
                        </span>
                    </div>
                    
                    <!-- Duration -->
                    <div class="absolute bottom-4 right-4">
                        <div class="bg-black/60 backdrop-blur-sm text-white px-2 py-1 rounded text-xs">
                            {{ $interview['duration'] }}
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm text-gray-500">{{ $interview['published_date'] }}</span>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-eye mr-1"></i> {{ $interview['views'] }}
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors duration-300 line-clamp-2">
                        {{ $interview['title'] }}
                    </h3>
                    <p class="text-gray-600 mb-6 line-clamp-2">{{ $interview['excerpt'] }}</p>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold mr-3">
                                {{ $interview['interviewee']['avatar'] }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">{{ $interview['interviewee']['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $interview['interviewee']['company'] }}</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors duration-300 group">
                                <i class="far fa-heart text-gray-500 group-hover:text-red-500"></i>
                            </button>
                            <a href="{{ route('founder-interviews.show', $interview['slug']) }}" 
                               class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center hover:bg-indigo-200 transition-colors duration-300">
                                <i class="fas fa-play text-indigo-600 text-sm"></i>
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
            <i class="fas fa-user-tie text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-4">No Interviews Found</h3>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
            We don't have any interviews in the "{{ $currentCategory }}" category yet. Check back soon or browse other categories.
        </p>
        <a href="{{ route('founder-interviews.index') }}" 
           class="inline-flex items-center px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition-colors duration-300">
            <i class="fas fa-arrow-left mr-2"></i> Back to All Interviews
        </a>
    </div>
    @endif

    <!-- Back to All Interviews -->
    <div class="text-center mb-12">
        <a href="{{ route('founder-interviews.index') }}" 
           class="inline-flex items-center px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition-colors duration-300">
            <i class="fas fa-arrow-left mr-2"></i> View All Interviews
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
</style>
@endsection
