@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <!-- Article Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('articles.index') }}" class="text-primary-600 hover:text-primary-800 font-medium flex items-center group">
                    <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> 
                    Back to Articles
                </a>
                <div class="flex items-center space-x-4">
                    <button class="text-gray-500 hover:text-primary-600 transition-colors p-2 rounded-full hover:bg-gray-100">
                        <i class="far fa-bookmark"></i>
                    </button>
                    <button class="text-gray-500 hover:text-primary-600 transition-colors p-2 rounded-full hover:bg-gray-100">
                        <i class="fas fa-share-alt"></i>
                    </button>
                    <button class="text-gray-500 hover:text-primary-600 transition-colors p-2 rounded-full hover:bg-gray-100">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </div>

            <div class="mb-6">
                <span class="{{ $article['category_color'] ?? 'bg-primary-500' }} text-white text-sm font-bold px-3 py-1 rounded-full">
                    {{ $article['category'] ?? 'Article' }}
                </span>
            </div>

            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">{{ $article['title'] }}</h1>
            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-full bg-primary-600 flex items-center justify-center text-white font-bold text-lg">
                            {{ substr($article['author']['name'] ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-900">{{ $article['author']['name'] ?? 'Author' }}</div>
                            <div class="text-gray-600">{{ $article['author']['role'] ?? 'Contributor' }}</div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-6 text-gray-500">
                    <span class="flex items-center">
                        <i class="far fa-calendar mr-2"></i>
                        {{ $article['published_date'] ?? date('Y-m-d') }}
                    </span>
                    <span class="flex items-center">
                        <i class="far fa-clock mr-2"></i>
                        {{ $article['read_time'] ?? '10 min read' }}
                    </span>
                    <span class="flex items-center">
                        <i class="far fa-eye mr-2"></i>
                        {{ $article['views'] ?? '1.2k' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content with Sidebar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Article Content -->
            <div class="lg:w-2/3">
                <!-- Featured Image -->
                @if(isset($article['image']))
                <div class="mb-8 rounded-2xl overflow-hidden shadow-lg">
                    <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full h-auto">
                </div>
                @endif

                <!-- Article Body -->
                <div class="prose prose-lg max-w-none">
                    {!! $article['content'] ?? '<p>Article content not available.</p>' !!}
                </div>

                <!-- Article Actions -->
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-6">
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 transition-colors p-2 rounded-lg hover:bg-gray-100">
                                <i class="far fa-thumbs-up"></i>
                                <span>{{ $article['likes'] ?? '0' }} likes</span>
                            </button>
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 transition-colors p-2 rounded-lg hover:bg-gray-100">
                                <i class="far fa-comment"></i>
                                <span>{{ $article['comments'] ?? '0' }} comments</span>
                            </button>
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 transition-colors p-2 rounded-lg hover:bg-gray-100">
                                <i class="fas fa-share"></i>
                                <span>Share</span>
                            </button>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button class="text-gray-500 hover:text-gray-700 transition-colors p-2 rounded-full hover:bg-gray-100">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Author Bio -->
                <div class="mt-12 p-8 bg-gradient-to-r from-gray-50 to-white rounded-2xl border border-gray-200">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-6">
                        <div class="w-20 h-20 rounded-full bg-primary-600 flex items-center justify-center text-white font-bold text-2xl flex-shrink-0">
                            {{ substr($article['author']['name'] ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">About {{ $article['author']['name'] ?? 'the Author' }}</h3>
                            <p class="text-gray-600">{{ $article['author']['bio'] ?? 'Expert in startup development and growth strategies with years of experience helping founders build successful companies.' }}</p>
                            <div class="flex items-center space-x-4 mt-4">
                                <a href="#" class="text-primary-600 hover:text-primary-800">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-primary-600 hover:text-primary-800">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="#" class="text-primary-600 hover:text-primary-800">
                                    <i class="fas fa-globe"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Articles -->
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Related Articles</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedArticles as $related)
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                            <img src="{{ $related['image'] }}" alt="{{ $related['title'] }}" class="w-full h-48 object-cover">
                            <div class="p-6">
                                <span class="text-xs font-medium text-primary-600 bg-primary-50 px-2 py-1 rounded mb-3 inline-block">
                                    {{ $related['category'] }}
                                </span>
                                <h4 class="font-bold text-gray-900 mb-2 line-clamp-2">
                                    <a href="#" class="hover:text-primary-600">{{ $related['title'] }}</a>
                                </h4>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $related['excerpt'] }}</p>
                                <div class="flex items-center text-sm text-gray-500">
                                    <span>{{ $related['read_time'] }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar with Slider Articles -->
            <div class="lg:w-1/3">
                <!-- Slider Articles Sidebar -->
                <div class="sticky top-24">
                    <div class="mb-8" x-data="{ currentSideSlide: 0, sideSlides: {{ count($sliderArticles) }} }">
                        <div class="bg-gradient-to-b from-gray-900 to-gray-800 rounded-2xl overflow-hidden">
                            <!-- Sidebar Header -->
                            <div class="p-6 border-b border-gray-700">
                                <h3 class="text-xl font-bold text-white flex items-center">
                                    <i class="fas fa-star mr-3 text-yellow-400"></i>
                                    Featured Articles
                                </h3>
                                <p class="text-gray-300 text-sm mt-1">Must-read articles from our editors</p>
                            </div>
                            
                            <!-- Slides Container -->
                            <div class="relative h-[400px]">
                                @foreach($sliderArticles as $index => $article)
                                <div x-show="currentSideSlide === {{ $index }}" 
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     x-transition:leave="transition ease-in duration-200"
                                     x-transition:leave-start="opacity-100"
                                     x-transition:leave-end="opacity-0"
                                     class="absolute inset-0 p-6">
                                    <div class="relative h-full">
                                        <!-- Article Image -->
                                        <div class="h-40 rounded-xl overflow-hidden mb-4">
                                            <img src="{{ $article['image'] }}" 
                                                 alt="{{ $article['title'] }}" 
                                                 class="w-full h-full object-cover">
                                            <div class="absolute top-3 left-3">
                                                <span class="{{ $article['category_color'] }} text-white text-xs font-bold px-2 py-1 rounded">
                                                    {{ $article['category'] }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Article Content -->
                                        <h4 class="text-lg font-bold text-white mb-3 line-clamp-2">
                                            {{ $article['title'] }}
                                        </h4>
                                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">{{ $article['excerpt'] }}</p>
                                        
                                        <!-- Author & Meta -->
                                        <div class="absolute bottom-0 left-6 right-6">
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold mr-3">
                                                        {{ substr($article['author']['name'], 0, 1) }}
                                                    </div>
                                                    <div class="text-sm">
                                                        <div class="text-white">{{ $article['author']['name'] }}</div>
                                                        <div class="text-gray-400">{{ $article['published_date'] }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="{{ route('articles.show', $article['slug']) }}" 
                                               class="block w-full bg-white/10 hover:bg-white/20 text-white text-center py-3 rounded-lg transition-colors border border-white/20">
                                                Read Article
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Navigation -->
                            <div class="p-6 border-t border-gray-700">
                                <div class="flex items-center justify-between">
                                    <div class="flex space-x-2">
                                        @foreach($sliderArticles as $index => $article)
                                        <button @click="currentSideSlide = {{ $index }}"
                                                :class="{ 'bg-white': currentSideSlide === {{ $index }}, 'bg-white/30': currentSideSlide !== {{ $index }} }"
                                                class="w-2 h-2 rounded-full transition-colors"></button>
                                        @endforeach
                                    </div>
                                    <div class="flex space-x-2">
                                        <button @click="currentSideSlide = currentSideSlide === 0 ? sideSlides - 1 : currentSideSlide - 1"
                                                class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
                                            <i class="fas fa-chevron-left text-xs"></i>
                                        </button>
                                        <button @click="currentSideSlide = currentSideSlide === sideSlides - 1 ? 0 : currentSideSlide + 1"
                                                class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
                                            <i class="fas fa-chevron-right text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Newsletter Signup -->
                    <div class="bg-gradient-to-br from-primary-600 to-secondary-600 rounded-2xl p-6 text-white mb-8">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-newspaper text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Weekly Insights</h3>
                            <p class="text-primary-100 text-sm">Get the best articles delivered to your inbox</p>
                        </div>
                        <div class="space-y-4">
                            <input type="email" placeholder="Your email address" 
                                   class="w-full px-4 py-3 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white">
                            <button class="w-full bg-white text-primary-600 font-bold py-3 rounded-lg hover:bg-gray-100 transition-colors">
                                Subscribe Now
                            </button>
                        </div>
                        <p class="text-center text-primary-200 text-xs mt-4">
                            <i class="fas fa-lock mr-1"></i>
                            No spam. Unsubscribe anytime.
                        </p>
                    </div>

                    <!-- Popular Tags -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Popular Topics</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Funding', 'Product', 'Growth', 'Marketing', 'Team', 'Strategy', 'Startup', 'VC', 'SaaS', 'MVP'] as $tag)
                            <a href="#" class="px-3 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition-colors">
                                {{ $tag }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-gray-900 to-gray-800 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h2 class="text-3xl font-bold mb-4">Ready to Take Your Startup to the Next Level?</h2>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                Join thousands of founders who are already using our platform to build, grow, and scale their startups.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('get-started') }}" 
                   class="bg-white text-gray-900 font-bold px-8 py-4 rounded-xl hover:bg-gray-100 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl">
                    Start Free Trial
                </a>
                <a href="{{ route('courses.index') }}" 
                   class="bg-transparent border-2 border-white text-white font-bold px-8 py-4 rounded-xl hover:bg-white/10 transition-all duration-300">
                    Explore Courses
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .prose {
        color: #374151;
        font-size: 1.125rem;
        line-height: 1.75;
    }
    .prose h2 {
        color: #111827;
        font-size: 2rem;
        font-weight: 700;
        margin-top: 2.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e5e7eb;
    }
    .prose h3 {
        color: #111827;
        font-size: 1.5rem;
        font-weight: 600;
        margin-top: 2rem;
        margin-bottom: 0.75rem;
    }
    .prose p {
        margin-bottom: 1.5rem;
        line-height: 1.8;
    }
    .prose ul, .prose ol {
        margin-bottom: 1.5rem;
        padding-left: 1.5rem;
    }
    .prose li {
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }
    .prose table {
        width: 100%;
        margin-bottom: 1.5rem;
        border-collapse: collapse;
    }
    .prose th {
        background-color: #f9fafb;
        font-weight: 600;
        text-align: left;
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
    }
    .prose td {
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
    }
    .prose .lead {
        font-size: 1.25rem;
        color: #4b5563;
        font-weight: 500;
        margin-bottom: 2rem;
    }
    .prose blockquote {
        border-left: 4px solid #3b82f6;
        padding-left: 1.5rem;
        margin-left: 0;
        color: #4b5563;
        font-style: italic;
    }
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
    }
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
    .line-clamp-3 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
    }
</style>
@endsection
