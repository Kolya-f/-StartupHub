@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Back Button -->
    <div class="mb-8">
        <a href="{{ route('events.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-semibold">
            <i class="fas fa-arrow-left mr-2"></i> Back to Events
        </a>
    </div>

    <!-- Event Hero -->
    <div class="card overflow-hidden mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-3">
            <div class="lg:col-span-2 p-8">
                <div class="mb-6">
                    <span class="{{ $event['category_color'] }} text-white px-4 py-1.5 rounded-full text-sm font-bold inline-flex items-center">
                        <i class="fas fa-tag mr-2"></i> {{ $event['category'] }}
                        @if($event['is_free'])
                        <span class="ml-2 px-2 py-0.5 bg-white/20 rounded-full text-xs">FREE</span>
                        @endif
                    </span>
                </div>
                
                <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6">{{ $event['title'] }}</h1>
                
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <div class="flex items-center text-gray-600">
                        <i class="far fa-calendar mr-2"></i>
                        <span>{{ $event['date'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        <span>{{ $event['time'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <span>{{ $event['location'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-ticket-alt mr-2"></i>
                        <span>{{ $event['price'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-users mr-2"></i>
                        <span>{{ $event['registered'] }}/{{ $event['capacity'] }} registered</span>
                    </div>
                </div>
                
                <!-- Register Button -->
                <div class="mb-8">
                    <a href="#" 
                       class="inline-flex items-center px-8 py-3 rounded-xl bg-gradient-to-r from-purple-600 to-pink-500 text-white font-semibold hover:opacity-90 transition-all duration-300 shadow-lg">
                        <i class="fas fa-ticket-alt mr-2"></i> Register Now
                        <span class="ml-4 text-sm opacity-90">Only {{ $event['capacity'] - $event['registered'] }} spots left</span>
                    </a>
                </div>
                
                <!-- Description -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Event Description</h3>
                    <div class="prose max-w-none text-gray-700">
                        <p class="text-lg mb-4">{{ $event['description'] }}</p>
                        @if(isset($event['full_description']))
                            {!! $event['full_description'] !!}
                        @endif
                    </div>
                </div>
                
                <!-- Agenda -->
                @if(isset($event['agenda']) && count($event['agenda']) > 0)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Event Agenda</h3>
                    <div class="space-y-4">
                        @foreach($event['agenda'] as $item)
                        <div class="flex items-start p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors duration-300">
                            <div class="w-24 flex-shrink-0">
                                <div class="text-sm font-semibold text-purple-600">{{ $item['time'] }}</div>
                            </div>
                            <div class="flex-1">
                                <div class="font-semibold text-gray-900">{{ $item['title'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1 bg-gray-50 p-8">
                <!-- Event Image -->
                <div class="mb-8">
                    <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" 
                         class="w-full h-64 object-cover rounded-2xl shadow-lg">
                </div>
                
                <!-- Speakers -->
                @if(isset($event['speakers']) && count($event['speakers']) > 0)
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Featured Speakers</h3>
                    <div class="space-y-4">
                        @foreach($event['speakers'] as $speaker)
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-lg mr-4">
                                {{ $speaker['avatar'] }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $speaker['name'] }}</div>
                                <div class="text-sm text-gray-600">{{ $speaker['title'] }}</div>
                                @if(isset($speaker['bio']))
                                <div class="text-xs text-gray-500 mt-1">{{ $speaker['bio'] }}</div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Event Details -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Event Details</h3>
                    <div class="space-y-3">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-calendar mr-3 text-purple-500"></i>
                            <span>{{ $event['date'] }} • {{ $event['time'] }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-3 text-blue-500"></i>
                            <span>{{ $event['location'] }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-ticket-alt mr-3 text-green-500"></i>
                            <span>{{ $event['price'] }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-users mr-3 text-orange-500"></i>
                            <span>{{ $event['capacity'] }} maximum capacity</span>
                        </div>
                    </div>
                </div>
                
                <!-- Tags -->
                @if(isset($event['tags']) && count($event['tags']) > 0)
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($event['tags'] as $tag)
                        <span class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-full text-sm">
                            #{{ $tag }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Share -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Share Event</h3>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white hover:bg-blue-600">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-sky-500 flex items-center justify-center text-white hover:bg-sky-600">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-purple-500 flex items-center justify-center text-white hover:bg-purple-600">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-pink-500 flex items-center justify-center text-white hover:bg-pink-600">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Add to Calendar -->
                <div class="bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl p-6 text-white">
                    <h3 class="font-bold text-lg mb-2">Add to Calendar</h3>
                    <p class="text-sm text-white/80 mb-4">Never miss an event</p>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center justify-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-xl hover:bg-white/30">
                            <i class="fab fa-google mr-2"></i> Google Calendar
                        </a>
                        <a href="#" class="flex items-center justify-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-xl hover:bg-white/30">
                            <i class="fab fa-apple mr-2"></i> Apple Calendar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Similar Events -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Similar Events You Might Like</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Sample similar events -->
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <span class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                            Workshop
                        </span>
                        <div class="text-sm text-gray-500">Feb 27, 2024</div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        SaaS Metrics Deep Dive
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">Learn the key metrics that investors care about.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">Online</div>
                        <div class="text-sm font-semibold text-purple-600">$149</div>
                    </div>
                </div>
            </div>
            
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <span class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                            Networking
                        </span>
                        <div class="text-sm text-gray-500">Mar 8, 2024</div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        Tech Founders Dinner
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">Exclusive dinner for series A+ founders.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">San Francisco</div>
                        <div class="text-sm font-semibold text-purple-600">$199</div>
                    </div>
                </div>
            </div>
            
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <span class="bg-gradient-to-r from-orange-500 to-amber-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                            Masterclass
                        </span>
                        <div class="text-sm text-gray-500">Mar 12, 2024</div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300">
                        Product-Led Growth
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">Building products that sell themselves.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">Online</div>
                        <div class="text-sm font-semibold text-purple-600">$249</div>
                    </div>
                </div>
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

.prose {
    max-width: none;
}

.prose ul {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-top: 0.5rem;
}

.prose li {
    margin-bottom: 0.25rem;
}
</style>
@endsection
