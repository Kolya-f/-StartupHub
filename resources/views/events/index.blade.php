@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-4xl text-white"></i>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    Startup <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Events</span>
                </h1>
                <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                    Join workshops, networking sessions, and conferences with industry leaders. Learn, connect, and grow with our community.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#upcoming" class="px-6 py-3 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white hover:bg-white/20 transition-all duration-300">
                        View Upcoming Events
                    </a>
                    <a href="#" class="px-6 py-3 rounded-2xl bg-white text-purple-600 font-semibold hover:bg-gray-100 transition-all duration-300">
                        Create Event
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Filter -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
            <a href="#"
               class="px-5 py-2.5 rounded-xl font-medium transition-all duration-300 {{ $cat['active'] ? 'bg-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                {{ $cat['name'] }}
                <span class="ml-2 text-xs opacity-75">{{ $cat['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Featured Events -->
    @if(count($featuredEvents) > 0)
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured <span class="bg-gradient-to-r from-purple-600 to-pink-500 bg-clip-text text-transparent">Event</span></h2>
                <p class="text-gray-600 mt-2">Don\'t miss this premier gathering</p>
            </div>
        </div>
        
        @foreach($featuredEvents as $event)
        <div class="card overflow-hidden group">
            <div class="grid grid-cols-1 lg:grid-cols-3">
                <div class="lg:col-span-2 p-8">
                    <div class="mb-6">
                        <span class="{{ $event['category_color'] }} text-white px-4 py-1.5 rounded-full text-sm font-bold inline-flex items-center">
                            {{ $event['category'] }}
                            @if($event['is_free'])
                            <span class="ml-2 px-2 py-0.5 bg-white/20 rounded-full text-xs">FREE</span>
                            @endif
                        </span>
                    </div>
                    
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">{{ $event['title'] }}</h3>
                    <p class="text-gray-600 text-lg mb-8">{{ $event['description'] }}</p>
                    
                    <!-- Event Details -->
                    <div class="mb-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center text-purple-600 mr-4">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Date & Time</div>
                                    <div class="font-semibold text-gray-900">{{ $event['date'] }}</div>
                                    <div class="text-sm text-gray-600">{{ $event['time'] }}</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 mr-4">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Location</div>
                                    <div class="font-semibold text-gray-900">{{ $event['location'] }}</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-green-600 mr-4">
                                    <i class="fas fa-ticket-alt"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Price</div>
                                    <div class="font-semibold text-gray-900">{{ $event['price'] }}</div>
                                    <div class="text-sm text-gray-600">{{ $event['registered'] }}/{{ $event['capacity'] }} registered</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            @if(isset($event['speakers']) && count($event['speakers']) > 0)
                                @foreach($event['speakers'] as $speaker)
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm mr-2">
                                        {{ $speaker['avatar'] }}
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Speaker</div>
                                        <div class="text-sm font-semibold text-gray-900">{{ $speaker['name'] }}</div>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        
                        <a href="{{ route('events.show', $event['slug']) }}" 
                           class="px-6 py-3 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700 transition-colors duration-300 flex items-center">
                            <i class="fas fa-ticket-alt mr-2"></i> Register Now
                        </a>
                    </div>
                </div>
                
                <div class="lg:col-span-1 relative min-h-96 lg:min-h-full">
                    <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" 
                         class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent lg:hidden"></div>
                    <div class="absolute bottom-8 left-8 right-8 lg:hidden">
                        <div class="text-white font-bold text-xl mb-2">{{ $event['title'] }}</div>
                        <div class="text-white/80 text-sm">{{ $event['excerpt'] ?? $event['description'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Upcoming Events -->
    <div class="mb-12" id="upcoming">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-clock text-blue-500 mr-3"></i>
                    Upcoming <span class="bg-gradient-to-r from-blue-500 to-cyan-500 bg-clip-text text-transparent">Events</span>
                </h2>
                <p class="text-gray-600 mt-2">Register for these upcoming gatherings</p>
            </div>
            <a href="#" class="text-purple-600 hover:text-purple-700 font-semibold flex items-center">
                View Calendar <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($upcomingEvents as $event)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="{{ $event['category_color'] }} text-white px-3 py-1 rounded-full text-xs font-bold">
                            {{ $event['category'] }}
                            @if($event['is_free'])
                            <span class="ml-1 px-1.5 py-0.5 bg-white/20 rounded-full text-xs">FREE</span>
                            @endif
                        </span>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <div class="text-white text-sm font-semibold bg-black/30 backdrop-blur-sm px-2 py-1 rounded">
                            <i class="fas fa-calendar mr-1"></i> {{ $event['date'] }}
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        {{ $event['title'] }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-6 line-clamp-2">{{ $event['excerpt'] ?? $event['description'] }}</p>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-clock mr-2"></i> {{ $event['time'] }}
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-map-marker-alt mr-2"></i> {{ $event['location'] }}
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-ticket-alt mr-2"></i> {{ $event['price'] }}
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="text-sm text-gray-500">
                            {{ $event['registered'] }}/{{ $event['capacity'] }} spots
                        </div>
                        <a href="{{ route('events.show', $event['slug']) }}" 
                           class="px-4 py-2 rounded-lg bg-purple-100 text-purple-600 text-sm font-semibold hover:bg-purple-200 transition-colors duration-300">
                            Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Events -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-history text-gray-500 mr-3"></i>
                    Recent <span class="bg-gradient-to-r from-gray-600 to-gray-800 bg-clip-text text-transparent">Events</span>
                </h2>
                <p class="text-gray-600 mt-2">Missed these? Watch the recordings</p>
            </div>
            <a href="#" class="text-purple-600 hover:text-purple-700 font-semibold flex items-center">
                View All Past Events <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($recentEvents as $event)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <span class="{{ $event['category_color'] }} text-white px-3 py-1 rounded-full text-xs font-bold mb-2 inline-block">
                                {{ $event['category'] }}
                            </span>
                            <div class="text-sm text-gray-500">{{ $event['date'] }}</div>
                        </div>
                        <span class="text-sm text-gray-400">
                            <i class="fas fa-video mr-1"></i> Recording Available
                        </span>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        {{ $event['title'] }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $event['excerpt'] ?? $event['description'] }}</p>
                    
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-500">{{ $event['location'] }}</div>
                        <a href="{{ route('events.show', $event['slug']) }}" 
                           class="px-3 py-1.5 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition-colors duration-300">
                            Watch Recording
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- CTA -->
    <div class="relative rounded-3xl overflow-hidden mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-pink-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-10"></div>
        
        <div class="relative px-8 py-12 text-center">
            <div class="max-w-2xl mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-bell text-3xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-6">Never Miss an Event</h2>
                <p class="text-lg text-white/90 mb-8">
                    Get notified when new events are announced. Early bird discounts for subscribers.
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
</style>
@endsection
