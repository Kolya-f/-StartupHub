@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white">
    <!-- Header -->
    <div class="border-b border-gray-200">
        <div class="container mx-auto px-4 py-8">
            <!-- Breadcrumb -->
            <div class="flex items-center text-sm text-gray-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <a href="{{ route('courses.index') }}" class="hover:text-primary-600">Courses</a>
                <i class="fas fa-chevron-right mx-2 text-xs"></i>
                <span class="text-gray-900 font-medium">{{ $course['title'] }}</span>
            </div>
            
            <!-- Course Header -->
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-8">
                <!-- Left Column -->
                <div class="lg:w-2/3">
                    <div class="mb-6">
                        <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ $course['title'] }}</h1>
                        <p class="text-lg text-gray-600 mb-6">{{ $course['description'] ?? 'Master essential startup skills with this comprehensive course.' }}</p>
                        
                        <!-- Progress Bar -->
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">
                                    {{ $course['completed_lessons'] ?? 0 }} of {{ $course['total_lessons'] ?? 0 }} lessons completed
                                </span>
                                <span class="text-sm font-medium text-gray-700">{{ $course['progress'] ?? 0 }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-primary-600 h-2.5 rounded-full" style="width: {{ $course['progress'] ?? 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Action Card -->
                <div class="lg:w-1/3">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 sticky top-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Course Progress</h3>
                        <div class="mb-6">
                            <div class="text-3xl font-bold text-gray-900 mb-2">{{ $course['progress'] ?? 0 }}%</div>
                            <div class="text-sm text-gray-600">
                                {{ $course['completed_lessons'] ?? 0 }} of {{ $course['total_lessons'] ?? 0 }} lessons
                            </div>
                        </div>
                        
                        @if($isLoggedIn)
                            @if($course['completed_lessons'] > 0)
                            <a href="{{ route('courses.begin', $course['id']) }}" 
                               class="w-full bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition-colors flex items-center justify-center mb-3">
                                <i class="fas fa-play mr-2"></i> Continue Course
                            </a>
                            @else
                            <a href="{{ route('courses.begin', $course['id']) }}" 
                               class="w-full bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition-colors flex items-center justify-center mb-3">
                                <i class="fas fa-play mr-2"></i> Start Course
                            </a>
                            @endif
                            <a href="{{ route('courses.lesson', ['id' => $course['id'], 'lessonId' => $course['first_lesson_id'] ?? 1]) }}" 
                               class="w-full border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition-colors flex items-center justify-center">
                                <i class="fas fa-redo mr-2"></i> Start from Beginning
                            </a>
                        @else
                            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-4">
                                <h4 class="font-bold text-blue-800 mb-2">Become a Member</h4>
                                <p class="text-blue-700 text-sm mb-3">Get full access to this course with progress tracking, certificates, and more.</p>
                                <a href="{{ route('register') }}" class="block text-center bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors text-sm">
                                    Join Now
                                </a>
                            </div>
                            <div class="text-center">
                                <p class="text-gray-600 text-sm mb-2">Already a member?</p>
                                <a href="{{ route('login') }}" class="text-primary-600 font-semibold hover:underline">
                                    Login to continue
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Sidebar - Course Navigation -->
            <div class="lg:w-1/4">
                <div class="sticky top-6">
                    <!-- Course Modules -->
                    <nav class="mb-8">
                        <h3 class="font-bold text-gray-900 mb-4 text-lg">Course Modules</h3>
                        <div class="space-y-1">
                            @foreach($course['modules'] ?? [] as $moduleIndex => $module)
                            <div class="mb-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-semibold text-gray-900">{{ $module['title'] }}</h4>
                                    <span class="text-xs text-gray-500">{{ count($module['lessons']) }} lessons</span>
                                </div>
                                <div class="space-y-2 pl-2 border-l-2 border-gray-200">
                                    @foreach($module['lessons'] as $lessonIndex => $lesson)
                                    @php
                                        $isCurrent = isset($currentLesson) && $currentLesson['id'] == $lesson['id'];
                                        $isCompleted = $lesson['completed'] ?? false;
                                    @endphp
                                    <a href="{{ route('courses.lesson', ['id' => $course['id'], 'lessonId' => $lesson['id']]) }}" 
                                       class="block py-2 px-3 rounded-lg transition-colors {{ $isCurrent ? 'bg-primary-50 text-primary-700 border-l-2 border-primary-600 -ml-2' : ($isCompleted ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'text-gray-700 hover:bg-gray-100') }}">
                                        <div class="flex items-center">
                                            @if($isCompleted)
                                            <i class="fas fa-check-circle text-green-500 mr-3 text-sm"></i>
                                            @else
                                            <div class="w-5 h-5 rounded-full border border-gray-300 mr-3 flex items-center justify-center">
                                                <span class="text-xs text-gray-500">{{ $lessonIndex + 1 }}</span>
                                            </div>
                                            @endif
                                            <div class="flex-1">
                                                <div class="font-medium">{{ $lesson['title'] }}</div>
                                                <div class="text-xs text-gray-500 mt-1">{{ $lesson['duration'] }}</div>
                                            </div>
                                            @if($isCurrent)
                                            <i class="fas fa-play text-primary-600 ml-2"></i>
                                            @endif
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </nav>

                    <!-- Related Courses -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="font-bold text-gray-900 mb-4">More Courses</h3>
                        <div class="space-y-4">
                            <a href="{{ route('courses.show', 3) }}" class="block p-3 border border-gray-200 rounded-lg hover:border-primary-300 transition-colors">
                                <div class="font-medium text-gray-900">Pitch Deck Bootcamp</div>
                                <div class="text-sm text-gray-500 mt-1">Build an investor-ready pitch deck</div>
                            </a>
                            <a href="{{ route('courses.show', 2) }}" class="block p-3 border border-gray-200 rounded-lg hover:border-primary-300 transition-colors">
                                <div class="font-medium text-gray-900">Finding Investors</div>
                                <div class="text-sm text-gray-500 mt-1">Connect with angel investors and VCs</div>
                            </a>
                            <a href="{{ route('courses.show', 1) }}" class="block p-3 border border-gray-200 rounded-lg hover:border-primary-300 transition-colors">
                                <div class="font-medium text-gray-900">Idea Validation Bootcamp</div>
                                <div class="text-sm text-gray-500 mt-1">Validate your startup idea</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="lg:w-3/4">
                @if(isset($currentLesson) && $currentLesson)
                @php
                    $lesson = $currentLesson; // Alias for compatibility
                @endphp
                <!-- Lesson Content -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <!-- Lesson Header -->
                    <div class="border-b border-gray-200 px-8 py-6">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center mb-2">
                                    @foreach($course['modules'] ?? [] as $module)
                                        @php
                                            $lessonIds = array_column($module['lessons'], 'id');
                                        @endphp
                                        @if(in_array($lesson['id'], $lessonIds))
                                            <span class="text-sm font-medium text-primary-600 bg-primary-50 px-3 py-1 rounded-full">
                                                {{ $module['title'] }}
                                            </span>
                                            @break
                                        @endif
                                    @endforeach
                                    <span class="mx-3 text-gray-300">•</span>
                                    <span class="text-sm text-gray-500">{{ $lesson['duration'] }}</span>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900">{{ $lesson['title'] }}</h2>
                                <p class="text-gray-600 mt-2">{{ $lesson['description'] ?? 'Learn essential concepts in this lesson.' }}</p>
                            </div>
                            @if($isLoggedIn && ($lesson['completed'] ?? false))
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                                <span class="font-medium text-green-700">Completed</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Video Player -->
                    <div class="p-8">
                        <div class="mb-8">
                            <div class="relative pt-[56.25%] bg-gray-900 rounded-lg overflow-hidden shadow-lg">
                                <!-- YouTube Player -->
                                @if(!empty($lesson['youtube_id']))
                                <iframe 
                                    src="https://www.youtube.com/embed/{{ $lesson['youtube_id'] }}?rel=0&enablejsapi=1&controls=1&modestbranding=1&autoplay=0" 
                                    class="absolute top-0 left-0 w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                    title="{{ $lesson['title'] }}">
                                </iframe>
                                @else
                                <!-- Fallback to test video -->
                                <iframe 
                                    src="https://www.youtube.com/embed/ta4xgd4naM8?rel=0&enablejsapi=1&controls=1&modestbranding=1&autoplay=0" 
                                    class="absolute top-0 left-0 w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                    title="{{ $lesson['title'] }}">
                                </iframe>
                                @endif
                            </div>
                            <div class="flex justify-between items-center mt-4">
                                <div class="text-sm text-gray-500">
                                    <i class="fas fa-video mr-1"></i> Video Lesson
                                    @if(!empty($lesson['youtube_id']))
                                    <span class="ml-2 text-xs bg-gray-100 px-2 py-1 rounded">ID: {{ substr($lesson['youtube_id'], 0, 8) }}...</span>
                                    @endif
                                </div>
                                @if($isLoggedIn && !($lesson['completed'] ?? false))
                                <button 
                                    onclick="markLessonCompleted('{{ $course['id'] }}', '{{ $lesson['id'] }}')"
                                    class="bg-green-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-green-700 transition-colors flex items-center">
                                    <i class="fas fa-check mr-2"></i> Mark as Completed
                                </button>
                                @endif
                            </div>
                        </div>

                        <!-- Lesson Content -->
                        <div class="prose max-w-none">
                            {!! $lesson['content'] ?? '<p class="text-gray-500">This lesson covers essential concepts and practical applications. Watch the video above for detailed instruction.</p>' !!}
                            
                            <!-- Example Tasks -->
                            <div class="mt-8">
                                <h4 class="text-lg font-bold text-gray-900 mb-3">Practice Exercise</h4>
                                <div class="space-y-3">
                                    <div class="flex items-start p-4 border border-gray-200 rounded-lg bg-gray-50">
                                        <div class="mr-3 mt-1">
                                            <div class="w-6 h-6 rounded-full border-2 border-primary-500 flex items-center justify-center">
                                                <i class="fas fa-pen text-primary-500 text-xs"></i>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900">Apply What You Learned</div>
                                            <div class="text-sm text-gray-600 mt-1">
                                                Take 15 minutes to apply the concepts from this lesson to your own startup or project. Write down 3 key insights you gained.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lesson Navigation -->
                    <div class="border-t border-gray-200 px-8 py-6 bg-gray-50">
                        <div class="flex justify-between">
                            @if($prevLesson)
                            <a href="{{ route('courses.lesson', ['id' => $course['id'], 'lessonId' => $prevLesson['id']]) }}" 
                               class="px-5 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-white transition-colors flex items-center">
                                <i class="fas fa-arrow-left mr-3"></i>
                                <div>
                                    <div class="text-xs text-gray-500">Previous</div>
                                    <div class="font-medium">{{ $prevLesson['title'] }}</div>
                                </div>
                            </a>
                            @else
                            <a href="{{ route('courses.show', $course['id']) }}" 
                               class="px-5 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-white transition-colors flex items-center">
                                <i class="fas fa-list mr-3"></i>
                                <div>
                                    <div class="text-xs text-gray-500">Back to</div>
                                    <div class="font-medium">Course Overview</div>
                                </div>
                            </a>
                            @endif

                            @if($nextLesson)
                            <a href="{{ route('courses.lesson', ['id' => $course['id'], 'lessonId' => $nextLesson['id']]) }}" 
                               class="px-5 py-3 bg-primary-600 text-white rounded-lg font-semibold hover:bg-primary-700 transition-colors flex items-center">
                                <div class="text-right mr-3">
                                    <div class="text-xs opacity-90">Next</div>
                                    <div class="font-medium">{{ $nextLesson['title'] }}</div>
                                </div>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            @else
                            <a href="{{ route('courses.show', $course['id']) }}" 
                               class="px-5 py-3 bg-primary-600 text-white rounded-lg font-semibold hover:bg-primary-700 transition-colors flex items-center">
                                <i class="fas fa-trophy mr-3"></i>
                                Complete Course
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Debug Info -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="text-sm text-blue-800">
                        <div class="font-medium mb-2">Video Information:</div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            <div>Course: {{ $course['title'] }} (ID: {{ $course['id'] }})</div>
                            <div>Lesson: {{ $lesson['title'] }} (ID: {{ $lesson['id'] }})</div>
                            <div>YouTube ID: <code>{{ $lesson['youtube_id'] ?? 'Not set' }}</code></div>
                            <div>
                                @if(!empty($lesson['youtube_id']))
                                <a href="https://youtu.be/{{ $lesson['youtube_id'] }}" target="_blank" class="text-blue-600 hover:text-blue-800 underline">
                                    <i class="fas fa-external-link-alt mr-1"></i>Open on YouTube
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- Course Overview -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Course Overview</h2>
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-6">
                        <h3 class="text-lg font-bold text-blue-800 mb-3">What You'll Learn</h3>
                        <p class="text-blue-700 mb-4">{{ $course['description'] ?? 'This course will guide you through essential startup concepts and practical applications.' }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span class="text-gray-700">Practical skills and techniques</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span class="text-gray-700">Real-world examples and case studies</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span class="text-gray-700">Interactive exercises and tasks</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span class="text-gray-700">Certificate of completion</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Modules Overview -->
                <div class="space-y-8">
                    @foreach($course['modules'] ?? [] as $module)
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xl font-bold text-gray-900">{{ $module['title'] }}</h3>
                                <span class="text-sm text-gray-500">{{ count($module['lessons']) }} lessons</span>
                            </div>
                            @if(!empty($module['description']))
                            <p class="text-gray-600 mt-2">{{ $module['description'] }}</p>
                            @endif
                        </div>
                        
                        <div class="divide-y divide-gray-200">
                            @foreach($module['lessons'] as $lesson)
                            <a href="{{ route('courses.lesson', ['id' => $course['id'], 'lessonId' => $lesson['id']]) }}" 
                               class="block px-6 py-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center">
                                    <div class="mr-4">
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-primary-50">
                                            <i class="fas fa-play text-gray-500 group-hover:text-primary-500"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="font-medium text-gray-900">{{ $lesson['title'] }}</h4>
                                                <p class="text-sm text-gray-500 mt-1">{{ $lesson['description'] ?? 'Learn important concepts in this lesson.' }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-sm text-gray-500">{{ $lesson['duration'] }}</span>
                                                @if($isLoggedIn && ($lesson['completed'] ?? false))
                                                <div class="mt-1">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check mr-1"></i> Completed
                                                    </span>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Course Stats -->
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-gray-900 mb-2">{{ $course['total_lessons'] ?? 0 }}</div>
                        <div class="text-gray-600">Total Lessons</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-gray-900 mb-2">{{ $course['duration'] ?? 'N/A' }}</div>
                        <div class="text-gray-600">Total Duration</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 text-center">
                        <div class="text-3xl font-bold text-gray-900 mb-2">{{ $course['modules'] ? count($course['modules']) : 0 }}</div>
                        <div class="text-gray-600">Learning Modules</div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($isLoggedIn)
<script>
function markLessonCompleted(courseId, lessonId) {
    fetch('/courses/mark-lesson-completed', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            course_id: courseId,
            lesson_id: lessonId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Network error');
        console.error('Error:', error);
    });
}
</script>
@endif

<style>
.prose {
    color: #374151;
    line-height: 1.75;
}
.prose h3 {
    font-size: 1.25rem;
    font-weight: 700;
    margin-top: 2rem;
    margin-bottom: 1rem;
}
.prose h4 {
    font-size: 1.125rem;
    font-weight: 600;
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
}
.prose p {
    margin-bottom: 1.25rem;
}
.prose ul {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-bottom: 1.25rem;
}
.prose li {
    margin-bottom: 0.5rem;
}
</style>
@endsection
