@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-2xl mb-8 bg-gradient-to-r from-emerald-600 to-green-600">
        <div class="relative">
            @if(isset($startup['cover_image']) && $startup['cover_image'])
            <img src="{{ $startup['cover_image'] }}" alt="{{ $startup['name'] }}" class="w-full h-80 object-cover opacity-10">
            @endif
            
            <div class="relative px-8 py-12">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-8">
                        <!-- Logo -->
                        <div class="flex-shrink-0">
                            <div class="w-28 h-28 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center p-5 border border-white/20">
                                @if(isset($startup['logo']) && $startup['logo'])
                                <img src="{{ $startup['logo'] }}" alt="{{ $startup['name'] }}" class="w-full h-full object-contain">
                                @else
                                <i class="fas fa-building text-4xl text-white"></i>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Company Info -->
                        <div class="flex-1 text-white">
                            <div class="flex flex-wrap items-center gap-3 mb-4">
                                @if(isset($startup['is_unicorn']) && $startup['is_unicorn'])
                                <span class="px-4 py-1.5 bg-gradient-to-r from-amber-500 to-yellow-500 text-white rounded-full text-sm font-bold flex items-center gap-2 shadow-lg">
                                    <i class="fas fa-crown"></i> Unicorn
                                </span>
                                @endif
                                <span class="px-4 py-1.5 bg-white/20 backdrop-blur-sm text-white rounded-full text-sm border border-white/30">
                                    {{ $startup['industry'] ?? 'N/A' }}
                                </span>
                                <span class="px-4 py-1.5 bg-emerald-700 text-white rounded-full text-sm font-medium">
                                    {{ $startup['stage'] ?? 'N/A' }}
                                </span>
                                @if(isset($startup['status']) && $startup['status'] === 'Public')
                                <span class="px-4 py-1.5 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-full text-sm">
                                    Public
                                </span>
                                @endif
                            </div>
                            
                            <h1 class="text-4xl md:text-5xl font-bold mb-3 text-white">{{ $startup['name'] }}</h1>
                            <p class="text-xl text-white/90 mb-6 max-w-3xl">{{ $startup['tagline'] ?? '' }}</p>
                            
                            <div class="flex flex-wrap items-center gap-6 text-white/80">
                                <span class="flex items-center gap-2.5">
                                    <i class="fas fa-map-marker-alt"></i> {{ $startup['location'] ?? 'N/A' }}
                                </span>
                                <span class="flex items-center gap-2.5">
                                    <i class="fas fa-calendar"></i> Founded {{ $startup['year_founded'] ?? 'N/A' }}
                                </span>
                                <span class="flex items-center gap-2.5">
                                    <i class="fas fa-users"></i> {{ $startup['employees'] ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Stats -->
                        <div class="text-white text-center bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                            <div class="text-4xl font-bold mb-1">{{ $startup['valuation'] ?? 'N/A' }}</div>
                            <div class="text-white/80">Valuation</div>
                            <div class="text-sm text-white/60 mt-2 border-t border-white/20 pt-2">Total Funding: {{ $startup['total_funding'] ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Tabs Navigation -->
                <div class="flex border-b border-slate-200 mb-8">
                    <button class="px-6 py-3.5 border-b-2 border-emerald-500 text-emerald-600 font-medium bg-emerald-50 rounded-t-lg">
                        <i class="fas fa-info-circle mr-2"></i> Overview
                    </button>
                    <button class="px-6 py-3.5 text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                        <i class="fas fa-money-bill-wave mr-2"></i> Funding
                    </button>
                    <button class="px-6 py-3.5 text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                        <i class="fas fa-users mr-2"></i> Team
                    </button>
                    <button class="px-6 py-3.5 text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                        <i class="fas fa-box mr-2"></i> Products
                    </button>
                    <button class="px-6 py-3.5 text-slate-600 font-medium hover:text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                        <i class="fas fa-newspaper mr-2"></i> News
                    </button>
                </div>

                <!-- Company Description -->
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-building text-emerald-600"></i> About {{ $startup['name'] }}
                    </h2>
                    <div class="prose max-w-none text-slate-700">
                        {!! $startup['full_description'] ?? $startup['description'] ?? 'No description available.' !!}
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-chart-line text-emerald-600"></i> Key Metrics
                    </h2>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 hover:border-emerald-300 transition-colors duration-300">
                            <div class="text-sm text-slate-600 mb-2">Valuation</div>
                            <div class="text-2xl font-bold text-slate-900">{{ $startup['valuation'] ?? 'N/A' }}</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 hover:border-emerald-300 transition-colors duration-300">
                            <div class="text-sm text-slate-600 mb-2">Total Funding</div>
                            <div class="text-2xl font-bold text-slate-900">{{ $startup['total_funding'] ?? 'N/A' }}</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 hover:border-emerald-300 transition-colors duration-300">
                            <div class="text-sm text-slate-600 mb-2">Employees</div>
                            <div class="text-2xl font-bold text-slate-900">{{ $startup['employees'] ?? 'N/A' }}</div>
                        </div>
                        @if(isset($startup['growth_metrics']) && is_array($startup['growth_metrics']))
                            @foreach(array_slice($startup['growth_metrics'], 0, 3) as $key => $value)
                            <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 hover:border-emerald-300 transition-colors duration-300">
                                <div class="text-sm text-slate-600 mb-2">{{ ucwords(str_replace('_', ' ', $key)) }}</div>
                                <div class="text-2xl font-bold text-slate-900">{{ $value }}</div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Funding Rounds -->
                @if(isset($startup['funding_rounds']) && count($startup['funding_rounds']) > 0)
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-money-bill-wave text-emerald-600"></i> Funding History
                    </h2>
                    <div class="space-y-4">
                        @foreach($startup['funding_rounds'] as $round)
                        <div class="flex items-start justify-between p-5 bg-slate-50 rounded-xl border border-slate-200 hover:border-emerald-300 transition-colors duration-300">
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium border border-emerald-200">
                                        {{ $round['round'] ?? 'N/A' }}
                                    </span>
                                    <span class="text-slate-600">{{ isset($round['date']) ? date('F j, Y', strtotime($round['date'])) : 'Date not available' }}</span>
                                </div>
                                @if(isset($round['lead_investor']))
                                <div class="text-sm text-slate-600">
                                    Lead Investor: <span class="font-medium text-emerald-600">{{ $round['lead_investor'] }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-slate-900">{{ $round['amount'] ?? 'N/A' }}</div>
                                @if(isset($round['valuation']))
                                <div class="text-sm text-slate-600">Valuation: {{ $round['valuation'] }}</div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Founders -->
                @if(isset($startup['founders']) && count($startup['founders']) > 0)
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-users text-emerald-600"></i> Founding Team
                    </h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($startup['founders'] as $founder)
                        <div class="flex items-start gap-4 p-5 bg-slate-50 rounded-xl border border-slate-200 hover:border-emerald-300 transition-colors duration-300">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 flex items-center justify-center text-white text-2xl font-bold shadow-md">
                                    {{ isset($founder['name']) ? substr($founder['name'], 0, 1) : '?' }}
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-slate-900 text-lg mb-1">{{ $founder['name'] ?? 'Unknown' }}</h3>
                                @if(isset($founder['role']))
                                <p class="text-emerald-600 font-medium mb-2">{{ $founder['role'] }}</p>
                                @endif
                                @if(isset($founder['bio']))
                                <p class="text-slate-600 text-sm mb-3">{{ $founder['bio'] }}</p>
                                @endif
                                @if(isset($founder['linkedin']))
                                <a href="{{ $founder['linkedin'] }}" target="_blank" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 text-sm transition-colors duration-200">
                                    <i class="fab fa-linkedin"></i> LinkedIn
                                </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Milestones -->
                @if(isset($startup['key_milestones']) && count($startup['key_milestones']) > 0)
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-history text-emerald-600"></i> Company Timeline
                    </h2>
                    <div class="relative">
                        <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gradient-to-b from-emerald-300 via-green-300 to-emerald-300"></div>
                        @foreach($startup['key_milestones'] as $milestone)
                        <div class="relative flex items-start mb-8 pl-16">
                            <div class="absolute left-6 top-0 w-4 h-4 rounded-full bg-gradient-to-r from-emerald-500 to-green-500 border-4 border-white shadow-lg"></div>
                            <div class="flex-1">
                                <div class="flex items-center mb-3">
                                    <span class="px-4 py-1.5 bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 rounded-full text-sm font-medium mr-4 border border-emerald-200">
                                        {{ $milestone['year'] ?? 'Year not available' }}
                                    </span>
                                </div>
                                <p class="text-slate-700 text-lg">{{ $milestone['event'] ?? 'Event not available' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Quick Stats -->
                <div class="card p-6 mb-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-emerald-600"></i> Quick Stats
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-slate-600">Industry</span>
                            <span class="font-medium text-slate-900">{{ $startup['industry'] ?? 'N/A' }}</span>
                        </div>
                        @if(isset($startup['sub_industry']))
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-slate-600">Sub-Industry</span>
                            <span class="font-medium text-slate-900">{{ $startup['sub_industry'] }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-slate-600">Stage</span>
                            <span class="px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-full text-sm border border-emerald-200">{{ $startup['stage'] ?? 'N/A' }}</span>
                        </div>
                        @if(isset($startup['status']))
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-slate-600">Status</span>
                            <span class="font-medium text-slate-900">{{ $startup['status'] }}</span>
                        </div>
                        @endif
                        @if(isset($startup['headquarters']))
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-slate-600">Headquarters</span>
                            <span class="font-medium text-slate-900">{{ $startup['headquarters'] }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-slate-600">Year Founded</span>
                            <span class="font-medium text-slate-900">{{ $startup['year_founded'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-slate-600">Team Size</span>
                            <span class="font-medium text-slate-900">{{ $startup['employees'] ?? 'N/A' }}</span>
                        </div>
                        @if(isset($startup['business_model']))
                        <div class="flex justify-between items-center py-3">
                            <span class="text-slate-600">Business Model</span>
                            <span class="font-medium text-slate-900">{{ $startup['business_model'] }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Website -->
                @if(isset($startup['website']))
                <div class="card p-6 mb-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-globe text-emerald-600"></i> Website
                    </h3>
                    <a href="{{ $startup['website'] }}" 
                       target="_blank"
                       class="flex items-center justify-center gap-3 px-4 py-3.5 btn-gradient text-white rounded-xl font-medium hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-external-link-alt"></i> Visit Website
                    </a>
                </div>
                @endif

                <!-- Tags -->
                @if(isset($startup['tags']) && count($startup['tags']) > 0)
                <div class="card p-6 mb-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-tags text-emerald-600"></i> Tags
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($startup['tags'] as $tag)
                        <span class="px-3 py-1.5 bg-slate-100 text-slate-700 rounded-full text-sm font-medium hover:bg-slate-200 hover:text-slate-900 transition-colors duration-200 border border-slate-200">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Investors -->
                @if(isset($startup['investors']) && count($startup['investors']) > 0)
                <div class="card p-6 mb-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-hand-holding-usd text-emerald-600"></i> Notable Investors
                    </h3>
                    <div class="space-y-3">
                        @foreach(array_slice($startup['investors'], 0, 5) as $investor)
                        <div class="flex items-center p-3.5 bg-slate-50 rounded-xl border border-slate-200 hover:border-emerald-300 transition-colors duration-200">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-blue-100 to-cyan-100 flex items-center justify-center mr-3 border border-blue-200">
                                <i class="fas fa-building text-blue-600"></i>
                            </div>
                            <div class="font-medium text-slate-900">{{ is_array($investor) ? $investor['name'] : $investor }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Acquisitions -->
                @if(isset($startup['acquisitions']) && $startup['acquisitions'] > 0)
                <div class="card p-6 mb-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-handshake text-emerald-600"></i> Acquisitions
                    </h3>
                    <div class="text-center p-5 bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl border border-emerald-200">
                        <div class="text-4xl font-bold text-emerald-600 mb-2">{{ $startup['acquisitions'] }}</div>
                        <div class="text-emerald-700 font-medium">Companies Acquired</div>
                    </div>
                </div>
                @endif

                <!-- Similar Startups -->
                @if(isset($similarStartups) && count($similarStartups) > 0)
                <div class="card p-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-rocket text-emerald-600"></i> Similar Startups
                    </h3>
                    <div class="space-y-4">
                        @foreach($similarStartups as $similar)
                        <a href="{{ route('startup-directory.show', $similar['slug']) }}" class="block p-4 bg-slate-50 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-slate-100 transition-all duration-300">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center border border-slate-300">
                                    @if(isset($similar['logo']))
                                    <img src="{{ $similar['logo'] }}" alt="{{ $similar['name'] }}" 
                                         class="w-8 h-8 object-contain">
                                    @else
                                    <i class="fas fa-building text-slate-500"></i>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-900">{{ $similar['name'] ?? 'Unknown' }}</h4>
                                    <p class="text-sm text-slate-600">{{ $similar['short_description'] ?? ($similar['tagline'] ?? '') }}</p>
                                </div>
                            </div>
                            <div class="flex justify-between items-center mt-3 text-sm">
                                <span class="px-2.5 py-1 bg-slate-200 text-slate-700 rounded-full border border-slate-300">{{ $similar['industry'] ?? 'N/A' }}</span>
                                <span class="font-medium text-slate-900">{{ $similar['valuation'] ?? ($similar['total_funding'] ?? 'N/A') }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-emerald-50 to-green-50 rounded-2xl p-10 mt-8 text-center border border-emerald-200 shadow-lg relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 via-transparent to-green-500/10"></div>
            <div class="relative max-w-2xl mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-r from-emerald-100 to-green-100 flex items-center justify-center border border-emerald-200">
                    <i class="fas fa-chart-line text-3xl text-emerald-600"></i>
                </div>
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Need more data on this startup?</h2>
                <p class="text-slate-600 mb-6 text-lg max-w-2xl mx-auto">Get detailed insights, financials, and market analysis with our premium startup intelligence platform.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button class="px-8 py-4 btn-gradient text-white font-bold rounded-xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        Upgrade to Pro <i class="fas fa-arrow-up ml-2"></i>
                    </button>
                    <button class="px-8 py-4 bg-white text-slate-700 font-bold rounded-xl border border-slate-300 hover:border-emerald-300 hover:bg-slate-50 transition-all duration-300">
                        Schedule Demo
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.prose {
    color: #374151;
    line-height: 1.75;
}

.prose h2 {
    color: #1f2937;
    font-size: 1.5rem;
    font-weight: bold;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.prose h3 {
    color: #374151;
    font-size: 1.25rem;
    font-weight: bold;
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
}

.prose ul {
    list-style-type: disc;
    margin-left: 1.5rem;
    margin-bottom: 1rem;
}

.prose li {
    margin-bottom: 0.5rem;
}

.prose p {
    margin-bottom: 1rem;
}

/* Ensure all text is visible */
.text-slate-900 {
    color: #0f172a !important;
}

.text-slate-700 {
    color: #334155 !important;
}

.text-slate-600 {
    color: #475569 !important;
}

/* Card improvements */
.card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card:hover {
    border-color: #86efac;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Button improvements */
.btn-gradient {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
}

.btn-gradient:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
}
</style>
@endpush
@endSection
