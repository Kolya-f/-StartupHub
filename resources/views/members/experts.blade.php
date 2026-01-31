@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Startup Experts and Advice</h1>
            <p class="text-gray-600">Connect with experienced founders, investors, and industry experts</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Expert Categories</h3>
                    <div class="space-y-3">
                        @foreach([
                            'Fundraising & Investors',
                            'Product Development',
                            'Growth Marketing',
                            'Sales & Business Development',
                            'Legal & Compliance',
                            'HR & Talent Acquisition',
                            'Financial Planning',
                            'Exit Strategy',
                            'International Expansion',
                            'Tech Stack & Infrastructure'
                        ] as $category)
                        <label class="flex items-center">
                            <input type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <span class="ml-2 text-gray-700">{{ $category }}</span>
                        </label>
                        @endforeach
                    </div>
                    
                    <div class="mt-8">
                        <h4 class="font-medium text-gray-700 mb-3">Session Type</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="session_type" class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-gray-700">One-on-One Consultation</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="session_type" class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-gray-700">Group Workshop</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="session_type" class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-gray-700">Office Hours</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Featured Experts -->
                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Featured Experts</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach([
                            ['name' => 'Sarah Chen', 'title' => 'VC Partner', 'firm' => 'Andreessen Horowitz', 'expertise' => ['Seed Funding', 'Series A', 'SaaS'], 'rate' => '$500/hr'],
                            ['name' => 'Marcus Johnson', 'title' => 'Ex-Google PM', 'firm' => 'Growth Advisor', 'expertise' => ['Product Strategy', 'User Research', 'Metrics'], 'rate' => '$350/hr'],
                            ['name' => 'Priya Patel', 'title' => 'Marketing Expert', 'firm' => 'Former Head of Marketing, Airbnb', 'expertise' => ['Growth Hacking', 'Brand Building', 'Content Strategy'], 'rate' => '$400/hr']
                        ] as $expert)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                            <div class="p-6">
                                <div class="flex items-center mb-4">
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold text-xl mr-4">
                                        {{ substr($expert['name'], 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $expert['name'] }}</h4>
                                        <p class="text-sm text-gray-600">{{ $expert['title'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $expert['firm'] }}</p>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($expert['expertise'] as $skill)
                                        <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div class="text-lg font-bold text-gray-900">{{ $expert['rate'] }}</div>
                                    <button class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700">
                                        Book Session
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- All Experts -->
                <div>
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">All Experts</h2>
                        <div class="flex items-center space-x-4">
                            <select class="border border-gray-300 rounded-lg px-4 py-2">
                                <option>Sort by: Rating</option>
                                <option>Sort by: Price</option>
                                <option>Sort by: Availability</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        @foreach([
                            ['name' => 'Alex Rodriguez', 'title' => 'Tech Lawyer', 'expertise' => 'Legal Structure, IP, Contracts', 'sessions' => '245', 'rating' => '4.9'],
                            ['name' => 'Jennifer Kim', 'title' => 'HR Consultant', 'expertise' => 'Hiring, Culture, Compensation', 'sessions' => '189', 'rating' => '4.8'],
                            ['name' => 'David Park', 'title' => 'Financial Advisor', 'expertise' => 'Modeling, Fundraising, Budgeting', 'sessions' => '312', 'rating' => '4.9'],
                            ['name' => 'Maria Garcia', 'title' => 'Sales Expert', 'expertise' => 'Enterprise Sales, Pipeline, CRM', 'sessions' => '178', 'rating' => '4.7'],
                            ['name' => 'Thomas Lee', 'title' => 'Product Designer', 'expertise' => 'UX/UI, Prototyping, User Testing', 'sessions' => '156', 'rating' => '4.8']
                        ] as $expert)
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold mr-4">
                                        {{ substr($expert['name'], 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $expert['name'] }}</h4>
                                        <p class="text-sm text-gray-600">{{ $expert['title'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $expert['expertise'] }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-6">
                                    <div class="text-center">
                                        <div class="font-bold text-gray-900">{{ $expert['sessions'] }}</div>
                                        <div class="text-xs text-gray-500">Sessions</div>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="flex items-center">
                                            <i class="fas fa-star text-yellow-400 mr-1"></i>
                                            <span class="font-bold text-gray-900">{{ $expert['rating'] }}</span>
                                        </div>
                                        <div class="text-xs text-gray-500">Rating</div>
                                    </div>
                                    
                                    <button class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700">
                                        View Profile
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
