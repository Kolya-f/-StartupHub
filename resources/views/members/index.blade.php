@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 to-secondary-600">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center opacity-20"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    Build Your <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Startup Dream Team</span>
                </h1>
                <p class="text-2xl text-white/90 mb-10 max-w-3xl mx-auto">
                    Find Startup-Obsessed Co-Founders, Experts, Peers, and Talent
                </p>
                <a href="{{ route('members.matching') }}" class="inline-block bg-white text-primary-600 px-8 py-4 rounded-2xl text-lg font-bold hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    Start a New Member Match
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- How it works -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">How it works</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach([
                    ['icon' => 'fa-comment-alt', 'title' => 'Step 1', 'desc' => 'Tell us what you need'],
                    ['icon' => 'fa-robot', 'title' => 'Step 2', 'desc' => 'Our AI will match you instantly'],
                    ['icon' => 'fa-rocket', 'title' => 'Step 3', 'desc' => 'Grow Faster, Together']
                ] as $step)
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-r from-primary-100 to-secondary-100 flex items-center justify-center">
                        <i class="fas {{ $step['icon'] }} text-primary-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                    <p class="text-gray-600">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- AI Precision Matching -->
        <div class="bg-white rounded-3xl shadow-xl p-8 mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">AI Precision Matching</h2>
                    <p class="text-gray-600 text-lg mb-6">
                        Our AI instantly matches your exact startup needs with members perfectly scored to fit your requirements. 
                        We'll take hundreds of thousands of candidates and give you the absolute best fit to start with.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700">Co-Founders - Add the perfect complement to your skill set</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700">Expert Advice - Tap into deep expertise in everything</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700">Founder Peers - Surround yourself with like-minded Founders</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-gray-700">Startup Talent - Find the people you need to grow</span>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-gradient-to-br from-primary-500 to-secondary-600 rounded-2xl p-8 inline-block">
                        <i class="fas fa-brain text-white text-6xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Profiles -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Featured Profiles</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach([
                    ['name' => 'Andrew Crefeld', 'role' => 'Co-Founder', 'bio' => 'Launched HouseLens in 2008 and was acquired in 2020. Starting a new company called RentOrShare.IT.', 'skills' => ['Fundraising', 'MVP Development', 'Hiring', 'Partnerships']],
                    ['name' => 'Meg Schlabs', 'role' => 'Graphic Design', 'bio' => 'Helping companies reach their audience through branding, graphics and web design since 2011.', 'skills' => ['Web Design', 'UX Research', 'Brand Design', 'Illustration']],
                    ['name' => 'Greg Welch', 'role' => 'Advisor', 'bio' => 'Tech-focused Chief Executive with a proven track record of founding, building, and operating companies.', 'skills' => ['Fundraising', 'Revenue Growth', 'Hiring', 'Sales']]
                ] as $profile)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold text-xl mr-4">
                                {{ substr($profile['name'], 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $profile['name'] }}</h3>
                                <p class="text-gray-600">{{ $profile['role'] }}</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-4">{{ $profile['bio'] }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($profile['skills'] as $skill)
                            <span class="bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded-full">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        <button class="text-primary-600 hover:text-primary-700 font-medium">
                            View Profile →
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-primary-500 to-secondary-600 rounded-3xl shadow-2xl p-12 text-center text-white">
            <h2 class="text-4xl font-bold mb-6">Looking to join a world-changing startup?</h2>
            <p class="text-xl mb-8 opacity-90">Join here and start matching in less than a minute.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-white text-primary-600 px-8 py-4 rounded-xl font-bold hover:shadow-xl transition-all duration-300">
                    Join Now
                </a>
                <a href="{{ route('members.directory') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-bold hover:bg-white/10 transition-all duration-300">
                    Browse Directory
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
