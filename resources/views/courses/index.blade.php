@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <!-- Hero Section -->
    <div class="container mx-auto px-4 mb-12">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Startup Courses</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                Master essential startup skills with our comprehensive courses. Learn from industry experts and build your entrepreneurial knowledge.
            </p>
            
            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-2xl mx-auto mb-12">
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary-600 mb-1">{{ count($courses) }}+</div>
                    <div class="text-gray-600">Courses</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary-600 mb-1">50+</div>
                    <div class="text-gray-600">Lessons</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary-600 mb-1">10k+</div>
                    <div class="text-gray-600">Students</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary-600 mb-1">4.9</div>
                    <div class="text-gray-600">Avg Rating</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($courses as $course)
            <div class="card group overflow-hidden hover:shadow-2xl transition-all duration-500">
                <!-- Course Image -->
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ $course['image'] }}" alt="{{ $course['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    
                    <!-- Course Level Badge -->
                    <div class="absolute top-4 left-4">
                        @php
                            // Determine level based on progress or random
                            $levels = ['Beginner', 'Intermediate', 'Advanced'];
                            $level = $levels[array_rand($levels)];
                        @endphp
                        @if($level == 'Beginner')
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">BEGINNER</span>
                        @elseif($level == 'Intermediate')
                        <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-bold">INTERMEDIATE</span>
                        @else
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">ADVANCED</span>
                        @endif
                    </div>
                    
                    <!-- Progress Overlay -->
                    <div class="absolute bottom-4 left-4 right-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-white text-sm font-medium">{{ $course['progress'] }}% Complete</span>
                            <span class="text-white/80 text-sm">{{ $course['completed_lessons'] }}/{{ $course['total_lessons'] }} lessons</span>
                        </div>
                        <div class="w-full bg-white/30 rounded-full h-2">
                            <div class="bg-primary-500 h-2 rounded-full" style="width: {{ $course['progress'] }}%"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Course Content -->
                <div class="p-6 bg-white">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center text-gray-500 text-sm">
                            <i class="fas fa-clock mr-1"></i>
                            <span>{{ $course['duration'] }}</span>
                        </div>
                        <div class="flex items-center text-gray-500 text-sm">
                            <i class="fas fa-layer-group mr-1"></i>
                            <span>{{ $course['modules'] }} modules</span>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition-colors">
                        <a href="{{ route('courses.show', $course['id']) }}">{{ $course['title'] }}</a>
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $course['description'] }}</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center">
                            @if($isLoggedIn && $course['progress'] > 0)
                            <a href="{{ route('courses.show', $course['id']) }}" 
                               class="bg-primary-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-primary-700 transition-colors text-sm">
                                <i class="fas fa-play mr-1"></i> Continue
                            </a>
                            @else
                            <a href="{{ route('courses.show', $course['id']) }}" 
                               class="bg-primary-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-primary-700 transition-colors text-sm">
                                <i class="fas fa-play mr-1"></i> Start Course
                            </a>
                            @endif
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-gray-900">Free</div>
                            <div class="text-sm text-gray-500 line-through">$99</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl p-8 md:p-12 text-center text-white mb-12">
            <div class="max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Master Startup Skills?</h2>
                <p class="text-xl mb-8 opacity-90">Join thousands of entrepreneurs who have accelerated their startup journey with our courses.</p>
                
                @if($isLoggedIn)
                <a href="{{ route('courses.show', $courses[0]['id'] ?? 1) }}" 
                   class="inline-flex items-center bg-white text-primary-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-colors shadow-lg">
                    <i class="fas fa-rocket mr-3"></i> Start Learning Now
                </a>
                @else
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center bg-white text-primary-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-colors shadow-lg">
                        <i class="fas fa-user-plus mr-3"></i> Join Free
                    </a>
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white/10 transition-colors">
                        <i class="fas fa-sign-in-alt mr-3"></i> Sign In
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Features -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Why Learn With Us</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-play-circle text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Video Lessons</h3>
                    <p class="text-gray-600">Learn from expert instructors through high-quality video content and practical examples.</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-tasks text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Interactive Exercises</h3>
                    <p class="text-gray-600">Apply what you learn with hands-on exercises and real-world projects.</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-certificate text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Certification</h3>
                    <p class="text-gray-600">Earn certificates to showcase your skills and boost your professional profile.</p>
                </div>
            </div>
        </div>

        <!-- Learning Paths -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-8">Recommended Learning Paths</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">For Early-Stage Founders</h3>
                    <div class="space-y-4 mb-6">
                        @foreach(array_slice($courses, 0, 3) as $course)
                        <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition-colors">
                            <div class="w-10 h-10 bg-primary-50 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-graduation-cap text-primary-600"></i>
                            </div>
                            <div class="flex-1">
                                <a href="{{ route('courses.show', $course['id']) }}" class="font-medium text-gray-900 hover:text-primary-600">{{ $course['title'] }}</a>
                                <div class="text-sm text-gray-500">{{ $course['completed_lessons'] }}/{{ $course['total_lessons'] }} lessons</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">{{ $course['progress'] }}%</div>
                                <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-primary-600 h-1.5 rounded-full" style="width: {{ $course['progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('courses.show', $courses[0]['id'] ?? 1) }}" class="text-primary-600 font-semibold hover:text-primary-700">
                        Start this path <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">For Fundraising</h3>
                    <div class="space-y-4 mb-6">
                        @foreach(array_slice($courses, 1, 3) as $course)
                        <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition-colors">
                            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-chart-line text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <a href="{{ route('courses.show', $course['id']) }}" class="font-medium text-gray-900 hover:text-green-600">{{ $course['title'] }}</a>
                                <div class="text-sm text-gray-500">{{ $course['completed_lessons'] }}/{{ $course['total_lessons'] }} lessons</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900">{{ $course['progress'] }}%</div>
                                <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-green-600 h-1.5 rounded-full" style="width: {{ $course['progress'] }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('courses.show', $courses[1]['id'] ?? 2) }}" class="text-green-600 font-semibold hover:text-green-700">
                        Start this path <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    background: white;
    border-radius: 1rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    transform: translateY(-4px);
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
