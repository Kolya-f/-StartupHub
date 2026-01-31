@extends('layouts.public')

@section('title', 'Search Results')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Search Results</h1>
            <p class="mt-2 text-gray-600">Showing results for: "<span class="font-semibold">{{ $query }}</span>"</p>
            
            <!-- Search Form -->
            <form method="GET" action="{{ route('search') }}" class="mt-4">
                <div class="flex">
                    <input type="text" name="q" value="{{ $query }}" 
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Search startups, articles...">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-r-lg hover:bg-indigo-700 transition">
                        Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Results -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Startups Results -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900">Startups ({{ $startups->total() }})</h2>
                    @if($startups->count() > 0)
                        <a href="{{ route('startups.public.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                            View all →
                        </a>
                    @endif
                </div>

                @if($startups->count() > 0)
                    <div class="space-y-4">
                        @foreach($startups as $startup)
                            <div class="bg-white rounded-lg shadow p-4">
                                <div class="flex items-center">
                                    @if($startup->logo)
                                        <img class="h-12 w-12 rounded-full" src="{{ asset('storage/' . $startup->logo) }}" alt="{{ $startup->name }}">
                                    @else
                                        <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <span class="text-indigo-800 font-bold">{{ substr($startup->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <h3 class="font-medium text-gray-900">{{ $startup->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $startup->tagline }}</p>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ ucfirst($startup->stage) }}
                                    </span>
                                    @if($startup->industry)
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $startup->industry }}
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('startups.public.show', $startup) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                        View details →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow p-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No startups found</h3>
                        <p class="mt-1 text-sm text-gray-500">Try different search terms</p>
                    </div>
                @endif
            </div>

            <!-- Articles Results -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900">Articles ({{ $articles->total() }})</h2>
                    @if($articles->count() > 0)
                        <a href="{{ route('articles.public.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                            View all →
                        </a>
                    @endif
                </div>

                @if($articles->count() > 0)
                    <div class="space-y-4">
                        @foreach($articles as $article)
                            <div class="bg-white rounded-lg shadow p-4">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $article->user->name }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $article->published_at->format('M d, Y') }}
                                    </span>
                                </div>
                                <h3 class="mt-2 font-medium text-gray-900">{{ $article->title }}</h3>
                                <p class="mt-1 text-sm text-gray-600">{{ Str::limit($article->excerpt, 100) }}</p>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex space-x-2">
                                        @foreach($article->categories->take(2) as $category)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ $category->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('articles.public.show', $article) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                        Read →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow p-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No articles found</h3>
                        <p class="mt-1 text-sm text-gray-500">Try different search terms</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Pagination -->
        @if($startups->hasPages() || $articles->hasPages())
            <div class="mt-8">
                <div class="flex justify-between items-center">
                    <div>
                        @if($startups->hasPages())
                            <div class="text-sm text-gray-700">
                                Showing {{ $startups->firstItem() }} to {{ $startups->lastItem() }} of {{ $startups->total() }} startups
                            </div>
                        @endif
                    </div>
                    <div>
                        @if($startups->hasPages())
                            {{ $startups->links() }}
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
