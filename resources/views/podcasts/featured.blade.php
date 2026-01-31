@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('podcasts.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Podcasts
        </a>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Featured Episodes</h1>
        <p class="text-gray-600">Editor's picks • Must-listen conversations</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($featuredPodcasts as $podcast)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <span class="{{ $podcast['category_color'] }} text-white px-3 py-1 rounded-full text-sm font-bold">
                        {{ $podcast['category'] }}
                    </span>
                    <span class="text-yellow-500">
                        <i class="fas fa-star"></i>
                    </span>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $podcast['title'] }}</h3>
                <p class="text-gray-600 mb-4">{{ $podcast['description'] }}</p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="text-sm text-gray-500">{{ $podcast['duration'] }}</div>
                    <div class="text-sm font-semibold text-purple-600">{{ $podcast['listens'] }} listens</div>
                </div>
                
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold mr-3">
                        {{ $podcast['guest']['avatar'] }}
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Guest</div>
                        <div class="font-semibold">{{ $podcast['guest']['name'] }}</div>
                    </div>
                </div>
                
                <a href="{{ route('podcasts.show', $podcast['slug']) }}" 
                   class="block w-full py-2 bg-purple-600 text-white text-center rounded-lg hover:bg-purple-700 transition-colors">
                    <i class="fas fa-play mr-2"></i> Listen Now
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
