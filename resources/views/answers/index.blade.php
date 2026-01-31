@extends('layouts.app')

@section('title', 'Answers & Q&A - Startups Platform')
@section('meta_description', 'Get answers to your startup questions from experienced founders and experts.')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-8">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Community Answers</h1>
                <p class="text-gray-600 mb-6">
                    Get answers to your startup questions from experienced founders and experts.
                </p>
                
                <!-- CTA for Login/Membership -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 mb-8">
                    <div class="flex flex-col md:flex-row items-center justify-between">
                        <div class="mb-4 md:mb-0">
                            <h2 class="text-xl font-bold text-gray-900 mb-2">Start a Membership to join the discussion.</h2>
                            <p class="text-gray-600">Ask questions, share knowledge, and connect with fellow founders.</p>
                        </div>
                        <div class="flex space-x-4">
                            <a href="/register" class="bg-blue-600 text-white hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold transition">
                                Join Community
                            </a>
                            <a href="/login" class="border border-blue-600 text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-lg font-semibold transition">
                                Already a member? Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Questions Grid -->
            <div class="grid gap-6">
                <!-- Question Item Template -->
                <?php
                $questions = [
                    [
                        'initials' => 'CS',
                        'author' => 'CAROLYN SION',
                        'time' => '7 days ago',
                        'question' => 'where is the filter category?',
                        'tags' => ['Platform'],
                        'answers' => 0
                    ],
                    [
                        'initials' => 'JA',
                        'author' => 'Jay Adams',
                        'time' => '19 days ago',
                        'question' => 'Construction + AI SaaS (DMV-based) - INVESTOR SEEKING - Partnership',
                        'tags' => ['Funding', 'AI', 'SaaS'],
                        'answers' => 3
                    ],
                    [
                        'initials' => 'WM',
                        'author' => 'Wendy Mubaiwa',
                        'time' => '21 days ago',
                        'question' => 'I am currently building a product (MVP) for new and early stage founders who are, or have transitioned from a 9-5 professional career to entrepreneurship. What information (top 3 recommendations) would they value the most?',
                        'tags' => ['MVP', 'Advice', 'Founders'],
                        'answers' => 5
                    ],
                    [
                        'initials' => 'RS',
                        'author' => 'Rogelio Santos',
                        'time' => 'a month ago',
                        'question' => 'Are there second, third or final letter to investors to be send?',
                        'tags' => ['Funding', 'Investors'],
                        'answers' => 2
                    ],
                    [
                        'initials' => 'JM',
                        'author' => 'Joy Martinello',
                        'time' => 'a month ago',
                        'question' => 'Does Startups.com automatically attach my pitch to the emails? How do I attach my pitch?',
                        'tags' => ['Platform', 'Pitch'],
                        'answers' => 4
                    ],
                    [
                        'initials' => 'CJ',
                        'author' => 'Charles Jimenez',
                        'time' => 'a month ago',
                        'question' => 'is the ai generated letter 506(b)',
                        'tags' => ['Legal', 'AI'],
                        'answers' => 1
                    ],
                    [
                        'initials' => 'MM',
                        'author' => 'Mark Meyocks',
                        'time' => '2 months ago',
                        'question' => 'pitch deck for interview format',
                        'tags' => ['Pitch Deck', 'Interview'],
                        'answers' => 3
                    ],
                    [
                        'initials' => 'MM',
                        'author' => 'Mark Meyocks',
                        'time' => '2 months ago',
                        'question' => 'I need guidance on the creation of a pitch deck for an investor interview',
                        'tags' => ['Pitch Deck', 'Investors', 'Guidance'],
                        'answers' => 7
                    ],
                    [
                        'initials' => 'RE',
                        'author' => 'Rick Eriksen',
                        'time' => '2 months ago',
                        'question' => 'investor mating to find investors',
                        'tags' => ['Investors', 'Networking'],
                        'answers' => 2
                    ],
                    [
                        'initials' => 'CS',
                        'author' => 'CAROLYN SION',
                        'time' => '2 months ago',
                        'question' => 'Why should I connect FB, Google, LinkedIn, etc?',
                        'tags' => ['Social Media', 'Integration'],
                        'answers' => 6
                    ],
                    [
                        'initials' => 'HC',
                        'author' => 'Henry Crutcher',
                        'time' => '2 months ago',
                        'question' => 'Any resources on how to map a simplified path through a powerful, complicated product, to help with onboarding?',
                        'tags' => ['Product', 'Onboarding', 'UX'],
                        'answers' => 4
                    ],
                    [
                        'initials' => 'HC',
                        'author' => 'Henry Crutcher',
                        'time' => '2 months ago',
                        'question' => 'Is there a good way to ask a group of people a question on LinkedIn without seeming either scammy or spammy? The target audience is those who manage their own (or other people\'s) investments, so they are going to be skeptical.',
                        'tags' => ['LinkedIn', 'Networking', 'Marketing'],
                        'answers' => 8
                    ],
                    [
                        'initials' => 'HC',
                        'author' => 'Henry Crutcher',
                        'time' => '2 months ago',
                        'question' => 'For financial professionals, does anyone have any idea how to validate and iterate on my website and sales funnel? Other than just the generic "talk to people" which is too generic to be useful? For instance, how to find the right people to talk to?',
                        'tags' => ['Validation', 'Sales Funnel', 'Finance'],
                        'answers' => 5
                    ],
                    [
                        'initials' => 'OG',
                        'author' => 'Oliver Glas',
                        'time' => '2 months ago',
                        'question' => 'Senior IT consultant - implementing AI for you - asking for feedback',
                        'tags' => ['AI', 'Consulting', 'Feedback'],
                        'answers' => 3
                    ],
                    [
                        'initials' => 'CC',
                        'author' => 'Chris Chetty',
                        'time' => '3 months ago',
                        'question' => 'upload updated pitch deck',
                        'tags' => ['Platform', 'Pitch Deck'],
                        'answers' => 1
                    ],
                    [
                        'initials' => 'NC',
                        'author' => 'Nicole Cattell',
                        'time' => '3 months ago',
                        'question' => 'improve my pitch deck',
                        'tags' => ['Pitch Deck', 'Feedback'],
                        'answers' => 9
                    ],
                    [
                        'initials' => 'OG',
                        'author' => 'Oliver Glas',
                        'time' => '3 months ago',
                        'question' => 'Shares for investors',
                        'tags' => ['Equity', 'Investors', 'Legal'],
                        'answers' => 4
                    ],
                    [
                        'initials' => 'RM',
                        'author' => 'Ryne Murphy',
                        'time' => '3 months ago',
                        'question' => 'The decision between learning how to content create and share or use ai?',
                        'tags' => ['AI', 'Content Creation', 'Strategy'],
                        'answers' => 7
                    ],
                    [
                        'initials' => 'T',
                        'author' => 'Tushar',
                        'time' => '3 months ago',
                        'question' => 'How can we get free OpenAI credits for our startup?',
                        'tags' => ['AI', 'Credits', 'Funding'],
                        'answers' => 12
                    ],
                    [
                        'initials' => 'DM',
                        'author' => 'Dominique Murchison',
                        'time' => '4 months ago',
                        'question' => 'Grant',
                        'tags' => ['Funding', 'Grants'],
                        'answers' => 2
                    ],
                ];
                ?>
                
                @foreach($questions as $question)
                <div class="bg-white rounded-xl border border-gray-200 hover:border-blue-300 hover:shadow-md transition-all duration-300 overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-start">
                            <!-- Author Avatar -->
                            <div class="flex-shrink-0 mr-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center">
                                    <span class="font-bold text-blue-700 text-lg">{{ $question['initials'] }}</span>
                                </div>
                            </div>
                            
                            <!-- Question Content -->
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <span class="font-bold text-gray-900">{{ $question['author'] }}</span>
                                        <span class="text-gray-500 text-sm ml-3">asked {{ $question['time'] }}</span>
                                    </div>
                                    <div class="flex items-center text-sm">
                                        <svg class="w-4 h-4 text-gray-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-gray-600">{{ $question['answers'] }} answers</span>
                                    </div>
                                </div>
                                
                                <h3 class="text-lg font-semibold text-gray-900 mb-3 hover:text-blue-600 transition">
                                    <a href="#" class="hover:underline">{{ $question['question'] }}</a>
                                </h3>
                                
                                <!-- Tags -->
                                <div class="flex flex-wrap gap-2">
                                    @foreach($question['tags'] as $tag)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $tag }}
                                    </span>
                                    @endforeach
                                </div>
                                
                                <!-- Actions -->
                                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                                    <div class="flex space-x-4">
                                        <button class="flex items-center text-gray-500 hover:text-blue-600 text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                                            </svg>
                                            Upvote
                                        </button>
                                        <button class="flex items-center text-gray-500 hover:text-green-600 text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                            </svg>
                                            Answer
                                        </button>
                                        <button class="flex items-center text-gray-500 hover:text-purple-600 text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                            </svg>
                                            Comment
                                        </button>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                        View Discussion →
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Load More / Pagination -->
            <div class="mt-12 text-center">
                <button class="bg-white border border-gray-300 hover:border-gray-400 text-gray-700 hover:text-gray-900 px-6 py-3 rounded-lg font-medium transition-colors">
                    Load More Questions
                </button>
                <p class="mt-4 text-gray-500 text-sm">Showing 20 of 1,247 questions</p>
            </div>

            <!-- Ask Question CTA -->
            <div class="mt-16 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Have a question about your startup?</h2>
                    <p class="text-gray-600 mb-6">
                        Get expert advice from experienced founders who've been in your shoes.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="/login" class="bg-blue-600 text-white hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition">
                            Ask a Question
                        </a>
                        <a href="/register" class="border border-blue-600 text-blue-600 hover:bg-blue-50 px-8 py-3 rounded-lg font-semibold transition">
                            Join to Participate
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="mt-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse by Category</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <a href="#" class="bg-white border border-gray-200 hover:border-blue-300 hover:bg-blue-50 rounded-lg p-4 text-center transition">
                        <div class="text-blue-600 font-bold text-lg mb-1">128</div>
                        <div class="text-gray-700 font-medium">Funding</div>
                    </a>
                    <a href="#" class="bg-white border border-gray-200 hover:border-purple-300 hover:bg-purple-50 rounded-lg p-4 text-center transition">
                        <div class="text-purple-600 font-bold text-lg mb-1">94</div>
                        <div class="text-gray-700 font-medium">Pitch Deck</div>
                    </a>
                    <a href="#" class="bg-white border border-gray-200 hover:border-green-300 hover:bg-green-50 rounded-lg p-4 text-center transition">
                        <div class="text-green-600 font-bold text-lg mb-1">76</div>
                        <div class="text-gray-700 font-medium">Marketing</div>
                    </a>
                    <a href="#" class="bg-white border border-gray-200 hover:border-orange-300 hover:bg-orange-50 rounded-lg p-4 text-center transition">
                        <div class="text-orange-600 font-bold text-lg mb-1">63</div>
                        <div class="text-gray-700 font-medium">Product</div>
                    </a>
                    <a href="#" class="bg-white border border-gray-200 hover:border-red-300 hover:bg-red-50 rounded-lg p-4 text-center transition">
                        <div class="text-red-600 font-bold text-lg mb-1">52</div>
                        <div class="text-gray-700 font-medium">Legal</div>
                    </a>
                    <a href="#" class="bg-white border border-gray-200 hover:border-indigo-300 hover:bg-indigo-50 rounded-lg p-4 text-center transition">
                        <div class="text-indigo-600 font-bold text-lg mb-1">41</div>
                        <div class="text-gray-700 font-medium">AI</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .question-card {
        transition: all 0.3s ease;
    }
    .question-card:hover {
        transform: translateY(-2px);
    }
    .tag-hover:hover {
        background-color: #eff6ff;
        color: #1e40af;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effects
        const questionCards = document.querySelectorAll('.bg-white.rounded-xl');
        questionCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '';
            });
        });

        // Simple upvote functionality
        document.querySelectorAll('button:contains("Upvote")').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const text = this.querySelector('span') || this;
                if (text.textContent.includes('Upvote')) {
                    text.textContent = text.textContent.replace('Upvote', 'Upvoted');
                    this.classList.add('text-blue-600');
                    this.classList.remove('text-gray-500', 'hover:text-blue-600');
                }
            });
        });
    });
</script>
@endsection
