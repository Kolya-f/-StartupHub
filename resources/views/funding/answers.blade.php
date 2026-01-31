@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Expert Answers</h1>
            <p class="text-gray-600">Get answers to your startup questions from our community</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Categories</h3>
                    <div class="space-y-3">
                        @foreach([
                            'Fundraising',
                            'Product Development',
                            'Marketing',
                            'Legal',
                            'Team Building',
                            'Operations',
                            'Growth',
                            'Technology',
                            'Sales',
                            'Strategy'
                        ] as $category)
                        <a href="#" class="block text-gray-700 hover:text-primary-600">{{ $category }}</a>
                        @endforeach
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Ask a Question</h3>
                    <p class="text-gray-600 text-sm mb-4">Start a Membership to join the discussion.</p>
                    <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-3 rounded-xl font-bold text-center hover:shadow-lg">
                        Ask Question
                    </a>
                    <p class="text-center text-gray-600 text-sm mt-4">Already a member? <a href="{{ route('login') }}" class="text-primary-600">Login</a></p>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Questions List -->
                <div class="space-y-6">
                    @foreach([
                        ['avatar' => 'CS', 'name' => 'CAROLYN SION', 'question' => 'where is the filter category?', 'time' => '7 days ago'],
                        ['avatar' => 'JA', 'name' => 'Jay Adams', 'question' => 'Construction + AI SaaS (DMV-based) - INVESTOR SEEKING - Partnership', 'time' => '19 days ago'],
                        ['avatar' => 'WM', 'name' => 'Wendy Mubaiwa', 'question' => 'I am currently building a product (MVP) for new and early stage founders who are, or have transitioned from a 9-5 professional career to entrepreneurship. What information (top 3 recommendations) would they value the most?', 'time' => '21 days ago'],
                        ['avatar' => 'RS', 'name' => 'Rogelio Santos', 'question' => 'Are there second, third or final letter to investors to be send?', 'time' => 'a month ago'],
                        ['avatar' => 'JM', 'name' => 'Joy Martinello', 'question' => 'Does Startups.com automatically attach my pitch to the emails? How do I attach my pitch?', 'time' => 'a month ago'],
                        ['avatar' => 'CJ', 'name' => 'Charles Jimenez', 'question' => 'is the ai generated letter 506(b)', 'time' => 'a month ago'],
                        ['avatar' => 'MM', 'name' => 'Mark Meyocks', 'question' => 'pitch deck for interview format', 'time' => '2 months ago'],
                        ['avatar' => 'MM', 'name' => 'Mark Meyocks', 'question' => 'I need guidance on the creation of a pitch deck for an investor interview', 'time' => '2 months ago'],
                        ['avatar' => 'RE', 'name' => 'Rick Eriksen', 'question' => 'investor mating to find investors', 'time' => '2 months ago'],
                        ['avatar' => 'CS', 'name' => 'CAROLYN SION', 'question' => 'Why should I connect FB, Google, LinkedIn, etc?', 'time' => '2 months ago'],
                        ['avatar' => 'HC', 'name' => 'Henry Crutcher', 'question' => 'Any resources on how to map a simplified path through a powerful, complicated product, to help with onboarding?', 'time' => '2 months ago'],
                        ['avatar' => 'HC', 'name' => 'Henry Crutcher', 'question' => 'Is there a good way to ask a group of people a question on LinkedIn without seeming either scammy or spammy?', 'time' => '2 months ago'],
                        ['avatar' => 'HC', 'name' => 'Henry Crutcher', 'question' => 'For financial professionals, does anyone have any idea how to validate and iterate on my website and sales funnel?', 'time' => '2 months ago'],
                        ['avatar' => 'OG', 'name' => 'Oliver Glas', 'question' => 'Senior IT consultant - implementing AI for you - asking for feedback', 'time' => '2 months ago'],
                        ['avatar' => 'CC', 'name' => 'Chris Chetty', 'question' => 'upload updated pitch deck', 'time' => '3 months ago'],
                        ['avatar' => 'NC', 'name' => 'Nicole Cattell', 'question' => 'improve my pitch deck', 'time' => '3 months ago'],
                        ['avatar' => 'OG', 'name' => 'Oliver Glas', 'question' => 'Shares for investors', 'time' => '3 months ago'],
                        ['avatar' => 'RM', 'name' => 'Ryne Murphy', 'question' => 'The decision between learning how to content create and share or use ai?', 'time' => '3 months ago'],
                        ['avatar' => 'T', 'name' => 'Tushar', 'question' => 'How can we get free OpenAI credits for our startup?', 'time' => '3 months ago'],
                        ['avatar' => 'DM', 'name' => 'Dominique Murchison', 'question' => 'Grant', 'time' => '4 months ago']
                    ] as $q)
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold mr-4">
                                {{ $q['avatar'] }}
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $q['name'] }}</h4>
                                        <p class="text-gray-700 mt-2">{{ $q['question'] }}</p>
                                    </div>
                                    <span class="text-sm text-gray-500">{{ $q['time'] }}</span>
                                </div>
                                <div class="flex items-center mt-4 space-x-4">
                                    <button class="text-gray-600 hover:text-primary-600">
                                        <i class="fas fa-thumbs-up mr-1"></i> Helpful
                                    </button>
                                    <button class="text-gray-600 hover:text-primary-600">
                                        <i class="fas fa-comment mr-1"></i> Answer
                                    </button>
                                    <button class="text-gray-600 hover:text-primary-600">
                                        <i class="fas fa-share mr-1"></i> Share
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center mt-12">
                    <nav class="flex items-center space-x-2">
                        <button class="w-10 h-10 rounded-lg bg-primary-600 text-white">
                            1
                        </button>
                        <button class="w-10 h-10 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                            2
                        </button>
                        <button class="w-10 h-10 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                            3
                        </button>
                        <span class="text-gray-500">...</span>
                        <button class="w-10 h-10 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                            10
                        </button>
                        <button class="w-10 h-10 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
