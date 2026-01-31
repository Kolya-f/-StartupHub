@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1478737270239-2f02b77fc618?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-podcast text-4xl text-white"></i>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    Startup <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Podcasts</span>
                </h1>
                <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                    Listen to conversations with successful founders, investors, and industry leaders. Learn while you commute, workout, or relax.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <div class="flex items-center space-x-4">
                        <a href="#" class="flex items-center px-6 py-3 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white hover:bg-white/20 transition-all duration-300">
                            <i class="fab fa-spotify mr-2 text-lg"></i> Spotify
                        </a>
                        <a href="#" class="flex items-center px-6 py-3 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white hover:bg-white/20 transition-all duration-300">
                            <i class="fab fa-apple mr-2 text-lg"></i> Apple Podcasts
                        </a>
                        <a href="#" class="flex items-center px-6 py-3 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white hover:bg-white/20 transition-all duration-300">
                            <i class="fab fa-google mr-2 text-lg"></i> Google Podcasts
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
            <a href="{{ $cat['name'] == 'All' ? route('podcasts.index') : route('podcasts.category', strtolower($cat['name'])) }}"
               class="px-5 py-2.5 rounded-xl font-medium transition-all duration-300 {{ $cat['active'] ? 'bg-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fas fa-microphone-alt mr-2"></i> {{ $cat['name'] }}
                <span class="ml-2 text-xs opacity-75">{{ $cat['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Featured Podcast -->
    @if(isset($featuredPodcasts) && count($featuredPodcasts) > 0)
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured <span class="bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent">Episode</span></h2>
                <p class="text-gray-600 mt-2">Editor's pick • Must-listen conversation</p>
            </div>
            <a href="{{ route('podcasts.featured') }}" class="text-purple-600 hover:text-purple-700 font-semibold flex items-center">
                View All Featured <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        @foreach($featuredPodcasts as $podcast)
        <div class="card overflow-hidden group">
            <div class="grid grid-cols-1 lg:grid-cols-3">
                <div class="lg:col-span-2 p-8">
                    <div class="mb-6">
                        <span class="{{ $podcast['category_color'] ?? 'bg-gradient-to-r from-purple-600 to-pink-500' }} text-white px-4 py-1.5 rounded-full text-sm font-bold inline-flex items-center">
                            <i class="fas fa-tag mr-2"></i> {{ $podcast['category'] ?? 'Startup Stories' }}
                        </span>
                    </div>
                    
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">{{ $podcast['title'] ?? 'Featured Podcast' }}</h3>
                    <p class="text-gray-600 text-lg mb-8">{{ $podcast['description'] ?? 'Learn valuable insights and practical tips from industry leaders.' }}</p>
                    
                    <!-- Audio Player -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-4">
                                <button class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-600 to-pink-500 flex items-center justify-center text-white hover:scale-105 transition-transform duration-300 shadow-lg">
                                    <i class="fas fa-play text-xl"></i>
                                </button>
                                <div>
                                    <div class="font-semibold text-gray-900">Now Playing</div>
                                    <div class="text-sm text-gray-500">{{ $podcast['duration'] ?? '45:20' }}</div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <button class="flex items-center text-gray-600 hover:text-purple-600 transition-colors duration-300">
                                    <i class="far fa-heart mr-1"></i> {{ $podcast['likes'] ?? '2.4k' }}
                                </button>
                                <button class="flex items-center text-gray-600 hover:text-purple-600 transition-colors duration-300">
                                    <i class="far fa-comment mr-1"></i> 42
                                </button>
                                <button class="flex items-center text-gray-600 hover:text-purple-600 transition-colors duration-300">
                                    <i class="fas fa-share mr-1"></i> Share
                                </button>
                            </div>
                        </div>
                        
                        <div class="relative pt-1">
                            <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-gray-200">
                                <div style="width: 35%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-purple-600 to-pink-500"></div>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>12:45</span>
                                <span>{{ $podcast['duration'] ?? '45:20' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-lg mr-4">
                                    {{ $podcast['host']['avatar'] ?? 'S' }}
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Host</div>
                                    <div class="font-semibold text-gray-900">{{ $podcast['host']['name'] ?? 'Sarah Johnson' }}</div>
                                </div>
                            </div>
                            <div class="h-8 w-px bg-gray-200"></div>
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-lg mr-4">
                                    {{ $podcast['guest']['avatar'] ?? 'M' }}
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Guest</div>
                                    <div class="font-semibold text-gray-900">{{ $podcast['guest']['name'] ?? 'Mike Chen' }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <a href="{{ route('podcasts.show', $podcast['slug'] ?? 'from-garage-to-100m') }}" 
                           class="px-6 py-3 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700 transition-colors duration-300 flex items-center">
                            <i class="fas fa-headphones mr-2"></i> Listen Now
                        </a>
                    </div>
                </div>
                
                <div class="lg:col-span-1 relative min-h-96 lg:min-h-full">
                    <img src="{{ $podcast['image'] ?? $podcast['image_url'] ?? 'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" 
                         alt="{{ $podcast['title'] ?? 'Featured Podcast' }}" 
                         class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent lg:hidden"></div>
                    <div class="absolute bottom-8 left-8 right-8 lg:hidden">
                        <div class="text-white font-bold text-xl mb-2">{{ $podcast['title'] ?? 'Featured Podcast' }}</div>
                        <div class="text-white/80 text-sm">{{ $podcast['excerpt'] ?? 'Learn valuable insights' }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Trending Podcasts -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-chart-line text-green-500 mr-3"></i>
                    Trending <span class="bg-gradient-to-r from-green-500 to-emerald-500 bg-clip-text text-transparent">Now</span>
                </h2>
                <p class="text-gray-600 mt-2">Most listened episodes this week</p>
            </div>
            <a href="{{ route('podcasts.trending') }}" class="text-purple-600 hover:text-purple-700 font-semibold flex items-center">
                View All Trending <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($trendingPodcasts as $podcast)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $podcast['image'] ?? $podcast['image_url'] ?? 'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" 
                         alt="{{ $podcast['title'] ?? 'Trending Podcast' }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="{{ $podcast['category_color'] ?? 'bg-gradient-to-r from-green-500 to-emerald-500' }} text-white px-3 py-1 rounded-full text-xs font-bold">
                            {{ $podcast['category'] ?? 'Funding' }}
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <button class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-white hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <div class="text-white text-sm font-semibold bg-black/30 backdrop-blur-sm px-2 py-1 rounded">
                            {{ $podcast['duration'] ?? '45:20' }}
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-sm text-gray-500">{{ $podcast['episode'] ?? 'Episode #142' }}</div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-headphones mr-1"></i> {{ $podcast['listens'] ?? '15,237' }}
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                        {{ $podcast['title'] ?? 'VC Secrets: How to Pitch Like a Pro' }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-6 line-clamp-2">{{ $podcast['excerpt'] ?? $podcast['description'] ?? 'Learn valuable insights' }}</p>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                                {{ $podcast['guest']['avatar'] ?? 'A' }}
                            </div>
                            <div class="text-sm text-gray-600">{{ $podcast['guest']['name'] ?? 'Alex Rivera' }}</div>
                        </div>
                        <a href="{{ route('podcasts.show', $podcast['slug'] ?? 'vc-secrets') }}" 
                           class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center hover:bg-purple-200 transition-colors duration-300">
                            <i class="fas fa-arrow-right text-purple-600"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- All Podcasts Grid -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">All <span class="bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent">Episodes</span></h2>
                <p class="text-gray-600 mt-2">Browse our complete podcast library</p>
            </div>
            <a href="{{ route('podcasts.all') }}" class="text-purple-600 hover:text-purple-700 font-semibold flex items-center">
                View All Episodes <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($podcasts as $podcast)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <span class="{{ $podcast['category_color'] ?? 'bg-gradient-to-r from-purple-600 to-pink-500' }} text-white px-3 py-1 rounded-full text-xs font-bold mb-3 inline-block">
                                {{ $podcast['category'] ?? 'Startup Stories' }}
                            </span>
                            <div class="text-sm text-gray-500">{{ $podcast['episode'] ?? 'Episode #145' }}</div>
                        </div>
                        <button class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 flex items-center justify-center group-hover:from-purple-200 group-hover:to-pink-200 transition-all duration-300">
                            <i class="fas fa-play text-purple-600"></i>
                        </button>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                        {{ $podcast['title'] ?? 'Bootstrapping to $10M ARR' }}
                    </h3>
                    <p class="text-gray-600 mb-6 line-clamp-3">{{ $podcast['description'] ?? 'Learn valuable insights and practical tips' }}</p>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                                {{ $podcast['host']['avatar'] ?? 'R' }}
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Host</div>
                                <div class="text-sm font-semibold text-gray-900">{{ $podcast['host']['name'] ?? 'Ryan Park' }}</div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                                {{ $podcast['guest']['avatar'] ?? 'E' }}
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Guest</div>
                                <div class="text-sm font-semibold text-gray-900">{{ $podcast['guest']['name'] ?? 'Emma Wilson' }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span class="flex items-center">
                                <i class="far fa-clock mr-1"></i> {{ $podcast['duration'] ?? '45:20' }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-headphones mr-1"></i> {{ $podcast['listens'] ?? '8,732' }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors duration-300 group">
                                <i class="far fa-heart text-gray-500 group-hover:text-red-500"></i>
                            </button>
                            <a href="{{ route('podcasts.show', $podcast['slug'] ?? 'bootstrapping-10m') }}" 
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

    <!-- Newsletter CTA -->
    <div class="relative rounded-3xl overflow-hidden mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-10"></div>
        
        <div class="relative px-8 py-12 text-center">
            <div class="max-w-2xl mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-bell text-3xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-6">New Episode Alerts</h2>
                <p class="text-lg text-white/90 mb-8">
                    Get notified when new episodes drop. Plus exclusive behind-the-scenes content.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" 
                           placeholder="Your email address" 
                           class="flex-1 px-6 py-3 rounded-xl bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white placeholder-white/70 focus:outline-none focus:border-white/50 focus:bg-white/20 transition-all duration-300">
                    <button class="px-8 py-3 rounded-xl bg-white text-purple-600 font-semibold hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                        Subscribe
                    </button>
                </div>
                <p class="text-white/60 mt-6 text-sm">No spam. Unsubscribe anytime.</p>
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
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
