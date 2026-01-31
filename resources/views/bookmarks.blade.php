@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Saved Articles</h1>
                    <p class="text-gray-600 mt-1">Your collection of bookmarked content</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" 
                               placeholder="Search bookmarks..." 
                               class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Filter tabs -->
        <div class="flex space-x-1 bg-gray-100 p-1 rounded-xl mb-8">
            <button class="flex-1 py-3 px-4 text-sm font-medium rounded-lg bg-white text-gray-900 shadow">
                All Articles (24)
            </button>
            <button class="flex-1 py-3 px-4 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-900">
                Courses (8)
            </button>
            <button class="flex-1 py-3 px-4 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-900">
                Podcasts (6)
            </button>
            <button class="flex-1 py-3 px-4 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-900">
                Interviews (10)
            </button>
        </div>

        <!-- Bookmarks Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['title' => 'How Startups Actually Get Bought', 'category' => 'Acquisition', 'excerpt' => 'The real process behind acquisitions and what founders need to know.', 'time' => '12 min', 'date' => 'Jan 20', 'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
                ['title' => 'SaaS Pricing Models That Work', 'category' => 'Product', 'excerpt' => 'From freemium to enterprise pricing strategies.', 'time' => '11 min', 'date' => 'Jan 18', 'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
                ['title' => 'Growth Hacking 2024', 'category' => 'Growth', 'excerpt' => 'New tactics and channels for explosive growth.', 'time' => '14 min', 'date' => 'Jan 15', 'image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
                ['title' => 'Founder Burnout Prevention', 'category' => 'Mindset', 'excerpt' => 'How to recognize and prevent burnout from destroying your startup.', 'time' => '10 min', 'date' => 'Jan 12', 'image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
                ['title' => 'Remote Team Success', 'category' => 'Startup', 'excerpt' => 'Building high-performing remote teams that outperform office-based ones.', 'time' => '13 min', 'date' => 'Jan 10', 'image' => 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
                ['title' => 'VC Fundraising Checklist', 'category' => 'Funding', 'excerpt' => 'Everything you need to prepare before approaching investors.', 'time' => '15 min', 'date' => 'Jan 8', 'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ] as $bookmark)
            <div class="bg-white rounded-xl shadow overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $bookmark['image'] }}" 
                         alt="{{ $bookmark['title'] }}" 
                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 right-4">
                        <button class="w-10 h-10 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-red-500 hover:bg-white hover:text-red-600 shadow-lg">
                            <i class="fas fa-bookmark"></i>
                        </button>
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <span class="bg-primary-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                            {{ $bookmark['category'] }}
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs text-gray-500">{{ $bookmark['date'] }}</span>
                        <span class="text-xs text-gray-500">{{ $bookmark['time'] }} read</span>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-3">{{ $bookmark['title'] }}</h3>
                    <p class="text-gray-600 text-sm mb-4">{{ $bookmark['excerpt'] }}</p>
                    <div class="flex items-center justify-between">
                        <a href="#" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                            Read Article →
                        </a>
                        <div class="flex items-center space-x-2">
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="far fa-share-square"></i>
                            </button>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Load more -->
        <div class="text-center mt-12">
            <button class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-redo mr-2"></i>
                Load More Articles
            </button>
        </div>

        <!-- Empty state (commented out) -->
        <!--
        <div class="text-center py-20">
            <div class="w-32 h-32 mx-auto mb-8 bg-gray-100 rounded-full flex items-center justify-center">
                <i class="fas fa-bookmark text-5xl text-gray-400"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">No Bookmarks Yet</h3>
            <p class="text-gray-600 max-w-md mx-auto mb-8">
                Start saving articles, courses, and podcasts to access them later from any device.
            </p>
            <a href="{{ route('articles.index') }}" 
               class="inline-flex items-center bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-bold px-8 py-3 rounded-xl">
                Explore Articles
            </a>
        </div>
        -->
    </div>
</div>
@endsection
