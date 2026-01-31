@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Category Header -->
    <div class="bg-gradient-to-r from-blue-900 to-purple-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <!-- Breadcrumb -->
                <div class="flex items-center justify-center text-sm mb-6 opacity-80">
                    <a href="{{ route('founder-interviews.index') }}" class="hover:text-white/90">Interviews</a>
                    <i class="fas fa-chevron-right mx-2 text-xs"></i>
                    <span class="opacity-90">{{ $currentCategory['name'] ?? 'Category' }}</span>
                </div>
                
                <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $currentCategory['name'] ?? 'Category Interviews' }}</h1>
                <p class="text-xl opacity-90 max-w-2xl mx-auto">
                    Browse all founder interviews in the {{ $currentCategory['name'] ?? 'this' }} category.
                    Learn from successful entrepreneurs who share their journeys and insights.
                </p>
                
                <div class="mt-8">
                    <span class="bg-white/20 px-4 py-2 rounded-full">
                        {{ count($interviews) }} Interviews
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Interviews List -->
            <div class="lg:w-3/4">
                <!-- Category Filter -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">All Interviews</h2>
                        <div class="text-gray-600">
                            Showing {{ count($interviews) }} of {{ $currentCategory['count'] ?? count($interviews) }}
                        </div>
                    </div>
                    
                    <!-- Category Tabs -->
                    <div class="flex space-x-2 overflow-x-auto pb-4 mb-8">
                        @foreach($categories as $cat)
                        <a href="{{ route('founder-interviews.category', $cat['slug']) }}" 
                           class="px-4 py-2 rounded-full whitespace-nowrap {{ $currentCategory['slug'] === $cat['slug'] ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $cat['name'] }} ({{ $cat['count'] }})
                        </a>
                        @endforeach
                    </div>

                    <!-- Interviews Grid -->
                    @if(count($interviews) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($interviews as $interview)
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden group hover:border-primary-300 transition-all hover:shadow-lg">
                            <div class="relative h-48 overflow-hidden">
                                <img src="{{ $interview['image'] }}" alt="{{ $interview['title'] }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-3 left-3">
                                    <span class="bg-white/90 text-gray-900 px-3 py-1 rounded-full text-sm font-bold">
                                        {{ $interview['category'] }}
                                    </span>
                                </div>
                                <div class="absolute bottom-3 right-3">
                                    <span class="bg-black/70 text-white px-2 py-1 rounded text-sm">
                                        {{ $interview['duration'] }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="p-5">
                                <div class="flex items-center mb-3">
                                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="font-bold text-gray-700">{{ $interview['initials'] }}</span>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900">{{ $interview['name'] }}</div>
                                        <div class="text-sm text-gray-600">{{ $interview['company'] }}</div>
                                    </div>
                                </div>
                                
                                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-primary-600">
                                    <a href="{{ route('founder-interviews.show', $interview['slug']) }}">
                                        {{ $interview['title'] }}
                                    </a>
                                </h3>
                                
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $interview['full_description'] }}</p>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="text-sm text-gray-500">
                                        {{ $interview['date'] }}
                                    </div>
                                    <div class="flex items-center space-x-3 text-sm text-gray-500">
                                        <span class="flex items-center">
                                            <i class="fas fa-eye mr-1"></i> {{ $interview['views'] }}
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-heart mr-1"></i> {{ $interview['likes'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <!-- Empty State -->
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-search text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">No Interviews Found</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">
                            There are no interviews in the {{ $currentCategory['name'] ?? 'selected' }} category yet.
                            Check back soon or browse other categories.
                        </p>
                        <a href="{{ route('founder-interviews.index') }}" 
                           class="inline-flex items-center bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700">
                            <i class="fas fa-arrow-left mr-2"></i> Back to All Interviews
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Right Column - Sidebar -->
            <div class="lg:w-1/4">
                <!-- Category Stats -->
                <div class="bg-white rounded-xl p-6 shadow-sm mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Category Overview</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Total Interviews</span>
                            <span class="font-bold text-primary-600">{{ count($interviews) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Total Views</span>
                            <span class="font-bold text-gray-900">4.5M+</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Average Duration</span>
                            <span class="font-bold text-gray-900">65:22</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Engagement Rate</span>
                            <span class="font-bold text-green-600">94%</span>
                        </div>
                    </div>
                </div>
                
                <!-- Popular in Category -->
                <div class="bg-white rounded-xl p-6 shadow-sm mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Most Popular</h3>
                    <div class="space-y-4">
                        @php
                            $popular = collect($interviews)->sortByDesc('views')->take(3);
                        @endphp
                        @foreach($popular as $interview)
                        <a href="{{ route('founder-interviews.show', $interview['slug']) }}" 
                           class="block group">
                            <div class="flex items-center">
                                <div class="w-12 h-12 flex-shrink-0 rounded-lg overflow-hidden mr-4">
                                    <img src="{{ $interview['image'] }}" alt="{{ $interview['title'] }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 group-hover:text-primary-600 text-sm line-clamp-1">
                                        {{ $interview['title'] }}
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $interview['views'] }} views
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                
                <!-- Browse Other Categories -->
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Other Categories</h3>
                    <div class="space-y-3">
                        @foreach($categories as $cat)
                        @if($cat['slug'] !== $currentCategory['slug'] && $cat['slug'] !== 'all')
                        <a href="{{ route('founder-interviews.category', $cat['slug']) }}" 
                           class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="font-medium text-gray-700">{{ $cat['name'] }}</div>
                            <div class="text-sm text-gray-500">{{ $cat['count'] }}</div>
                        </a>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
