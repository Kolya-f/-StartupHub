@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 to-secondary-600">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center opacity-20"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    StartupHub <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">Sitemaps</span>
                </h1>
                <p class="text-2xl text-white/90 mb-10 max-w-3xl mx-auto">
                    Complete overview of all pages and content on our platform
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Primary Pages -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Primary Pages</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Home -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Home</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/') }}" class="text-primary-600 hover:text-primary-700">Home Page</a></li>
                        <li><a href="{{ route('home') }}" class="text-primary-600 hover:text-primary-700">Dashboard Home</a></li>
                    </ul>
                </div>

                <!-- Education -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Education</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('courses.index') }}" class="text-primary-600 hover:text-primary-700">Courses</a></li>
                        <li><a href="{{ route('articles.index') }}" class="text-primary-600 hover:text-primary-700">Articles</a></li>
                        <li><a href="{{ route('founder-interviews.index') }}" class="text-primary-600 hover:text-primary-700">Founder Interviews</a></li>
                        <li><a href="{{ route('podcasts.index') }}" class="text-primary-600 hover:text-primary-700">Podcast</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Videos</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Playbooks</a></li>
                    </ul>
                </div>

                <!-- Events -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Events</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('events.index') }}" class="text-primary-600 hover:text-primary-700">Upcoming Events</a></li>
                        <li><a href="{{ route('workshops') }}" class="text-primary-600 hover:text-primary-700">Workshops</a></li>
                        <li><a href="{{ route('group-meetings') }}" class="text-primary-600 hover:text-primary-700">Group Meetings</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Office Hours</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">My Events</a></li>
                    </ul>
                </div>

                <!-- Funding -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Funding</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('funding.index') }}" class="text-primary-600 hover:text-primary-700">Investor Matching</a></li>
                        <li><a href="{{ route('investor-database') }}" class="text-primary-600 hover:text-primary-700">Investor Database</a></li>
                        <li><a href="{{ route('funding-resources') }}" class="text-primary-600 hover:text-primary-700">Funding Resources</a></li>
                        <li><a href="{{ route('funding.answers') }}" class="text-primary-600 hover:text-primary-700">Answers</a></li>
                    </ul>
                </div>

                <!-- Members -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Members</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('members.index') }}" class="text-primary-600 hover:text-primary-700">Matching</a></li>
                        <li><a href="{{ route('members.directory') }}" class="text-primary-600 hover:text-primary-700">Founders Directory</a></li>
                        <li><a href="{{ route('members.experts') }}" class="text-primary-600 hover:text-primary-700">Experts</a></li>
                        <li><a href="{{ route('members.saved-matches') }}" class="text-gray-600 hover:text-gray-700">Saved Matches</a></li>
                    </ul>
                </div>

                <!-- Perks -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Perks</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('perks') }}" class="text-primary-600 hover:text-primary-700">All Perks</a></li>
                        <li><a href="{{ route('members.perks') }}" class="text-primary-600 hover:text-primary-700">Member Perks</a></li>
                        <li><a href="{{ route('unlock') }}" class="text-primary-600 hover:text-primary-700">Unlock Everything</a></li>
                    </ul>
                </div>

                <!-- About & Support -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">About & Support</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('tour') }}" class="text-primary-600 hover:text-primary-700">Tour</a></li>
                        <li><a href="{{ route('about') }}" class="text-primary-600 hover:text-primary-700">About</a></li>
                        <li><a href="{{ route('membership-plans') }}" class="text-primary-600 hover:text-primary-700">Membership Plans</a></li>
                        <li><a href="{{ route('support') }}" class="text-primary-600 hover:text-primary-700">Support</a></li>
                        <li><a href="{{ route('terms') }}" class="text-primary-600 hover:text-primary-700">Terms of Service</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-primary-600 hover:text-primary-700">Privacy Policy</a></li>
                        <li><a href="{{ route('sitemap') }}" class="text-primary-600 hover:text-primary-700">Sitemaps</a></li>
                    </ul>
                </div>

                <!-- Account -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Account</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('profile.edit') }}" class="text-primary-600 hover:text-primary-700">Manage Account</a></li>
                        <li><a href="{{ route('support') }}" class="text-primary-600 hover:text-primary-700">Support & Feedback</a></li>
                        @auth
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-primary-600 hover:text-primary-700">Logout</button>
                            </form>
                        </li>
                        @endauth
                    </ul>
                </div>

                <!-- Get Started & Signup -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Get Started</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('get-started') }}" class="text-primary-600 hover:text-primary-700">Get Started</a></li>
                        <li><a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-700">Signup: Register</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="text-primary-600 hover:text-primary-700">Signup: Profile</a></li>
                        <li><a href="{{ route('membership-plans') }}" class="text-primary-600 hover:text-primary-700">Signup: Membership Plans</a></li>
                        <li><a href="{{ route('get-started') }}?plan=community" class="text-primary-600 hover:text-primary-700">Signup: Community Plan</a></li>
                        <li><a href="{{ route('get-started') }}?plan=advisor" class="text-primary-600 hover:text-primary-700">Signup: Advisor Plan</a></li>
                    </ul>
                </div>

                <!-- Startup Directory -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Startup Directory</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('startup-directory.index') }}" class="text-primary-600 hover:text-primary-700">Browse Startups</a></li>
                        <li><a href="{{ route('startup-directory.industry', 'technology') }}" class="text-primary-600 hover:text-primary-700">By Industry</a></li>
                        <li><a href="{{ route('startup-directory.stage', 'launch') }}" class="text-primary-600 hover:text-primary-700">By Stage</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Featured Startups</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content Sitemaps -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Content Sitemaps</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Articles -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Articles</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('articles.index') }}" class="text-primary-600 hover:text-primary-700">All Articles</a></li>
                        <li><a href="{{ route('articles.category', 'startup-advice') }}" class="text-primary-600 hover:text-primary-700">Startup Advice</a></li>
                        <li><a href="{{ route('articles.category', 'funding') }}" class="text-primary-600 hover:text-primary-700">Funding</a></li>
                        <li><a href="{{ route('articles.category', 'growth') }}" class="text-primary-600 hover:text-primary-700">Growth</a></li>
                        <li><a href="{{ route('articles.category', 'product') }}" class="text-primary-600 hover:text-primary-700">Product Development</a></li>
                    </ul>
                </div>

                <!-- Founder Interviews -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Founder Interviews</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('founder-interviews.index') }}" class="text-primary-600 hover:text-primary-700">All Interviews</a></li>
                        <li><a href="{{ route('founder-interviews.category', 'success-stories') }}" class="text-primary-600 hover:text-primary-700">Success Stories</a></li>
                        <li><a href="{{ route('founder-interviews.category', 'failure-lessons') }}" class="text-primary-600 hover:text-primary-700">Failure Lessons</a></li>
                        <li><a href="{{ route('founder-interviews.category', 'industry-insights') }}" class="text-primary-600 hover:text-primary-700">Industry Insights</a></li>
                    </ul>
                </div>

                <!-- Videos -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Videos</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Tutorial Videos</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Founder Stories</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Workshop Recordings</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Product Demos</a></li>
                    </ul>
                </div>

                <!-- Questions & Answers -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Questions & Answers</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('funding.answers') }}" class="text-primary-600 hover:text-primary-700">All Questions</a></li>
                        <li><a href="{{ route('answers') }}" class="text-primary-600 hover:text-primary-700">Community Answers</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Most Popular</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Recent Questions</a></li>
                    </ul>
                </div>

                <!-- Experts -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Experts</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('members.experts') }}" class="text-primary-600 hover:text-primary-700">All Experts</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Fundraising Experts</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Marketing Experts</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Product Experts</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Legal Experts</a></li>
                    </ul>
                </div>

                <!-- Courses -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Courses</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('courses.index') }}" class="text-primary-600 hover:text-primary-700">All Courses</a></li>
                        <li><a href="{{ route('courses.show', 1) }}" class="text-primary-600 hover:text-primary-700">Startup Idea Validation</a></li>
                        <li><a href="{{ route('courses.show', 2) }}" class="text-primary-600 hover:text-primary-700">Product Development</a></li>
                        <li><a href="{{ route('courses.show', 3) }}" class="text-primary-600 hover:text-primary-700">Growth Marketing</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Fundraising Masterclass</a></li>
                    </ul>
                </div>

                <!-- Podcast Episodes -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Podcast Episodes</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('podcasts.index') }}" class="text-primary-600 hover:text-primary-700">All Episodes</a></li>
                        <li><a href="{{ route('podcasts.category', 'startup-stories') }}" class="text-primary-600 hover:text-primary-700">Startup Stories</a></li>
                        <li><a href="{{ route('podcasts.category', 'investor-insights') }}" class="text-primary-600 hover:text-primary-700">Investor Insights</a></li>
                        <li><a href="{{ route('podcasts.category', 'growth-hacking') }}" class="text-primary-600 hover:text-primary-700">Growth Hacking</a></li>
                    </ul>
                </div>

                <!-- Playbooks -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Playbooks</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Fundraising Playbook</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Hiring Playbook</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Product Launch Playbook</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Marketing Playbook</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Sales Playbook</a></li>
                    </ul>
                </div>

                <!-- Tools & Resources -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Tools & Resources</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Pitch Deck Builder</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Business Plan Templates</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Financial Calculator</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Market Research Tools</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-gray-700">Legal Document Templates</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Online Startup Accelerator -->
        <div class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-3xl shadow-2xl p-8 md:p-12 text-white mb-16">
            <div class="text-center">
                <h2 class="text-4xl font-bold mb-6">Online Startup Accelerator</h2>
                <p class="text-xl mb-8 opacity-90 max-w-3xl mx-auto">
                    Join our comprehensive startup accelerator program designed to help you build, launch, and scale your startup.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6">
                        <h3 class="text-xl font-bold mb-4">Basic Membership</h3>
                        <ul class="space-y-2 text-sm">
                            <li>✓ Access to all courses</li>
                            <li>✓ Community forum</li>
                            <li>✓ Basic tools</li>
                            <li>✓ Weekly webinars</li>
                        </ul>
                        <a href="{{ route('get-started') }}" class="block mt-6 bg-white text-primary-600 py-2 rounded-lg font-bold text-center">Get Started</a>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6">
                        <h3 class="text-xl font-bold mb-4">Community Plan</h3>
                        <ul class="space-y-2 text-sm">
                            <li>✓ Everything in Basic</li>
                            <li>✓ Expert workshops</li>
                            <li>✓ Networking events</li>
                            <li>✓ Member matching</li>
                        </ul>
                        <a href="{{ route('get-started') }}?plan=community" class="block mt-6 bg-white text-primary-600 py-2 rounded-lg font-bold text-center">Join Community</a>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6">
                        <h3 class="text-xl font-bold mb-4">Advisor Plan</h3>
                        <ul class="space-y-2 text-sm">
                            <li>✓ Everything in Community</li>
                            <li>✓ 1-on-1 advisor sessions</li>
                            <li>✓ Investor matching</li>
                            <li>✓ Pitch deck review</li>
                        </ul>
                        <a href="{{ route('get-started') }}?plan=advisor" class="block mt-6 bg-white text-primary-600 py-2 rounded-lg font-bold text-center">Get Advisor</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Site Stats -->
        <div class="bg-white rounded-3xl shadow-xl p-8">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Site Statistics</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => 'fa-file-alt', 'value' => '1,000+', 'label' => 'Articles'],
                    ['icon' => 'fa-graduation-cap', 'value' => '50+', 'label' => 'Courses'],
                    ['icon' => 'fa-microphone', 'value' => '200+', 'label' => 'Podcast Episodes'],
                    ['icon' => 'fa-video', 'value' => '150+', 'label' => 'Videos'],
                    ['icon' => 'fa-users', 'value' => '10,000+', 'label' => 'Community Members'],
                    ['icon' => 'fa-building', 'value' => '3,000+', 'label' => 'Startups Listed'],
                    ['icon' => 'fa-calendar', 'value' => '100+', 'label' => 'Events Monthly'],
                    ['icon' => 'fa-question-circle', 'value' => '5,000+', 'label' => 'Questions Answered']
                ] as $stat)
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-r from-primary-100 to-secondary-100 flex items-center justify-center">
                        <i class="fas {{ $stat['icon'] }} text-primary-600 text-2xl"></i>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</div>
                    <div class="text-gray-600">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
    }
    
    ul li {
        position: relative;
        padding-left: 1.5rem;
    }
    
    ul li:before {
        content: "•";
        position: absolute;
        left: 0;
        color: #667eea;
    }
</style>

<script>
    // Smooth scrolling for anchor links
    document.addEventListener('DOMContentLoaded', function() {
        const links = document.querySelectorAll('a[href^="#"]');
        
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endsection
