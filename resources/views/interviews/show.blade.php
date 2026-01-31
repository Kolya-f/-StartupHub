@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Interview Hero -->
    <div class="relative overflow-hidden rounded-3xl mb-8">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600/20 to-purple-500/20"></div>
        <div class="absolute inset-0">
            <img src="{{ $interview['thumbnail'] }}" alt="{{ $interview['title'] }}" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
        </div>
        
        <div class="relative px-8 py-16">
            <div class="max-w-4xl mx-auto">
                <div class="mb-6">
                    <a href="{{ route('founder-interviews.index') }}" 
                       class="inline-flex items-center text-white/80 hover:text-white transition-colors duration-300">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Interviews
                    </a>
                </div>
                
                <div class="mb-6">
                    <span class="{{ $interview['category_color'] }} text-white px-4 py-1.5 rounded-full text-sm font-bold inline-flex items-center">
                        <i class="fas fa-tag mr-2"></i> {{ $interview['category'] }}
                    </span>
                    <span class="ml-3 text-white/80">
                        <i class="far fa-clock mr-1"></i> {{ $interview['duration'] }}
                    </span>
                </div>
                
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                    {{ $interview['title'] }}
                </h1>
                
                <p class="text-xl text-white/90 mb-8 max-w-3xl">
                    {{ $interview['description'] }}
                </p>
                
                <div class="flex flex-wrap items-center gap-6 text-white/80">
                    <!-- Interviewee -->
                    <div class="flex items-center">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-2xl mr-4">
                            {{ $interview['interviewee']['avatar'] }}
                        </div>
                        <div>
                            <div class="font-bold text-lg">{{ $interview['interviewee']['name'] }}</div>
                            <div class="text-sm">{{ $interview['interviewee']['role'] }}</div>
                        </div>
                    </div>
                    
                    <div class="h-10 w-px bg-white/30"></div>
                    
                    <!-- Interviewer -->
                    <div class="flex items-center">
                        <div class="text-sm mr-4">Interviewed by</div>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-gray-600 to-gray-800 flex items-center justify-center text-white font-bold mr-3">
                            {{ $interview['interviewer']['avatar'] }}
                        </div>
                        <div>
                            <div class="font-semibold">{{ $interview['interviewer']['name'] }}</div>
                            <div class="text-sm">{{ $interview['interviewer']['role'] }}</div>
                        </div>
                    </div>
                    
                    <div class="h-10 w-px bg-white/30"></div>
                    
                    <!-- Stats -->
                    <div class="flex items-center space-x-6">
                        <div class="flex items-center">
                            <i class="fas fa-eye mr-2"></i>
                            <span>{{ $interview['views'] }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="far fa-heart mr-2"></i>
                            <span>{{ number_format($interview['likes']) }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="far fa-comment mr-2"></i>
                            <span>{{ number_format($interview['comments']) }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-share mr-2"></i>
                            <span>{{ number_format($interview['shares']) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Video Player -->
                <div class="card p-8 mb-8">
                    <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden mb-6">
                        <iframe src="{{ $interview['video_url'] }}" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen
                                class="w-full h-full">
                        </iframe>
                    </div>
                    
                    <!-- Video Actions -->
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <button class="flex items-center px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium transition-colors duration-300 group">
                                <i class="far fa-heart mr-2 group-hover:text-red-500"></i>
                                {{ number_format($interview['likes']) }} Likes
                            </button>
                            <button class="flex items-center px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium transition-colors duration-300 group">
                                <i class="far fa-comment mr-2 group-hover:text-indigo-600"></i>
                                {{ number_format($interview['comments']) }} Comments
                            </button>
                            <button class="flex items-center px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium transition-colors duration-300 group">
                                <i class="fas fa-share mr-2 group-hover:text-green-600"></i>
                                {{ number_format($interview['shares']) }} Shares
                            </button>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <button class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors duration-300 group">
                                <i class="fas fa-download text-gray-600 group-hover:text-indigo-600"></i>
                            </button>
                            <button class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors duration-300 group">
                                <i class="fas fa-clipboard text-gray-600 group-hover:text-indigo-600"></i>
                            </button>
                            <button class="w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors duration-300 group">
                                <i class="fas fa-ellipsis-h text-gray-600 group-hover:text-indigo-600"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Interview Description -->
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Interview Highlights</h2>
                    <article class="prose prose-lg max-w-none">
                        {!! $interview['full_description'] !!}
                    </article>
                </div>
                
                <!-- Key Moments -->
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-star text-yellow-500 mr-3"></i>
                        Key Moments
                    </h2>
                    
                    <div class="space-y-4">
                        @foreach($keyMoments as $moment)
                        <div class="flex items-start p-4 border rounded-xl hover:bg-gray-50 transition-colors duration-300 group cursor-pointer">
                            <div class="flex-shrink-0 w-20">
                                <div class="px-3 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-center font-bold group-hover:bg-indigo-200 transition-colors duration-300">
                                    {{ $moment['time'] }}
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <div class="font-bold text-gray-900 mb-1 group-hover:text-indigo-600 transition-colors duration-300">
                                    {{ $moment['title'] }}
                                </div>
                                <p class="text-gray-600 text-sm">{{ $moment['description'] }}</p>
                            </div>
                            <div class="ml-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <i class="fas fa-play text-indigo-600"></i>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Interviewee Bio -->
                <div class="card p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">About {{ $interview['interviewee']['name'] }}</h2>
                    <div class="flex flex-col md:flex-row items-start">
                        <div class="md:w-1/3 mb-6 md:mb-0 md:mr-8">
                            <div class="w-32 h-32 rounded-2xl bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-5xl mb-6">
                                {{ $interview['interviewee']['avatar'] }}
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <div class="text-sm text-gray-500 mb-1">Company</div>
                                    <div class="font-bold text-gray-900">{{ $interview['interviewee']['company'] }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500 mb-1">Role</div>
                                    <div class="font-medium text-gray-900">{{ $interview['interviewee']['role'] }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="md:w-2/3">
                            <p class="text-gray-600 mb-6">{{ $interview['interviewee']['bio'] }}</p>
                            
                            <div class="mb-6">
                                <h3 class="font-bold text-gray-900 mb-4">Key Achievements</h3>
                                <div class="space-y-2">
                                    @foreach($interview['interviewee']['achievements'] as $achievement)
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <span class="text-gray-700">{{ $achievement }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <a href="#" class="text-indigo-600 hover:text-indigo-700 font-medium">
                                    <i class="fab fa-twitter mr-1"></i> Twitter
                                </a>
                                <a href="#" class="text-indigo-600 hover:text-indigo-700 font-medium">
                                    <i class="fab fa-linkedin mr-1"></i> LinkedIn
                                </a>
                                <a href="#" class="text-indigo-600 hover:text-indigo-700 font-medium">
                                    <i class="fas fa-globe mr-1"></i> Website
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Comments -->
                <div class="card p-8 mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">
                        <i class="far fa-comments text-indigo-600 mr-3"></i>
                        Comments ({{ number_format($interview['comments']) }})
                    </h3>
                    
                    <!-- Comment Form -->
                    <div class="mb-8">
                        <textarea placeholder="Share your thoughts on this interview..." 
                                  rows="3"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"></textarea>
                        <div class="flex justify-between items-center mt-4">
                            <div class="flex items-center space-x-2">
                                <button class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors duration-300">
                                    <i class="fas fa-smile text-gray-600"></i>
                                </button>
                                <button class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors duration-300">
                                    <i class="fas fa-image text-gray-600"></i>
                                </button>
                                <button class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors duration-300">
                                    <i class="fas fa-link text-gray-600"></i>
                                </button>
                            </div>
                            <button class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition-colors duration-300">
                                Post Comment
                            </button>
                        </div>
                    </div>
                    
                    <!-- Comments List -->
                    <div class="space-y-6">
                        @foreach([
                            ['name' => 'Alex Chen', 'avatar' => 'AC', 'time' => '2 hours ago', 'comment' => 'The story about turning down Yahoo\'s offer was mind-blowing! What conviction at such a young age.', 'likes' => 124],
                            ['name' => 'Emma Wilson', 'avatar' => 'EW', 'time' => '5 hours ago', 'comment' => 'The mobile pivot insight is pure gold. Many startups could learn from this strategic shift.', 'likes' => 89],
                            ['name' => 'David Park', 'avatar' => 'DP', 'time' => '1 day ago', 'comment' => 'The metaverse discussion was fascinating. Can\'t wait to see what Facebook builds next.', 'likes' => 67]
                        ] as $comment)
                        <div class="pb-6 border-b border-gray-100 last:border-0 last:pb-0">
                            <div class="flex items-start mb-4">
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-700 font-bold mr-4">
                                    {{ $comment['avatar'] }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <div class="font-semibold text-gray-900">{{ $comment['name'] }}</div>
                                        <div class="text-sm text-gray-500">{{ $comment['time'] }}</div>
                                    </div>
                                    <p class="text-gray-600 mt-2">{{ $comment['comment'] }}</p>
                                    <div class="flex items-center space-x-4 mt-4">
                                        <button class="flex items-center text-gray-500 hover:text-red-500 transition-colors duration-300">
                                            <i class="far fa-heart mr-1"></i> {{ $comment['likes'] }}
                                        </button>
                                        <button class="text-gray-500 hover:text-indigo-600 transition-colors duration-300">
                                            Reply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Interview Details -->
                <div class="card p-6 mb-8 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-indigo-600 mr-3"></i>
                        Interview Details
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <div class="text-sm text-gray-500 mb-1">Published</div>
                            <div class="font-medium">{{ $interview['published_date'] }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500 mb-1">Duration</div>
                            <div class="font-medium">{{ $interview['duration'] }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500 mb-1">Format</div>
                            <div class="font-medium">Video Interview</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500 mb-1">Language</div>
                            <div class="font-medium">English</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500 mb-1">Location</div>
                            <div class="font-medium">Facebook HQ, Menlo Park</div>
                        </div>
                    </div>
                    
                    <!-- Share -->
                    <div class="mt-8">
                        <h4 class="text-sm font-bold text-gray-900 mb-3">Share This Interview</h4>
                        <div class="flex items-center space-x-2">
                            <button class="flex-1 py-2 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors duration-300 flex items-center justify-center">
                                <i class="fab fa-twitter mr-2"></i> Twitter
                            </button>
                            <button class="flex-1 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors duration-300 flex items-center justify-center">
                                <i class="fab fa-linkedin mr-2"></i> LinkedIn
                            </button>
                            <button class="flex-1 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-300 flex items-center justify-center">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Related Interviews -->
                <div class="card p-6 mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-users text-indigo-600 mr-3"></i>
                        More Founder Interviews
                    </h3>
                    <div class="space-y-6">
                        @foreach($relatedInterviews as $related)
                        <div class="group">
                            <div class="flex items-start">
                                <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 mr-4">
                                    <img src="{{ $related['thumbnail'] }}" alt="{{ $related['title'] }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>
                                <div>
                                    <div class="text-xs font-medium text-gray-500 mb-1">{{ $related['category'] }}</div>
                                    <h4 class="font-semibold text-gray-900 mb-1 group-hover:text-indigo-600 transition-colors duration-300 line-clamp-2">
                                        {{ $related['title'] }}
                                    </h4>
                                    <p class="text-xs text-gray-500">{{ $related['duration'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Download Options -->
                <div class="card p-6 bg-gradient-to-br from-indigo-50 to-purple-50 border-indigo-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Download Options</h3>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center px-4 py-3 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 transition-colors duration-300">
                            <i class="fas fa-video text-indigo-600 mr-3"></i>
                            <div>
                                <div class="font-medium">Video (MP4)</div>
                                <div class="text-xs text-gray-500">720p • 450MB</div>
                            </div>
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 transition-colors duration-300">
                            <i class="fas fa-file-audio text-indigo-600 mr-3"></i>
                            <div>
                                <div class="font-medium">Audio (MP3)</div>
                                <div class="text-xs text-gray-500">High quality • 85MB</div>
                            </div>
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 rounded-lg bg-white hover:bg-gray-50 border border-gray-200 transition-colors duration-300">
                            <i class="fas fa-file-alt text-indigo-600 mr-3"></i>
                            <div>
                                <div class="font-medium">Transcript (PDF)</div>
                                <div class="text-xs text-gray-500">Full text • 2.5MB</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .prose {
        color: #374151;
    }
    
    .prose h2 {
        color: #111827;
        font-weight: 700;
        font-size: 1.875rem;
        margin-top: 2.5rem;
        margin-bottom: 1rem;
        border-left: 4px solid #4f46e5;
        padding-left: 1rem;
    }
    
    .prose h3 {
        color: #1f2937;
        font-weight: 600;
        font-size: 1.5rem;
        margin-top: 2rem;
        margin-bottom: 0.75rem;
    }
    
    .prose p {
        margin-bottom: 1.5rem;
        line-height: 1.7;
    }
    
    .prose ul {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .prose li {
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }
    
    .prose li::marker {
        color: #4f46e5;
    }
    
    .aspect-w-16 {
        position: relative;
        padding-bottom: 56.25%;
    }
    
    .aspect-w-16 iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Key moments click to seek video
    const keyMoments = document.querySelectorAll('.cursor-pointer');
    keyMoments.forEach(moment => {
        moment.addEventListener('click', function() {
            const timeText = this.querySelector('.bg-indigo-100')?.textContent;
            if (timeText) {
                // In a real app, this would seek the video to the specific time
                alert(`Would seek video to ${timeText}. In a real implementation, this would control the video player.`);
            }
        });
    });
});
</script>
@endsection
