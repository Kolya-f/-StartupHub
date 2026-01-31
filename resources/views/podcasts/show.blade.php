@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Back Button -->
    <div class="mb-8">
        <a href="{{ route('podcasts.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-semibold">
            <i class="fas fa-arrow-left mr-2"></i> Back to Podcasts
        </a>
    </div>

    <!-- Podcast Header -->
    <div class="card overflow-hidden mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-3">
            <div class="lg:col-span-2 p-8">
                <div class="mb-6">
                    <span class="{{ $podcast['category_color'] }} text-white px-4 py-1.5 rounded-full text-sm font-bold inline-flex items-center">
                        <i class="fas fa-tag mr-2"></i> {{ $podcast['category'] }}
                    </span>
                </div>
                
                <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6">{{ $podcast['title'] }}</h1>
                
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <div class="flex items-center text-gray-600">
                        <i class="far fa-calendar mr-2"></i>
                        <span>{{ $podcast['published_at'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="far fa-clock mr-2"></i>
                        <span>{{ $podcast['duration'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-headphones mr-2"></i>
                        <span>{{ number_format($podcast['listens']) }} listens</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="far fa-heart mr-2"></i>
                        <span>{{ number_format($podcast['likes']) }} likes</span>
                    </div>
                </div>
                
                <!-- Audio Player -->
                <div class="mb-8 bg-gray-50 rounded-2xl p-6">
                    <div id="audio-player-container" class="mb-4">
                        <!-- Advanced Audio Player -->
                        <audio id="podcast-audio" preload="metadata">
                            <source src="{{ $podcast['audio_url'] }}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                        
                        <div class="space-y-4">
                            <!-- Player Controls -->
                            <div class="flex items-center justify-between">
                                <button id="play-pause" class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-600 to-pink-500 flex items-center justify-center text-white hover:scale-105 transition-transform duration-300 shadow-lg">
                                    <i id="play-icon" class="fas fa-play text-xl"></i>
                                </button>
                                
                                <div class="flex-1 mx-6">
                                    <!-- Progress Bar -->
                                    <div class="relative pt-1">
                                        <div class="overflow-hidden h-2 mb-2 text-xs flex rounded-full bg-gray-200">
                                            <div id="progress-bar" style="width: 0%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-purple-600 to-pink-500"></div>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500">
                                            <span id="current-time">0:00</span>
                                            <span id="duration">{{ $podcast['duration'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <button id="mute-btn" class="text-gray-600 hover:text-purple-600">
                                        <i id="volume-icon" class="fas fa-volume-up"></i>
                                    </button>
                                    <input id="volume-slider" type="range" min="0" max="1" step="0.1" value="1" class="w-20">
                                    <a href="{{ $podcast['audio_url'] }}" download class="text-gray-600 hover:text-purple-600" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Speed Control -->
                            <div class="flex items-center space-x-4">
                                <span class="text-sm text-gray-600">Speed:</span>
                                <div class="flex space-x-2">
                                    <button data-speed="0.5" class="speed-btn px-3 py-1 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">0.5x</button>
                                    <button data-speed="1" class="speed-btn px-3 py-1 rounded-lg bg-purple-600 text-white">1x</button>
                                    <button data-speed="1.5" class="speed-btn px-3 py-1 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">1.5x</button>
                                    <button data-speed="2" class="speed-btn px-3 py-1 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">2x</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex space-x-4">
                            <button id="like-btn" class="flex items-center px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors duration-300">
                                <i id="like-icon" class="far fa-heart mr-2"></i>
                                <span id="like-count">{{ $podcast['likes'] }}</span>
                            </button>
                            <button class="flex items-center px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors duration-300">
                                <i class="fas fa-share mr-2"></i> Share
                            </button>
                            <button class="flex items-center px-4 py-2 rounded-xl bg-gray-100 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-300">
                                <i class="fas fa-plus mr-2"></i> Save
                            </button>
                        </div>
                        
                        <div class="text-sm text-gray-500">
                            Episode: <span class="font-semibold">{{ $podcast['episode'] }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Episode Description</h3>
                    <div class="prose max-w-none text-gray-700">
                        <p class="text-lg mb-4">{{ $podcast['description'] }}</p>
                        @if(isset($podcast['full_description']))
                            {!! $podcast['full_description'] !!}
                        @endif
                    </div>
                </div>
                
                <!-- Key Points -->
                @if(isset($podcast['key_points']) && count($podcast['key_points']) > 0)
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Key Takeaways</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($podcast['key_points'] as $point)
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center">
                                    <i class="fas fa-check text-purple-600 text-xs"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-gray-700">{{ $point }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1 bg-gray-50 p-8">
                <!-- Podcast Image -->
                <div class="mb-8">
                    <img src="{{ $podcast['image_url'] }}" alt="{{ $podcast['title'] }}" 
                         class="w-full h-64 object-cover rounded-2xl shadow-lg">
                </div>
                
                <!-- Host & Guest -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Featuring</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-xl mr-4">
                                {{ $podcast['host']['avatar'] }}
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Host</div>
                                <div class="font-bold text-gray-900">{{ $podcast['host']['name'] }}</div>
                                <div class="text-sm text-gray-600">{{ $podcast['host']['title'] ?? 'Lead Podcast Producer' }}</div>
                            </div>
                        </div>
                        
                        <div class="h-px bg-gray-200"></div>
                        
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-xl mr-4">
                                {{ $podcast['guest']['avatar'] }}
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Guest</div>
                                <div class="font-bold text-gray-900">{{ $podcast['guest']['name'] }}</div>
                                <div class="text-sm text-gray-600">{{ $podcast['guest']['title'] ?? 'Industry Expert' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tags -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($podcast['tags'] as $tag)
                        <span class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-full text-sm">
                            #{{ $tag }}
                        </span>
                        @endforeach
                    </div>
                </div>
                
                <!-- Share -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Share Episode</h3>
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
                
                <!-- Related Links -->
                @if(isset($podcast['related_links']) && count($podcast['related_links']) > 0)
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Related Links</h3>
                    <div class="space-y-2">
                        @foreach($podcast['related_links'] as $link)
                        <a href="{{ $link['url'] }}" class="flex items-center text-purple-600 hover:text-purple-700">
                            <i class="fas fa-external-link-alt mr-2 text-sm"></i>
                            <span class="text-sm">{{ $link['title'] }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Subscribe -->
                <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl p-6 text-white">
                    <h3 class="font-bold text-lg mb-2">Never Miss an Episode</h3>
                    <p class="text-sm text-white/80 mb-4">Subscribe to our podcast on your favorite platform</p>
                    <div class="space-y-3">
                        <a href="#" class="flex items-center justify-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-xl hover:bg-white/30">
                            <i class="fab fa-spotify mr-2"></i> Spotify
                        </a>
                        <a href="#" class="flex items-center justify-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-xl hover:bg-white/30">
                            <i class="fab fa-apple mr-2"></i> Apple Podcasts
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Podcasts -->
    @if(isset($relatedPodcasts) && count($relatedPodcasts) > 0)
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Episodes</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedPodcasts as $related)
            <a href="{{ route('podcasts.show', $related['slug']) }}" class="card group overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <span class="{{ $related['category_color'] }} text-white px-3 py-1 rounded-full text-xs font-bold">
                            {{ $related['category'] }}
                        </span>
                        <button class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 flex items-center justify-center group-hover:from-purple-200 group-hover:to-pink-200 transition-all duration-300">
                            <i class="fas fa-play text-purple-600 text-sm"></i>
                        </button>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors duration-300 line-clamp-2">
                        {{ $related['title'] }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $related['description'] }}</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="text-sm text-gray-500">{{ $related['duration'] }}</div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-headphones mr-1"></i> {{ number_format($related['listens']) }}
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- JavaScript for Audio Player -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const audio = document.getElementById('podcast-audio');
    const playPauseBtn = document.getElementById('play-pause');
    const playIcon = document.getElementById('play-icon');
    const progressBar = document.getElementById('progress-bar');
    const currentTimeEl = document.getElementById('current-time');
    const durationEl = document.getElementById('duration');
    const volumeSlider = document.getElementById('volume-slider');
    const muteBtn = document.getElementById('mute-btn');
    const volumeIcon = document.getElementById('volume-icon');
    const likeBtn = document.getElementById('like-btn');
    const likeIcon = document.getElementById('like-icon');
    const likeCount = document.getElementById('like-count');
    const speedBtns = document.querySelectorAll('.speed-btn');
    
    let isLiked = false;
    
    // Format time (seconds to MM:SS)
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
    }
    
    // Update progress bar
    function updateProgress() {
        const percent = (audio.currentTime / audio.duration) * 100;
        progressBar.style.width = percent + '%';
        currentTimeEl.textContent = formatTime(audio.currentTime);
    }
    
    // Toggle play/pause
    playPauseBtn.addEventListener('click', () => {
        if (audio.paused) {
            audio.play();
            playIcon.classList.remove('fa-play');
            playIcon.classList.add('fa-pause');
        } else {
            audio.pause();
            playIcon.classList.remove('fa-pause');
            playIcon.classList.add('fa-play');
        }
    });
    
    // Update progress as audio plays
    audio.addEventListener('timeupdate', updateProgress);
    
    // Click on progress bar to seek
    progressBar.parentElement.addEventListener('click', (e) => {
        const rect = e.target.getBoundingClientRect();
        const percent = (e.clientX - rect.left) / rect.width;
        audio.currentTime = percent * audio.duration;
    });
    
    // Volume control
    volumeSlider.addEventListener('input', () => {
        audio.volume = volumeSlider.value;
        if (audio.volume == 0) {
            volumeIcon.classList.remove('fa-volume-up');
            volumeIcon.classList.add('fa-volume-mute');
        } else {
            volumeIcon.classList.remove('fa-volume-mute');
            volumeIcon.classList.add('fa-volume-up');
        }
    });
    
    // Mute/unmute
    muteBtn.addEventListener('click', () => {
        if (audio.volume > 0) {
            audio.volume = 0;
            volumeSlider.value = 0;
            volumeIcon.classList.remove('fa-volume-up');
            volumeIcon.classList.add('fa-volume-mute');
        } else {
            audio.volume = 0.7;
            volumeSlider.value = 0.7;
            volumeIcon.classList.remove('fa-volume-mute');
            volumeIcon.classList.add('fa-volume-up');
        }
    });
    
    // Playback speed
    speedBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const speed = parseFloat(btn.dataset.speed);
            audio.playbackRate = speed;
            
            // Update active button
            speedBtns.forEach(b => {
                b.classList.remove('bg-purple-600', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-700');
            });
            btn.classList.remove('bg-gray-100', 'text-gray-700');
            btn.classList.add('bg-purple-600', 'text-white');
        });
    });
    
    // Like button
    likeBtn.addEventListener('click', () => {
        isLiked = !isLiked;
        
        if (isLiked) {
            likeIcon.classList.remove('far');
            likeIcon.classList.add('fas', 'text-red-500');
            likeCount.textContent = parseInt(likeCount.textContent) + 1;
            likeBtn.classList.add('bg-red-50', 'text-red-600');
            likeBtn.classList.remove('bg-gray-100', 'text-gray-700');
        } else {
            likeIcon.classList.remove('fas', 'text-red-500');
            likeIcon.classList.add('far');
            likeCount.textContent = parseInt(likeCount.textContent) - 1;
            likeBtn.classList.remove('bg-red-50', 'text-red-600');
            likeBtn.classList.add('bg-gray-100', 'text-gray-700');
        }
    });
    
    // Set initial duration
    audio.addEventListener('loadedmetadata', () => {
        durationEl.textContent = formatTime(audio.duration);
    });
    
    // Auto-play next when current ends
    audio.addEventListener('ended', () => {
        playIcon.classList.remove('fa-pause');
        playIcon.classList.add('fa-play');
        // Here you could add logic to play next podcast
        alert('Episode finished! Check out related episodes below.');
    });
});
</script>

<style>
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

#volume-slider {
    -webkit-appearance: none;
    height: 4px;
    background: #e5e7eb;
    border-radius: 2px;
    outline: none;
}

#volume-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #8b5cf6;
    cursor: pointer;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
