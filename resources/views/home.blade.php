@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl p-8 mb-8 text-white">
            <div class="max-w-2xl">
                <h1 class="text-4xl font-bold mb-4">Welcome to Startups Platform</h1>
                <p class="text-xl mb-6 opacity-90">Learn, build, and launch your startup with our comprehensive courses and resources.</p>
                <a href="{{ route('courses.index') }}" class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-medium hover:bg-gray-100 transition-colors duration-300">
                    Browse Courses
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="text-sm font-medium text-gray-500 mb-2">Total Courses</div>
                <div class="text-3xl font-bold text-gray-900">3</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="text-sm font-medium text-gray-500 mb-2">Active Students</div>
                <div class="text-3xl font-bold text-gray-900">7,981</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="text-sm font-medium text-gray-500 mb-2">Completion Rate</div>
                <div class="text-3xl font-bold text-gray-900">85%</div>
            </div>
        </div>

        <!-- Featured Courses -->
        <div class="bg-white rounded-xl shadow-sm border mb-8">
            <div class="p-6 border-b">
                <h2 class="text-2xl font-bold text-gray-900">Featured Courses</h2>
                <p class="text-gray-600 mt-2">Start learning today</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="border rounded-xl overflow-hidden hover:shadow-md transition-shadow duration-300">
                        <div class="h-40 bg-gradient-to-r from-blue-400 to-blue-600"></div>
                        <div class="p-6">
                            <h3 class="font-bold text-gray-900 mb-2">Startup Idea Validation</h3>
                            <p class="text-gray-600 text-sm mb-4">Learn how to validate your startup idea before building it.</p>
                            <a href="{{ route('courses.show', 1) }}" class="text-indigo-600 font-medium text-sm hover:text-indigo-700">
                                Start Course →
                            </a>
                        </div>
                    </div>
                    
                    <div class="border rounded-xl overflow-hidden hover:shadow-md transition-shadow duration-300">
                        <div class="h-40 bg-gradient-to-r from-green-400 to-green-600"></div>
                        <div class="p-6">
                            <h3 class="font-bold text-gray-900 mb-2">Product Development</h3>
                            <p class="text-gray-600 text-sm mb-4">Master the fundamentals of product development.</p>
                            <a href="{{ route('courses.show', 2) }}" class="text-indigo-600 font-medium text-sm hover:text-indigo-700">
                                Start Course →
                            </a>
                        </div>
                    </div>
                    
                    <div class="border rounded-xl overflow-hidden hover:shadow-md transition-shadow duration-300">
                        <div class="h-40 bg-gradient-to-r from-purple-400 to-purple-600"></div>
                        <div class="p-6">
                            <h3 class="font-bold text-gray-900 mb-2">UX Design</h3>
                            <p class="text-gray-600 text-sm mb-4">Design user-friendly interfaces and experiences.</p>
                            <a href="{{ route('courses.show', 3) }}" class="text-indigo-600 font-medium text-sm hover:text-indigo-700">
                                Start Course →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="bg-gray-50 rounded-2xl p-8 text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Ready to Start Your Journey?</h2>
            <p class="text-gray-600 mb-6 max-w-2xl mx-auto">Join thousands of entrepreneurs who have transformed their ideas into successful startups with our courses.</p>
            <a href="{{ route('courses.index') }}" class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-indigo-700 transition-colors duration-300">
                Explore All Courses
            </a>
        </div>
    </div>
</div>
@endsection
