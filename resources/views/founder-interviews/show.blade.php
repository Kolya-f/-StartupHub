@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Interview Hero -->
    <div class="bg-gradient-to-r from-blue-900 to-purple-900 text-white">
        <div class="container mx-auto px-4 py-12">
            <!-- Breadcrumb -->
            <div class="flex items-center text-sm mb-6 opacity-80">
                <a href="{{ route('founder-interviews.index') }}" class="hover:text-white/90">Interviews</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('founder-interviews.category', $interview['category_slug']) }}" class="hover:text-white/90">{{ $interview['category'] }}</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="opacity-90">{{ $interview['name'] }}</span>
            </div>
            
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col lg:flex-row items-start gap-8">
                    <!-- Left Column -->
                    <div class="lg:w-2/3">
                        <div class="mb-6">
                            <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-medium">
                                {{ $interview['category'] }}
                            </span>
                        </div>
                        
                        <h1 class="text-4xl md:text-5xl font-bold mb-6">{{ $interview['title'] }}</h1>
                        
                        <p class="text-xl mb-8 opacity-90">{{ $interview['description'] }}</p>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                            <div class="text-center">
                                <div class="text-2xl font-bold mb-1">{{ $interview['views'] }}</div>
                                <div class="text-sm opacity-80">Views</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold mb-1">{{ $interview['likes'] }}</div>
                                <div class="text-sm opacity-80">Likes</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold mb-1">{{ $interview['comments'] }}</div>
                                <div class="text-sm opacity-80">Comments</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold mb-1">{{ $interview['duration'] }}</div>
                                <div class="text-sm opacity-80">Duration</div>
                            </div>
                        </div>
                        
                        <!-- Call to Action -->
                        <div class="flex flex-wrap gap-4">
                            <a href="#watch" 
                               class="bg-white text-gray-900 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition-colors flex items-center">
                                <i class="fas fa-play mr-3"></i> Watch Full Interview
                            </a>
                            <button class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors flex items-center">
                                <i class="fas fa-heart mr-3"></i> Like
                            </button>
                            <button class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white/10 transition-colors flex items-center">
                                <i class="fas fa-share-alt mr-3"></i> Share
                            </button>
                        </div>
                    </div>
                    
                    <!-- Right Column - People -->
                    <div class="lg:w-1/3">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6">
                            <h3 class="text-lg font-bold mb-6">Featuring</h3>
                            
                            <!-- Interviewee -->
                            <div class="mb-8">
                                <div class="flex items-center mb-4">
                                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mr-4">
                                        <span class="text-2xl font-bold text-gray-900">{{ $interview['initials'] }}</span>
                                    </div>
                                    <div>
                                        <div class="font-bold text-xl">{{ $interview['name'] }}</div>
                                        <div class="text-sm opacity-80">{{ $interview['position'] }}</div>
                                    </div>
                                </div>
                                <p class="text-sm opacity-90">{{ $interview['company'] }}</p>
                            </div>
                            
                            <!-- Interviewer -->
                            <div>
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                                        <span class="font-bold">{{ $interview['interviewer_initials'] }}</span>
                                    </div>
                                    <div>
                                        <div class="font-bold">Interviewed by</div>
                                        <div class="text-lg">{{ $interview['interviewer_name'] }}</div>
                                        <div class="text-sm opacity-80">{{ $interview['interviewer_position'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left Column - Video & Content -->
                <div class="lg:w-2/3">
                    <!-- Video Player -->
                    <div id="watch" class="mb-8">
                        <div class="bg-black rounded-xl overflow-hidden shadow-2xl">
                            <div class="relative pt-[56.25%]">
                                <!-- YouTube Video Player -->
                                <iframe 
                                    src="https://www.youtube.com/embed/{{ $interview['video_id'] }}?rel=0&enablejsapi=1&controls=1&modestbranding=1&autoplay=0" 
                                    class="absolute top-0 left-0 w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                    title="{{ $interview['title'] }}">
                                </iframe>
                            </div>
                        </div>
                        
                        <!-- Video Actions -->
                        <div class="flex items-center justify-between mt-4">
                            <div class="flex items-center space-x-4">
                                <button class="flex items-center text-gray-700 hover:text-primary-600">
                                    <i class="fas fa-heart mr-2"></i> Like
                                </button>
                                <button class="flex items-center text-gray-700 hover:text-primary-600">
                                    <i class="fas fa-comment mr-2"></i> Comment
                                </button>
                                <button class="flex items-center text-gray-700 hover:text-primary-600">
                                    <i class="fas fa-share-alt mr-2"></i> Share
                                </button>
                                <button class="flex items-center text-gray-700 hover:text-primary-600">
                                    <i class="fas fa-bookmark mr-2"></i> Save
                                </button>
                            </div>
                            <div class="text-sm text-gray-500">
                                Published: {{ $interview['date'] }}
                                <span class="ml-3">
                                    <a href="{{ $interview['video_url'] }}" target="_blank" class="text-primary-600 hover:text-primary-700">
                                        <i class="fas fa-external-link-alt mr-1"></i>Open on YouTube
                                    </a>
                                </span>
                            </div>
                        </div>
                        
                        <!-- YouTube ID Info -->
                        <div class="mt-3 p-3 bg-blue-50 rounded-lg">
                            <p class="text-sm text-blue-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                YouTube Video ID: <code>{{ $interview['video_id'] }}</code>
                                <a href="{{ $interview['video_url'] }}" target="_blank" class="ml-3 text-blue-600 hover:text-blue-800 underline">
                                    <i class="fas fa-external-link-alt mr-1"></i>Direct link
                                </a>
                            </p>
                        </div>
                    </div>

                    <!-- Detailed Content -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">About This Interview</h2>
                        <div class="prose max-w-none">
                            <p>{{ $interview['description'] }}</p>
                            <p class="mt-4">{{ $interview['full_description'] }}</p>
                            
                            <h3 class="text-xl font-bold mt-8 mb-4">Key Topics Discussed</h3>
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach($interview['tags'] ?? [] as $tag)
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                    {{ $tag }}
                                </span>
                                @endforeach
                            </div>
                            
                            <h3 class="text-xl font-bold mt-8 mb-4">Interview Highlights</h3>
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <i class="fas fa-star text-yellow-500 mr-3 mt-1"></i>
                                    <span>Behind-the-scenes stories from the early days</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-star text-yellow-500 mr-3 mt-1"></i>
                                    <span>Key decisions that shaped their company's success</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-star text-yellow-500 mr-3 mt-1"></i>
                                    <span>Lessons learned from failures and challenges</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-star text-yellow-500 mr-3 mt-1"></i>
                                    <span>Advice for aspiring entrepreneurs</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Comments Section -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            Comments ({{ $interview['comments'] }})
                        </h2>
                        
                        <!-- Comment Form -->
                        <div class="mb-8">
                            <textarea 
                                class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                rows="3" 
                                placeholder="Add your comment..."></textarea>
                            <div class="flex justify-end mt-3">
                                <button class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700">
                                    Post Comment
                                </button>
                            </div>
                        </div>
                        
                        <!-- Sample Comments -->
                        <div class="space-y-6">
                            <div class="border-b border-gray-100 pb-6">
                                <div class="flex items-start mb-3">
                                    <div class="w-10 h-10 bg-gray-200 rounded-full mr-3"></div>
                                    <div>
                                        <div class="font-bold">Alex Johnson</div>
                                        <div class="text-sm text-gray-500">3 hours ago</div>
                                    </div>
                                </div>
                                <p class="text-gray-700">Amazing insights! The part about overcoming early failures really resonated with me.</p>
                            </div>
                            
                            <div class="border-b border-gray-100 pb-6">
                                <div class="flex items-start mb-3">
                                    <div class="w-10 h-10 bg-gray-200 rounded-full mr-3"></div>
                                    <div>
                                        <div class="font-bold">Sarah Miller</div>
                                        <div class="text-sm text-gray-500">1 day ago</div>
                                    </div>
                                </div>
                                <p class="text-gray-700">This interview changed my perspective on entrepreneurship. Thank you for sharing!</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Related & Info -->
                <div class="lg:w-1/3">
                    <!-- Related Interviews -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Related Interviews</h3>
                        <div class="space-y-4">
                            @foreach($relatedInterviews as $related)
                            <a href="{{ route('founder-interviews.show', $related['slug']) }}" 
                               class="block group">
                                <div class="flex items-center">
                                    <div class="w-16 h-16 flex-shrink-0 rounded-lg overflow-hidden mr-4">
                                        <img src="{{ $related['image'] }}" alt="{{ $related['title'] }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 group-hover:text-primary-600 line-clamp-2">
                                            {{ $related['title'] }}
                                        </div>
                                        <div class="text-sm text-gray-500 mt-1">{{ $related['duration'] }}</div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Interview Info -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Interview Details</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Category</span>
                                <span class="font-medium">{{ $interview['category'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration</span>
                                <span class="font-medium">{{ $interview['duration'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Published</span>
                                <span class="font-medium">{{ $interview['date'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Format</span>
                                <span class="font-medium">{{ ucfirst($interview['type']) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">YouTube ID</span>
                                <span class="font-mono text-sm">{{ $interview['video_id'] }}</span>
                            </div>
                        </div>
                        
                        <!-- Share -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h4 class="text-sm font-bold text-gray-900 mb-3">Share This Interview</h4>
                            <div class="flex space-x-3">
                                <button class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center hover:bg-blue-200">
                                    <i class="fab fa-facebook-f"></i>
                                </button>
                                <button class="w-10 h-10 bg-blue-50 text-blue-400 rounded-full flex items-center justify-center hover:bg-blue-100">
                                    <i class="fab fa-twitter"></i>
                                </button>
                                <button class="w-10 h-10 bg-red-100 text-red-600 rounded-full flex items-center justify-center hover:bg-red-200">
                                    <i class="fab fa-linkedin-in"></i>
                                </button>
                                <a href="{{ $interview['video_url'] }}" target="_blank" 
                                   class="w-10 h-10 bg-gray-100 text-gray-600 rounded-full flex items-center justify-center hover:bg-gray-200">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.prose {
    color: #374151;
    line-height: 1.75;
}
.prose p {
    margin-bottom: 1.25rem;
}
.prose h3 {
    font-size: 1.25rem;
    font-weight: 700;
    margin-top: 2rem;
    margin-bottom: 1rem;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
