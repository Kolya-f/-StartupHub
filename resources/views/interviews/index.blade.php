@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
        
        <div class="relative px-8 py-16">
            <div class="max-w-4xl mx-auto text-center">
                <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-microphone text-4xl text-white"></i>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    Founder <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Interviews</span>
                </h1>
                <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                    Exclusive conversations with the world\'s most successful entrepreneurs. Learn from their journeys, failures, and triumphs.
                </p>
                <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-xl px-6 py-3">
                    <i class="fas fa-play-circle text-white/80 mr-3 text-xl"></i>
                    <span class="text-white font-semibold">Watch Exclusive Content</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-3">
            @foreach($categories as $cat)
            <a href="{{ $cat['name'] == 'All' ? route('founder-interviews.index') : route('founder-interviews.category', strtolower($cat['name'])) }}"
               class="px-5 py-2.5 rounded-xl font-medium transition-all duration-300 {{ $cat['active'] ? 'bg-indigo-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class="fas fa-user-tie mr-2"></i> {{ $cat['name'] }}
                <span class="ml-2 text-xs opacity-75">{{ $cat['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Featured Interview -->
    @if(count($featuredInterviews) > 0)
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured <span class="bg-gradient-to-r from-indigo-600 to-purple-500 bg-clip-text text-transparent">Interview</span></h2>
                <p class="text-gray-600 mt-2">Must-watch conversation • Exclusive insights</p>
            </div>
        </div>
        
        @foreach($featuredInterviews as $interview)
        <div class="card overflow-hidden group">
            <div class="grid grid-cols-1 lg:grid-cols-3">
                <!-- Video Thumbnail -->
                <div class="lg:col-span-2 relative min-h-96 lg:min-h-full">
                    <img src="{{ $interview['thumbnail'] }}" alt="{{ $interview['title'] }}" 
                         class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    
                    <!-- Play Button -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-24 h-24 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <div class="w-20 h-20 rounded-full bg-gradient-to-r from-indigo-600 to-purple-500 flex items-center justify-center text-white">
                                <i class="fas fa-play text-2xl ml-1"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Duration -->
                    <div class="absolute bottom-6 left-6">
                        <div class="bg-black/60 backdrop-blur-sm text-white px-3 py-1.5 rounded-lg text-sm font-semibold">
                            <i class="far fa-clock mr-1"></i> {{ $interview['duration'] }}
                        </div>
                    </div>
                    
                    <!-- Views -->
                    <div class="absolute bottom-6 right-6">
                        <div class="bg-black/60 backdrop-blur-sm text-white px-3 py-1.5 rounded-lg text-sm">
                            <i class="fas fa-eye mr-1"></i> {{ $interview['views'] }}
                        </div>
                    </div>
                </div>
                
                <!-- Interview Details -->
                <div class="lg:col-span-1 p-8">
                    <div class="mb-6">
                        <span class="{{ $interview['category_color'] }} text-white px-4 py-1.5 rounded-full text-sm font-bold inline-flex items-center">
                            <i class="fas fa-tag mr-2"></i> {{ $interview['category'] }}
                        </span>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $interview['title'] }}</h3>
                    <p class="text-gray-600 mb-8">{{ $interview['description'] }}</p>
                    
                    <!-- Interviewee Info -->
                    <div class="mb-8">
                        <div class="text-sm text-gray-500 mb-3">Featuring</div>
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-2xl mr-4">
                                {{ $interview['interviewee']['avatar'] }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-lg">{{ $interview['interviewee']['name'] }}</div>
                                <div class="text-gray-600">{{ $interview['interviewee']['role'] }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Interviewer Info -->
                    <div class="mb-8">
                        <div class="text-sm text-gray-500 mb-3">Interviewed by</div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-gray-500 to-gray-700 flex items-center justify-center text-white font-bold text-lg mr-3">
                                {{ $interview['interviewer']['avatar'] }}
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">{{ $interview['interviewer']['name'] }}</div>
                                <div class="text-sm text-gray-600">{{ $interview['interviewer']['role'] }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4 mb-8">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900">{{ $interview['views'] }}</div>
                            <div class="text-xs text-gray-500">Views</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900">{{ number_format($interview['likes']) }}</div>
                            <div class="text-xs text-gray-500">Likes</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900">{{ number_format($interview['comments']) }}</div>
                            <div class="text-xs text-gray-500">Comments</div>
                        </div>
                    </div>
                    
                    <!-- Action Button -->
                    <a href="{{ route('founder-interviews.show', $interview['slug']) }}" 
                       class="w-full py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-500 text-white font-semibold hover:shadow-lg transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-play-circle mr-2"></i> Watch Full Interview
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Trending Interviews -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-fire text-red-500 mr-3"></i>
                    Trending <span class="bg-gradient-to-r from-red-500 to-orange-500 bg-clip-text text-transparent">Now</span>
                </h2>
                <p class="text-gray-600 mt-2">Most watched interviews this week</p>
            </div>
            <a href="#" class="text-indigo-600 hover:text-indigo-700 font-semibold flex items-center">
                View All Trending <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($trendingInterviews as $index => $interview)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $interview['thumbnail'] }}" alt="{{ $interview['title'] }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    
                    <!-- Trending Badge -->
                    <div class="absolute top-4 left-4">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-red-500 to-orange-500 flex items-center justify-center text-white font-bold text-sm">
                            {{ $index + 1 }}
                        </div>
                    </div>
                    
                    <!-- Play Button -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-600 to-purple-500 flex items-center justify-center text-white">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Duration -->
                    <div class="absolute bottom-4 right-4">
                        <div class="bg-black/60 backdrop-blur-sm text-white px-2 py-1 rounded text-xs">
                            {{ $interview['duration'] }}
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="{{ $interview['category_color'] }} text-white px-3 py-1 rounded-full text-xs font-bold">
                            {{ $interview['category'] }}
                        </span>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-eye mr-1"></i> {{ $interview['views'] }}
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors duration-300 line-clamp-2">
                        {{ $interview['title'] }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-6 line-clamp-2">{{ $interview['excerpt'] }}</p>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                                {{ $interview['interviewee']['avatar'] }}
                            </div>
                            <div class="text-sm text-gray-600">{{ $interview['interviewee']['name'] }}</div>
                        </div>
                        <a href="{{ route('founder-interviews.show', $interview['slug']) }}" 
                           class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center hover:bg-indigo-200 transition-colors duration-300">
                            <i class="fas fa-arrow-right text-indigo-600"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- All Interviews Grid -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">All <span class="bg-gradient-to-r from-indigo-600 to-purple-500 bg-clip-text text-transparent">Interviews</span></h2>
                <p class="text-gray-600 mt-2">Browse our complete founder interview library</p>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Sort by:</span>
                <select class="bg-gray-100 border-0 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option>Most Recent</option>
                    <option>Most Viewed</option>
                    <option>Interview Duration</option>
                </select>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($interviews as $interview)
            <div class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $interview['thumbnail'] }}" alt="{{ $interview['title'] }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Play Button -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-600 to-purple-500 flex items-center justify-center text-white">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Category -->
                    <div class="absolute top-4 left-4">
                        <span class="{{ $interview['category_color'] }} text-white px-3 py-1 rounded-full text-xs font-bold">
                            {{ $interview['category'] }}
                        </span>
                    </div>
                    
                    <!-- Duration -->
                    <div class="absolute bottom-4 right-4">
                        <div class="bg-black/60 backdrop-blur-sm text-white px-2 py-1 rounded text-xs">
                            {{ $interview['duration'] }}
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm text-gray-500">{{ $interview['published_date'] }}</span>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="far fa-heart mr-1"></i> {{ number_format($interview['likes']) }}
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-indigo-600 transition-colors duration-300 line-clamp-2">
                        {{ $interview['title'] }}
                    </h3>
                    <p class="text-gray-600 mb-6 line-clamp-2">{{ $interview['excerpt'] }}</p>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold mr-3">
                                {{ $interview['interviewee']['avatar'] }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900">{{ $interview['interviewee']['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $interview['interviewee']['company'] }}</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors duration-300 group">
                                <i class="far fa-heart text-gray-500 group-hover:text-red-500"></i>
                            </button>
                            <a href="{{ route('founder-interviews.show', $interview['slug']) }}" 
                               class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center hover:bg-indigo-200 transition-colors duration-300">
                                <i class="fas fa-play text-indigo-600 text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Interview Types -->
    <div class="mb-12">
        <div class="card p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Different Interview Formats</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Explore various styles of founder conversations</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach([
                    ['icon' => 'fas fa-video', 'title' => 'Video Interviews', 'desc' => 'Full-length video conversations with founders', 'count' => '45+ interviews'],
                    ['icon' => 'fas fa-headphones', 'title' => 'Audio Only', 'desc' => 'Listen to interviews on the go', 'count' => '30+ episodes'],
                    ['icon' => 'fas fa-file-alt', 'title' => 'Transcripts', 'desc' => 'Read full interview transcripts', 'count' => '60+ transcripts']
                ] as $format)
                <div class="text-center group">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center group-hover:from-indigo-200 group-hover:to-purple-200 transition-all duration-300">
                        <i class="{{ $format['icon'] }} text-3xl bg-gradient-to-r from-indigo-600 to-purple-500 bg-clip-text text-transparent"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $format['title'] }}</h3>
                    <p class="text-gray-600 mb-4">{{ $format['desc'] }}</p>
                    <div class="text-indigo-600 font-semibold">{{ $format['count'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="relative rounded-3xl overflow-hidden mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-500"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center mix-blend-overlay opacity-10"></div>
        
        <div class="relative px-8 py-12 text-center">
            <div class="max-w-2xl mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                    <i class="fas fa-calendar-plus text-3xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-6">Get Exclusive Access</h2>
                <p class="text-lg text-white/90 mb-8">
                    Subscribe to get early access to new interviews, behind-the-scenes content, and Q&A sessions with founders.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" 
                           placeholder="Your email address" 
                           class="flex-1 px-6 py-3 rounded-xl bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white placeholder-white/70 focus:outline-none focus:border-white/50 focus:bg-white/20 transition-all duration-300">
                    <button class="px-8 py-3 rounded-xl bg-white text-indigo-600 font-semibold hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                        Join Exclusive List
                    </button>
                </div>
                <p class="text-white/60 mt-6 text-sm">First access to new interviews • Founder Q&As • No spam</p>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Video play buttons
    const playButtons = document.querySelectorAll('.fa-play');
    playButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const card = this.closest('.card');
            if (card) {
                // Simulate opening video player
                const interviewSlug = card.querySelector('a[href*="founder-interviews/"]')?.getAttribute('href');
                if (interviewSlug) {
                    window.location.href = interviewSlug;
                }
            }
        });
    });
});
</script>
@endsection
