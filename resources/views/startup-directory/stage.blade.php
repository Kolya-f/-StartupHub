@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-emerald-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-12">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white mb-6">
                    <i class="fas fa-filter mr-2"></i> Filtered by Stage
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                    {{ ucwords(str_replace('-', ' ', $currentStage)) }} Startups
                </h1>
                <p class="text-xl text-white/90 mb-6">
                    Explore startups at the {{ str_replace('-', ' ', $currentStage) }} stage of growth
                </p>
                <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white">
                    <i class="fas fa-rocket mr-2"></i> {{ count($startups) }} companies
                </div>
            </div>
        </div>
    </div>

    <!-- Stage Description -->
    <div class="card p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">
            About {{ ucwords(str_replace('-', ' ', $currentStage)) }} Stage
        </h2>
        <div class="prose max-w-none text-gray-700">
            @if(in_array($currentStage, ['series-c', 'series-d+']))
            <p>Late-stage startups (Series C and beyond) have typically demonstrated strong product-market fit, significant revenue growth, and are focused on scaling operations, expanding into new markets, and potentially preparing for IPO or acquisition.</p>
            <p>These companies often have:</p>
            <ul>
                <li>Proven business model with substantial revenue</li>
                <li>Established market position and brand recognition</li>
                <li>Large and growing customer base</li>
                <li>Experienced management team</li>
                <li>Clear path to profitability or IPO</li>
            </ul>
            <p>Funding at this stage is typically used for acquisitions, international expansion, major product development, and strengthening the balance sheet.</p>
            @elseif($currentStage === 'public')
            <p>Public companies are those that have completed an initial public offering (IPO) and trade on public stock exchanges. These companies have met stringent regulatory requirements and offer shares to the general public.</p>
            <p>Key characteristics include:</p>
            <ul>
                <li>Regular financial reporting (quarterly and annually)</li>
                <li>Public disclosure requirements</li>
                <li>Shareholder governance</li>
                <li>Market capitalization based on public trading</li>
                <li>Access to public capital markets</li>
            </ul>
            <p>Public companies face increased scrutiny but benefit from access to capital, liquidity for shareholders, and enhanced credibility.</p>
            @elseif($currentStage === 'acquired')
            <p>Acquired startups have been purchased by other companies, typically larger corporations looking to expand their product offerings, enter new markets, or acquire talent and technology.</p>
            <p>Common acquisition scenarios include:</p>
            <ul>
                <li>Strategic acquisitions to complement existing products</li>
                <li>Talent acquisitions ("acqui-hires")</li>
                <li>Technology/IP acquisitions</li>
                <li>Market consolidation</li>
                <li>Competitive elimination</li>
            </ul>
            <p>Acquisitions provide liquidity for founders and investors while allowing the acquiring company to accelerate growth through external innovation.</p>
            @else
            <p>{{ ucwords(str_replace('-', ' ', $currentStage)) }} stage startups are typically in the {{ str_replace('-', ' ', $currentStage) }} phase of their growth journey, focused on validating their business model, achieving product-market fit, and scaling their operations.</p>
            <p>These companies are working on establishing their market position, building their team, and securing funding to support their growth objectives.</p>
            @endif
        </div>
    </div>

    <!-- Stage Stats -->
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

    <!-- Startups Grid -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ count($startups) }} {{ ucwords(str_replace('-', ' ', $currentStage)) }} Startups
                </h2>
                <p class="text-gray-600">Showing all companies at this stage</p>
            </div>
            
            <!-- Sort -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Sort by:</span>
                <select class="bg-gray-100 border-0 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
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
                    
                    <div class="flex items-center mb-4">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                            {{ $startup['industry'] }}
                        </span>
                    </div>
                    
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
                    
                    <a href="{{ route('startup-directory.show', $startup['slug']) }}" 
                       class="block w-full text-center px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-medium hover:shadow-lg transition-all duration-300">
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
            <p class="text-gray-600 mb-6">We don't have any startups at the {{ str_replace('-', ' ', $currentStage) }} stage yet.</p>
            <a href="{{ route('startup-directory.index') }}" 
               class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-medium hover:shadow-lg transition-all duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Back to Directory
            </a>
        </div>
        @endif
    </div>

    <!-- Browse Other Stages -->
    <div class="card p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse Other Stages</h2>
        <div class="grid md:grid-cols-4 gap-4">
            @foreach($stages as $stage)
            @if($stage['name'] !== 'All')
            <a href="{{ route('startup-directory.stage', strtolower(str_replace(' ', '-', $stage['name']))) }}" 
               class="p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-300 text-center group {{ $stage['name'] === ucwords(str_replace('-', ' ', $currentStage)) ? 'ring-2 ring-green-500' : '' }}">
                <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-r from-green-100 to-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    @if(strpos($stage['name'], 'Series') !== false)
                    <i class="fas fa-chart-line text-green-600"></i>
                    @elseif($stage['name'] === 'Public')
                    <i class="fas fa-globe text-green-600"></i>
                    @elseif($stage['name'] === 'Acquired')
                    <i class="fas fa-handshake text-green-600"></i>
                    @else
                    <i class="fas fa-seedling text-green-600"></i>
                    @endif
                </div>
                <div class="font-medium text-gray-900 mb-1">{{ $stage['name'] }}</div>
                <div class="text-sm text-gray-600">{{ $stage['count'] }} startups</div>
            </a>
            @endif
            @endforeach
        </div>
    </div>
</div>
@endSection
