@extends('layouts.public')

@section('title', 'Startups')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Заголовок и действия -->
        <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Startups Directory</h1>
                <p class="mt-2 text-gray-600">Discover innovative startups from around the world.</p>
            </div>
            
            @auth
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('startups.create') }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add Your Startup
                    </a>
                </div>
            @endauth
        </div>

        <!-- Статистика -->
        @if($startups->total() > 0)
            <div class="mb-6">
                <p class="text-sm text-gray-600">
                    Showing <span class="font-semibold">{{ $startups->count() }}</span> of <span class="font-semibold">{{ $startups->total() }}</span> startups
                </p>
            </div>
        @endif

        <!-- Сетка стартапов -->
        @if($startups->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($startups as $startup)
                    <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow duration-300">
                        <div class="p-6">
                            <!-- Заголовок стартапа -->
                            <div class="flex items-start mb-4">
                                @if($startup->logo)
                                    <img class="h-12 w-12 rounded-full" src="{{ asset('storage/' . $startup->logo) }}" alt="{{ $startup->name }}">
                                @else
                                    <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <span class="text-indigo-800 font-bold text-lg">{{ substr($startup->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div class="ml-4 flex-1">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h3 class="font-medium text-gray-900 text-lg">{{ $startup->name }}</h3>
                                            @if($startup->tagline)
                                                <p class="text-sm text-gray-500 mt-1">{{ $startup->tagline }}</p>
                                            @endif
                                        </div>
                                        @if($startup->is_verified)
                                            <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800" title="Verified startup">
                                                ✓
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Информация о создателе -->
                                    <div class="mt-2 flex items-center text-xs text-gray-500">
                                        <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $startup->user->name }}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Краткое описание -->
                            @if($startup->description)
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($startup->description, 120) }}</p>
                            @endif
                            
                            <!-- Теги и метки -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ ucfirst($startup->stage) }}
                                </span>
                                @if($startup->industry)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $startup->industry }}
                                    </span>
                                @endif
                                @if($startup->location)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $startup->location }}
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Дополнительная информация -->
                            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-4">
                                @if($startup->team_size)
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13 0h-6"/>
                                        </svg>
                                        {{ $startup->team_size }} members
                                    </div>
                                @endif
                                @if($startup->funding_amount)
                                    <div class="flex items-center">
                                        <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        ${{ number_format($startup->funding_amount) }}
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Кнопка просмотра -->
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    {{ $startup->created_at->diffForHumans() }}
                                </div>
                                <a href="{{ route('startups.public.show', $startup) }}" 
                                   class="inline-flex items-center text-indigo-600 hover:text-indigo-900 font-medium">
                                    View details
                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Сообщение, если стартапов нет -->
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No startups yet</h3>
                <p class="mt-2 text-gray-500">Be the first to add your startup to our platform!</p>
                @auth
                    <div class="mt-6">
                        <a href="{{ route('startups.create') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Your Startup
                        </a>
                    </div>
                @else
                    <div class="mt-6">
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                            Join to add startup
                        </a>
                    </div>
                @endauth
            </div>
        @endif

        <!-- Пагинация -->
        @if($startups->hasPages())
            <div class="mt-8">
                {{ $startups->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
