@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('podcasts.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Podcasts
        </a>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">All Episodes</h1>
        <p class="text-gray-600">Browse our complete podcast library</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($allPodcasts as $podcast)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="{{ $podcast['category_color'] }} text-white px-3 py-1 rounded-full text-sm font-bold mb-2 inline-block">
                            {{ $podcast['category'] }}
                        </span>
                    </div>
                </div>
                
                <h3 class="text-lg font-bold text-gray-900 mb-3">{{ $podcast['title'] }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ $podcast['excerpt'] }}</p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="text-sm text-gray-500">{{ $podcast['duration'] }}</div>
                    <div class="text-sm font-semibold text-purple-600">{{ number_format($podcast['listens']) }} listens</div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                            {{ $podcast['guest']['avatar'] }}
                        </div>
                        <div class="text-sm text-gray-600">{{ $podcast['guest']['name'] }}</div>
                    </div>
                    <a href="{{ route('podcasts.show', $podcast['slug']) }}" 
                       class="px-3 py-1 bg-purple-100 text-purple-600 text-sm rounded-lg hover:bg-purple-200">
                        Play
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
