@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-gray-600 mt-1">Welcome back, {{ Auth::user()->name }}!</p>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                        <i class="fas fa-crown mr-1"></i>
                        Premium Member
                    </span>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                        <i class="fas fa-book-open text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Articles Read</p>
                        <p class="text-2xl font-bold text-gray-900">42</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mr-4">
                        <i class="fas fa-graduation-cap text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Courses Completed</p>
                        <p class="text-2xl font-bold text-gray-900">8</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center mr-4">
                        <i class="fas fa-bookmark text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Saved Articles</p>
                        <p class="text-2xl font-bold text-gray-900">24</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center mr-4">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Learning Hours</p>
                        <p class="text-2xl font-bold text-gray-900">156</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Continue Learning -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        @foreach([
                            ['icon' => 'fa-book-open', 'color' => 'text-blue-500', 'action' => 'Read article', 'title' => 'How Startups Actually Get Bought', 'time' => '2 hours ago'],
                            ['icon' => 'fa-graduation-cap', 'color' => 'text-green-500', 'action' => 'Completed lesson', 'title' => 'Pitch Deck Fundamentals', 'time' => 'Yesterday'],
                            ['icon' => 'fa-bookmark', 'color' => 'text-purple-500', 'action' => 'Saved article', 'title' => 'SaaS Pricing Models', 'time' => '2 days ago'],
                            ['icon' => 'fa-comment', 'color' => 'text-yellow-500', 'action' => 'Commented on', 'title' => 'Founder Mindset Discussion', 'time' => '3 days ago'],
                            ['icon' => 'fa-certificate', 'color' => 'text-red-500', 'action' => 'Earned badge', 'title' => 'Growth Expert Level 1', 'time' => '1 week ago'],
                        ] as $activity)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                                    <i class="fas {{ $activity['icon'] }} {{ $activity['color'] }}"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-900">
                                    <span class="font-medium">{{ $activity['action'] }}</span>
                                    <span class="text-gray-600">{{ $activity['title'] }}</span>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Continue Learning -->
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Continue Learning</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        @foreach([
                            ['title' => 'Startup Funding Masterclass', 'progress' => 75, 'lessons' => '12/16 lessons'],
                            ['title' => 'Product Management for Founders', 'progress' => 40, 'lessons' => '8/20 lessons'],
                            ['title' => 'Growth Hacking 2024', 'progress' => 20, 'lessons' => '4/20 lessons'],
                        ] as $course)
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $course['title'] }}</span>
                                <span class="text-sm text-gray-500">{{ $course['lessons'] }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-primary-500 to-secondary-500 h-2 rounded-full" style="width: {{ $course['progress'] }}%"></div>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('courses.index') }}" 
                                   class="inline-flex items-center text-sm text-primary-600 hover:text-primary-800">
                                    Continue Course
                                    <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommended Articles -->
        <div class="mt-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-medium text-gray-900">Recommended Articles</h3>
                <a href="{{ route('articles.index') }}" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                    View all articles
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['title' => 'Building Remote Teams', 'category' => 'Startup', 'read_time' => '8 min'],
                    ['title' => 'VC Fundraising Checklist', 'category' => 'Funding', 'read_time' => '15 min'],
                    ['title' => 'Product-Market Fit Metrics', 'category' => 'Product', 'read_time' => '12 min'],
                ] as $article)
                <div class="bg-white rounded-xl shadow overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="p-6">
                        <span class="inline-block bg-gray-100 text-gray-800 text-xs font-medium px-3 py-1 rounded-full mb-3">
                            {{ $article['category'] }}
                        </span>
                        <h4 class="font-medium text-gray-900 mb-2">{{ $article['title'] }}</h4>
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>{{ $article['read_time'] }} read</span>
                            <a href="#" class="text-primary-600 hover:text-primary-800">
                                Read →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
