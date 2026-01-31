@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-indigo-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    {{ ucfirst(str_replace('_', ' ', $type)) }} <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Events</span>
                </h1>
                <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                    @if($type === 'online')
                    Join virtual events, webinars, and online workshops from anywhere in the world.
                    @elseif($type === 'in_person')
                    Attend local meetups, conferences, and networking events in person.
                    @else
                    Participate in hybrid events that offer both in-person and online attendance.
                    @endif
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('events.index') }}" class="px-6 py-3 bg-white/20 backdrop-blur-sm text-white rounded-xl font-medium hover:bg-white/30 transition-colors duration-300 border border-white/30">
                        <i class="fas fa-arrow-left mr-2"></i>
                        All Events
                    </a>
                    @if(auth()->check())
                    <a href="{{ route('events.my-events') }}" class="px-6 py-3 bg-white text-purple-600 rounded-xl font-medium hover:bg-gray-100 transition-colors duration-300">
                        <i class="fas fa-calendar-check mr-2"></i>
                        My Events
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Filter -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
            <a href="{{ $cat['name'] == 'All' ? route('events.index') : route('events.category', strtolower($cat['name'])) }}"
               class="px-5 py-2.5 rounded-xl font-medium transition-all duration-300 {{ $cat['active'] ? 'bg-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                {{ $cat['name'] }}
                <span class="ml-2 text-xs opacity-75">{{ $cat['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Events Grid -->
    <div class="mb-12">
        @if($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $event->type === 'online' ? 'bg-blue-100 text-blue-600' : ($event->type === 'in_person' ? 'bg-green-100 text-green-600' : 'bg-purple-100 text-purple-600') }}">
                            {{ ucfirst(str_replace('_', '-', $event->type)) }}
                        </span>
                        <span class="text-sm font-medium {{ $event->price > 0 ? 'text-gray-700' : 'text-green-600' }}">
                            {{ $event->formatted_price }}
                        </span>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2">
                        <a href="{{ route('events.show', $event->slug) }}" class="hover:text-purple-600 transition-colors duration-300">
                            {{ $event->title }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ $event->short_description }}
                    </p>
                    
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <i class="far fa-calendar mr-2"></i>
                        <span>{{ $event->start_date->format('M d, Y') }}</span>
                        <span class="mx-2">•</span>
                        <i class="far fa-clock mr-2"></i>
                        <span>{{ $event->start_date->format('g:i A') }}</span>
                        @if($event->location)
                        <span class="mx-2">•</span>
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <span class="truncate">{{ $event->location }}</span>
                        @endif
                    </div>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center">
                            <div class="flex -space-x-2">
                                @for($i = 0; $i < min(3, $event->registered_count); $i++)
                                <div class="w-8 h-8 rounded-full bg-gray-300 border-2 border-white"></div>
                                @endfor
                            </div>
                            <span class="ml-3 text-sm text-gray-500">
                                {{ $event->registered_count }} attending
                            </span>
                        </div>
                        <a href="{{ route('events.show', $event->slug) }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                            Details →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $events->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <div class="w-24 h-24 mx-auto mb-6 text-gray-300">
                <i class="fas fa-calendar-times text-6xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No {{ str_replace('_', ' ', $type) }} events found</h3>
            <p class="text-gray-500 mb-6">Check back soon for upcoming events in this category.</p>
            <a href="{{ route('events.index') }}" class="px-6 py-3 bg-purple-600 text-white rounded-xl font-medium hover:bg-purple-700 transition-colors duration-300">
                View all events
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
