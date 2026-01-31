@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-900 to-purple-900 text-white py-16 md:py-24">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Founder Interviews</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">
                    Exclusive conversations with the world's most successful entrepreneurs. 
                    Learn from their journeys, failures, and breakthrough moments.
                </p>
                <div class="flex flex-wrap gap-4">
                    <span class="bg-white/20 px-4 py-2 rounded-full text-sm">45+ Video Interviews</span>
                    <span class="bg-white/20 px-4 py-2 rounded-full text-sm">60+ Transcripts</span>
                    <span class="bg-white/20 px-4 py-2 rounded-full text-sm">2M+ Views</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Interviews -->
    <div class="container mx-auto px-4 py-12">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Featured Interviews</h2>
            <a href="#all-interviews" class="text-primary-600 font-semibold hover:text-primary-700">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            @foreach($featuredInterviews as $interview)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ $interview['image'] }}" alt="{{ $interview['title'] }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 text-gray-900 px-3 py-1 rounded-full text-sm font-bold">
                            {{ $interview['category'] }}
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <div class="text-white">
                            <div class="text-xs opacity-80">Duration</div>
                            <div class="text-lg font-bold">{{ $interview['duration'] }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mr-4">
                                <span class="text-primary-700 font-bold">{{ $interview['initials'] }}</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $interview['name'] }}</h3>
                                <p class="text-sm text-gray-600">{{ $interview['position'] }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Interviewed by</div>
                            <div class="font-medium text-gray-900">{{ $interview['interviewer_name'] }}</div>
                        </div>
                    </div>
                    
                    <h4 class="text-xl font-bold text-gray-900 mb-3">{{ $interview['title'] }}</h4>
                    <p class="text-gray-600 mb-6">{{ $interview['description'] }}</p>
                    
                    <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                        <div class="flex items-center space-x-6 text-sm text-gray-500">
                            <div class="flex items-center">
                                <i class="fas fa-eye mr-2"></i>
                                {{ $interview['views'] }}
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-heart mr-2"></i>
                                {{ $interview['likes'] }}
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-comment mr-2"></i>
                                {{ $interview['comments'] }}
                            </div>
                        </div>
                        <a href="{{ route('founder-interviews.show', $interview['slug']) }}" 
                           class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 transition-colors">
                            Watch Interview
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Trending Now -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Trending Now</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($trendingInterviews as $interview)
                <div class="bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-lg transition-shadow">
                    <div class="relative h-48">
                        <img src="{{ $interview['image'] }}" alt="{{ $interview['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-900 font-bold">
                                {{ $interview['trending_rank'] }}
                            </div>
                        </div>
                        <div class="absolute bottom-3 left-3">
                            <span class="bg-white/90 text-gray-900 px-2 py-1 rounded text-xs font-bold">
                                {{ $interview['category'] }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="font-bold text-gray-900 mb-2 line-clamp-2">{{ $interview['title'] }}</h4>
                        <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $interview['full_description'] }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-2">
                                    <span class="text-sm font-bold text-gray-700">{{ $interview['initials'] }}</span>
                                </div>
                                <span class="text-sm text-gray-700">{{ $interview['name'] }}</span>
                            </div>
                            <div class="text-sm text-gray-500">{{ $interview['duration'] }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- All Interviews -->
        <div id="all-interviews" class="mb-16">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-gray-900">All Interviews</h2>
                
                <!-- Category Filter -->
                <div class="flex space-x-2 overflow-x-auto pb-2">
                    @foreach($categories as $cat)
                    <a href="{{ $cat['slug'] === 'all' ? '#' : route('founder-interviews.category', $cat['slug']) }}" 
                       class="px-4 py-2 rounded-full whitespace-nowrap {{ $cat['slug'] === 'all' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $cat['name'] }} ({{ $cat['count'] }})
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($allInterviews as $interview)
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden group hover:border-primary-300 transition-colors">
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">
                                {{ $interview['category'] }}
                            </span>
                            <div class="text-sm text-gray-500">{{ $interview['duration'] }}</div>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-primary-600">
                            <a href="{{ route('founder-interviews.show', $interview['slug']) }}">
                                {{ $interview['title'] }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $interview['full_description'] }}</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="font-bold text-gray-700">{{ $interview['initials'] }}</span>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $interview['name'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $interview['company'] }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">{{ $interview['date'] }}</div>
                                <div class="text-xs text-gray-400">{{ $interview['views'] }} views</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Different Formats -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Different Interview Formats</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($formats as $format)
                <div class="bg-white rounded-xl p-6 text-center shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas {{ $format['icon'] }} text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $format['name'] }}</h3>
                    <div class="text-3xl font-bold text-primary-600 mb-2">{{ $format['count'] }}</div>
                    <p class="text-gray-600">{{ $format['description'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Newsletter -->
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl p-8 md:p-12 text-center text-white">
            <div class="max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold mb-4">Get Exclusive Access</h2>
                <p class="text-xl mb-6 opacity-90">
                    Subscribe to get early access to new interviews, behind-the-scenes content, and Q&A sessions with founders.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                    <input type="email" placeholder="Your email address" 
                           class="flex-1 px-4 py-3 rounded-lg text-gray-900 placeholder-gray-500">
                    <button class="bg-white text-primary-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition-colors">
                        Subscribe
                    </button>
                </div>
                <p class="text-sm opacity-80 mt-4">
                    First access to new interviews • Founder Q&As • No spam
                </p>
            </div>
        </div>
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
