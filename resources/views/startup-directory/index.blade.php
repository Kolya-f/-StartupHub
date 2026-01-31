@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-2xl mb-8 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-100">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 via-transparent to-green-500/5"></div>
        
        <div class="relative px-8 py-12">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
                    <!-- Left Content -->
                    <div class="flex-1">
                        <div class="inline-flex items-center px-4 py-2 bg-white rounded-full text-sm mb-6 shadow-sm border border-emerald-200">
                            <i class="fas fa-rocket mr-2 text-emerald-600"></i> <span class="text-emerald-700 font-medium">Startup Directory</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4 leading-tight">
                            Discover <span class="gradient-text">Innovative Startups</span>
                        </h1>
                        <p class="text-xl text-slate-600 mb-8 max-w-2xl leading-relaxed">
                            Explore thousands of startups across industries, stages, and locations. Track funding, growth, and market trends in real-time.
                        </p>
                        
                        <!-- Stats -->
                        <div class="flex flex-wrap gap-8 mb-8">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-slate-900 mb-1">2,500+</div>
                                <div class="text-emerald-600 text-sm font-medium">Startups</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-slate-900 mb-1">$500B+</div>
                                <div class="text-emerald-600 text-sm font-medium">Total Valuation</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-slate-900 mb-1">150+</div>
                                <div class="text-emerald-600 text-sm font-medium">Countries</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-slate-900 mb-1">150+</div>
                                <div class="text-emerald-600 text-sm font-medium">Unicorns</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Content - Search -->
                    <div class="w-full lg:w-1/3">
                        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                                <i class="fas fa-search text-emerald-500"></i> Find Startups
                            </h3>
                            
                            <!-- Search Bar -->
                            <div class="relative mb-4">
                                <input type="text" 
                                       placeholder="Search startups, industries, locations..." 
                                       class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                            </div>
                            
                            <!-- Quick Filters -->
                            <div class="space-y-3">
                                <select class="w-full bg-slate-50 border border-slate-300 rounded-xl text-slate-900 px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300">
                                    <option value="" class="bg-white">All Industries</option>
                                    @foreach($industries as $industry)
                                    <option value="{{ $industry['value'] }}" class="bg-white">{{ $industry['name'] }} ({{ $industry['count'] }})</option>
                                    @endforeach
                                </select>
                                
                                <select class="w-full bg-slate-50 border border-slate-300 rounded-xl text-slate-900 px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300">
                                    <option value="" class="bg-white">All Stages</option>
                                    @foreach($stages as $stage)
                                    <option value="{{ $stage['value'] }}" class="bg-white">{{ $stage['name'] }} ({{ $stage['count'] }})</option>
                                    @endforeach
                                </select>
                                
                                <select class="w-full bg-slate-50 border border-slate-300 rounded-xl text-slate-900 px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300">
                                    <option value="" class="bg-white">All Locations</option>
                                    @foreach($locations as $location)
                                    <option value="{{ $location['value'] }}" class="bg-white">{{ $location['name'] }} ({{ $location['count'] }})</option>
                                    @endforeach
                                </select>
                                
                                <button class="w-full btn-gradient font-semibold py-3 rounded-xl transition-all duration-300">
                                    Apply Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 mb-8 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Filter Tabs -->
            <div class="flex flex-wrap gap-2">
                <button class="px-4 py-2.5 btn-gradient text-white rounded-lg font-medium text-sm shadow-md">
                    All Startups
                </button>
                <button class="px-4 py-2.5 bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 rounded-lg font-medium text-sm transition-colors duration-200">
                    Trending
                </button>
                <button class="px-4 py-2.5 bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 rounded-lg font-medium text-sm transition-colors duration-200">
                    Recently Added
                </button>
                <button class="px-4 py-2.5 bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 rounded-lg font-medium text-sm transition-colors duration-200">
                    Unicorns
                </button>
                <button class="px-4 py-2.5 bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 rounded-lg font-medium text-sm transition-colors duration-200">
                    Exited
                </button>
            </div>
            
            <!-- Sort and View -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-slate-600 text-sm">Sort by:</span>
                    <select class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all duration-300">
                        <option class="bg-white">Valuation (High to Low)</option>
                        <option class="bg-white">Funding (High to Low)</option>
                        <option class="bg-white">Recently Added</option>
                        <option class="bg-white">Alphabetical</option>
                    </select>
                </div>
                
                <div class="flex items-center gap-1 bg-slate-100 rounded-lg p-1">
                    <button class="p-2 text-slate-600 hover:text-emerald-600 hover:bg-white rounded transition-colors duration-200">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button class="p-2 text-slate-600 hover:text-emerald-600 hover:bg-white rounded transition-colors duration-200">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Active Filters -->
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="text-sm text-slate-500">Active filters:</span>
            <span class="px-3 py-1.5 bg-emerald-50 text-emerald-700 rounded-full text-sm flex items-center gap-2 border border-emerald-200">
                Fintech (4)
                <button class="text-emerald-600 hover:text-emerald-800">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </span>
            <span class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-full text-sm flex items-center gap-2 border border-blue-200">
                Series D+ (3)
                <button class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </span>
            <button class="text-sm text-slate-500 hover:text-slate-700 transition-colors duration-200">
                Clear all
            </button>
        </div>
    </div>

    <!-- Featured Startups -->
    @if(count($featuredStartups) > 0)
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Featured Startups</h2>
                <p class="text-slate-600">Handpicked startups making waves in their industries</p>
            </div>
            <a href="#" class="text-emerald-600 font-medium hover:text-emerald-700 transition-colors duration-200 flex items-center gap-1 group">
                View all <i class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform duration-200"></i>
            </a>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredStartups as $startup)
            <a href="{{ route('startup-directory.show', $startup['slug']) }}" class="group">
                <div class="card overflow-hidden hover:shadow-xl transition-all duration-300">
                    <!-- Company Header -->
                    <div class="relative h-40 bg-gradient-to-br from-emerald-500 to-green-600">
                        @if($startup['cover_image'])
                        <img src="{{ $startup['cover_image'] }}" alt="{{ $startup['name'] }}" class="w-full h-full object-cover opacity-20">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 via-transparent to-transparent"></div>
                        <div class="absolute inset-0 flex items-center justify-center p-4">
                            <div class="w-16 h-16 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center p-3 border border-white/30">
                                @if($startup['logo'])
                                <img src="{{ $startup['logo'] }}" alt="{{ $startup['name'] }}" class="w-full h-full object-contain">
                                @else
                                <i class="fas fa-building text-2xl text-white"></i>
                                @endif
                            </div>
                        </div>
                        @if($startup['is_unicorn'])
                        <div class="absolute top-3 right-3">
                            <span class="px-2.5 py-1 bg-gradient-to-r from-amber-500 to-yellow-500 text-white text-xs font-bold rounded-full border border-amber-400 shadow-lg">
                                🦄 Unicorn
                            </span>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Company Info -->
                    <div class="p-5">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <h3 class="font-bold text-slate-900 text-lg mb-1">{{ $startup['name'] }}</h3>
                                <p class="text-slate-600 text-sm line-clamp-2 leading-relaxed">{{ $startup['short_description'] }}</p>
                            </div>
                        </div>
                        
                        <!-- Industry & Stage -->
                        <div class="flex items-center gap-2 mb-4">
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded text-xs font-medium">
                                {{ $startup['industry'] }}
                            </span>
                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded text-xs font-medium">
                                {{ $startup['stage'] }}
                            </span>
                        </div>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <div class="text-xs text-slate-500">Valuation</div>
                                <div class="font-bold text-slate-900">{{ $startup['valuation'] }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Funding</div>
                                <div class="font-bold text-slate-900">{{ $startup['total_funding'] }}</div>
                            </div>
                        </div>
                        
                        <!-- Location & Founded -->
                        <div class="flex items-center justify-between text-sm text-slate-600">
                            <div class="flex items-center gap-1.5">
                                <i class="fas fa-map-marker-alt text-xs text-slate-400"></i>
                                <span>{{ $startup['location'] }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fas fa-calendar text-xs text-slate-400"></i>
                                <span>{{ $startup['year_founded'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- All Startups -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-2">All Startups</h2>
                <p class="text-slate-600">Browse our complete directory of innovative companies</p>
            </div>
            <div class="text-sm text-slate-500">
                Showing {{ count($startups) }} of 2,500+ startups
            </div>
        </div>
        
        <!-- Startups Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($startups as $startup)
            <a href="{{ route('startup-directory.show', $startup['slug']) }}" class="group">
                <div class="card p-5 hover:border-emerald-300 transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <!-- Logo -->
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-emerald-50 to-green-50 flex items-center justify-center border border-emerald-100 group-hover:border-emerald-300 transition-colors duration-300">
                                @if($startup['logo'])
                                <img src="{{ $startup['logo'] }}" alt="{{ $startup['name'] }}" class="w-8 h-8 object-contain">
                                @else
                                <i class="fas fa-building text-emerald-500 group-hover:text-emerald-600 transition-colors duration-300"></i>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Company Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between mb-2">
                                <h3 class="font-bold text-slate-900 text-lg truncate">{{ $startup['name'] }}</h3>
                                @if($startup['is_unicorn'])
                                <span class="px-2 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded ml-2 border border-amber-200">
                                    🦄
                                </span>
                                @endif
                            </div>
                            
                            <p class="text-slate-600 text-sm mb-3 line-clamp-2 leading-relaxed">{{ $startup['short_description'] }}</p>
                            
                            <div class="flex items-center gap-2 mb-4">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded text-xs font-medium">
                                    {{ $startup['industry'] }}
                                </span>
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded text-xs font-medium">
                                    {{ $startup['stage'] }}
                                </span>
                            </div>
                            
                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <div class="text-xs text-slate-500">Founded</div>
                                    <div class="font-medium text-slate-900">{{ $startup['year_founded'] }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-slate-500">Funding</div>
                                    <div class="font-medium text-slate-900">{{ $startup['total_funding'] }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-slate-500">Valuation</div>
                                    <div class="font-medium text-slate-900">{{ $startup['valuation'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tags -->
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($startup['tags'] ?? [], 0, 3) as $tag)
                            <span class="px-2.5 py-1 bg-slate-50 text-slate-600 rounded text-xs border border-slate-200">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            <nav class="flex items-center gap-1">
                <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="w-10 h-10 flex items-center justify-center rounded-lg btn-gradient text-white font-medium shadow-md">
                    1
                </button>
                <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                    2
                </button>
                <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                    3
                </button>
                <span class="px-2 text-slate-400">...</span>
                <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                    25
                </button>
                <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </nav>
        </div>
    </div>

    <!-- Unicorns Section -->
    @if(count($unicorns) > 0)
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 mb-2">🦄 Unicorn Startups</h2>
                <p class="text-slate-600">Startups valued at $1B+</p>
            </div>
            <a href="#" class="text-emerald-600 font-medium hover:text-emerald-700 transition-colors duration-200 flex items-center gap-1 group">
                View all unicorns <i class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform duration-200"></i>
            </a>
        </div>
        
        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 rounded-2xl p-6 border border-amber-200">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach(array_slice($unicorns, 0, 4) as $unicorn)
                <a href="{{ route('startup-directory.show', $unicorn['slug']) }}" class="group">
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl p-4 border border-amber-200 hover:border-amber-300 hover:shadow-lg transition-all duration-300">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-100 to-yellow-100 flex items-center justify-center border border-amber-200">
                                @if($unicorn['logo'])
                                <img src="{{ $unicorn['logo'] }}" alt="{{ $unicorn['name'] }}" class="w-6 h-6 object-contain">
                                @else
                                <i class="fas fa-crown text-amber-500"></i>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900">{{ $unicorn['name'] }}</h3>
                                <div class="text-amber-600 font-bold text-sm">{{ $unicorn['valuation'] }}</div>
                            </div>
                        </div>
                        <div class="mt-3 text-xs text-slate-600">
                            {{ $unicorn['industry'] }} • {{ $unicorn['stage'] }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-emerald-50 to-green-50 rounded-2xl p-10 text-center border border-emerald-200 shadow-lg relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 via-transparent to-green-500/5"></div>
        <div class="relative max-w-2xl mx-auto">
            <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-r from-emerald-100 to-green-100 flex items-center justify-center border border-emerald-200">
                <i class="fas fa-rocket text-3xl text-emerald-600"></i>
            </div>
            <h2 class="text-3xl font-bold text-slate-900 mb-4">Want to add your startup?</h2>
            <p class="text-slate-600 mb-6 text-lg">Get discovered by investors, partners, and talent. Join thousands of startups in our directory.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="px-8 py-4 btn-gradient text-white font-bold rounded-xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                    Submit Your Startup
                </button>
                <button class="px-8 py-4 bg-white text-slate-700 font-bold rounded-xl border border-slate-300 hover:border-emerald-300 hover:bg-slate-50 transition-all duration-300">
                    Learn More
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Ensure text is visible */
.text-slate-900 {
    color: #0f172a;
}

.text-slate-700 {
    color: #334155;
}

.text-slate-600 {
    color: #475569;
}

.text-slate-500 {
    color: #64748b;
}

/* Card hover effects */
.card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}
</style>
@endpush
@endSection
