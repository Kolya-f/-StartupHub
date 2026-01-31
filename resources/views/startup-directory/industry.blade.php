@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-12">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white mb-6">
                    <i class="fas fa-filter mr-2"></i> Filtered by Industry
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                    {{ ucfirst($currentIndustry) }} Startups
                </h1>
                <p class="text-xl text-white/90 mb-6">
                    Explore innovative startups in the {{ strtolower($currentIndustry) }} industry
                </p>
                <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white">
                    <i class="fas fa-building mr-2"></i> {{ count($startups) }} companies
                </div>
            </div>
        </div>
    </div>

    <!-- Industry Stats -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="card p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-r from-blue-100 to-blue-50 flex items-center justify-center mr-4">
                    <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">
                        ${{ number_format(array_sum(array_map(function($s) { 
                            return floatval(str_replace(['$', 'B', 'M'], '', $s['valuation'])); 
                        }, $startups)), 1) }}B+
                    </div>
                    <div class="text-gray-600">Total Valuation</div>
                </div>
            </div>
        </div>
        
        <div class="card p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-r from-green-100 to-green-50 flex items-center justify-center mr-4">
                    <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">
                        ${{ number_format(array_sum(array_map(function($s) { 
                            return floatval(str_replace(['$', 'B', 'M'], '', $s['total_funding'])); 
                        }, $startups)), 1) }}B+
                    </div>
                    <div class="text-gray-600">Total Funding</div>
                </div>
            </div>
        </div>
        
        <div class="card p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-r from-purple-100 to-purple-50 flex items-center justify-center mr-4">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">
                        {{ array_sum(array_map(function($s) { 
                            return intval(str_replace(['+', ','], '', $s['employees'])); 
                        }, $startups)) }}+
                    </div>
                    <div class="text-gray-600">Total Employees</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Industry Description -->
    <div class="card p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">About {{ ucfirst($currentIndustry) }} Industry</h2>
        <div class="prose max-w-none text-gray-700">
            @if($currentIndustry === 'Fintech')
            <p>The fintech industry encompasses companies that use technology to enhance or automate financial services and processes. From mobile payments and cryptocurrency to investment apps and digital banking, fintech startups are revolutionizing how we handle money.</p>
            <p>Key trends include embedded finance, open banking, blockchain technology, and AI-driven financial services. The industry has seen explosive growth, with global fintech investment reaching over $210 billion in 2021.</p>
            @elseif($currentIndustry === 'Artificial Intelligence')
            <p>Artificial Intelligence startups are developing technologies that enable machines to perform tasks that typically require human intelligence. This includes machine learning, natural language processing, computer vision, and robotics.</p>
            <p>The AI market is projected to grow to over $1.5 trillion by 2030, with applications across healthcare, finance, automotive, retail, and more. Key areas of innovation include generative AI, autonomous systems, and AI infrastructure.</p>
            @elseif($currentIndustry === 'SaaS')
            <p>Software as a Service (SaaS) companies deliver applications over the internet, eliminating the need for local installation and maintenance. The SaaS model has transformed business software, making it more accessible and affordable.</p>
            <p>The global SaaS market is expected to reach $700 billion by 2025, driven by cloud adoption, remote work trends, and digital transformation initiatives across industries.</p>
            @else
            <p>The {{ strtolower($currentIndustry) }} industry represents innovative companies developing new technologies and business models to solve important challenges and create value in this sector.</p>
            <p>Startups in this space are driving innovation through technology adoption, process optimization, and creating new market opportunities.</p>
            @endif
        </div>
    </div>

    <!-- Startups Grid -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ count($startups) }} {{ ucfirst($currentIndustry) }} Startups
                </h2>
                <p class="text-gray-600">Showing all companies in this industry</p>
            </div>
            
            <!-- Sort -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Sort by:</span>
                <select class="bg-gray-100 border-0 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Valuation (High to Low)</option>
                    <option>Funding (High to Low)</option>
                    <option>Year Founded (Newest)</option>
                    <option>Alphabetical</option>
                </select>
            </div>
        </div>
        
        @if(count($startups) > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($startups as $startup)
            <div class="card hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center">
                                @if($startup['logo'])
                                <img src="{{ $startup['logo'] }}" alt="{{ $startup['name'] }}" 
                                     class="w-8 h-8 object-contain">
                                @else
                                <i class="fas fa-rocket text-gray-400"></i>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $startup['name'] }}</h3>
                                <span class="text-xs text-gray-500">{{ $startup['location'] }}</span>
                            </div>
                        </div>
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                            {{ $startup['stage'] }}
                        </span>
                    </div>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $startup['description'] }}</p>
                    
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div class="text-center">
                            <div class="text-sm font-bold text-gray-900">{{ $startup['year_founded'] }}</div>
                            <div class="text-xs text-gray-500">Founded</div>
                        </div>
                        <div class="text-center">
                            <div class="text-sm font-bold text-gray-900">{{ $startup['total_funding'] }}</div>
                            <div class="text-xs text-gray-500">Funding</div>
                        </div>
                        <div class="text-center">
                            <div class="text-sm font-bold text-gray-900">{{ $startup['valuation'] }}</div>
                            <div class="text-xs text-gray-500">Valuation</div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach(array_slice($startup['tags'] ?? [], 0, 3) as $tag)
                        <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>
                    
                    <a href="{{ route('startup-directory.show', $startup['slug']) }}" 
                       class="block w-full text-center px-4 py-2 bg-gray-50 text-gray-700 rounded-xl font-medium hover:bg-gray-100 transition-colors duration-300">
                        View Details <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="card p-12 text-center">
            <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center">
                <i class="fas fa-search text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">No startups found</h3>
            <p class="text-gray-600 mb-6">We don't have any startups in the {{ strtolower($currentIndustry) }} category yet.</p>
            <a href="{{ route('startup-directory.index') }}" 
               class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-medium hover:shadow-lg transition-all duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Back to Directory
            </a>
        </div>
        @endif
    </div>

    <!-- Browse Other Industries -->
    <div class="card p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse Other Industries</h2>
        <div class="grid md:grid-cols-4 gap-4">
            @foreach($industries as $industry)
            @if($industry['name'] !== $currentIndustry && $industry['name'] !== 'All')
            <a href="{{ route('startup-directory.industry', strtolower($industry['name'])) }}" 
               class="p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-300 text-center group">
                <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-r from-blue-100 to-purple-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-industry text-blue-600"></i>
                </div>
                <div class="font-medium text-gray-900 mb-1">{{ $industry['name'] }}</div>
                <div class="text-sm text-gray-600">{{ $industry['count'] }} startups</div>
            </a>
            @endif
            @endforeach
        </div>
    </div>
</div>
@endSection
