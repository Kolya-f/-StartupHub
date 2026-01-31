@extends('layouts.app')

@section('title', 'Tour - Startups Platform')

@section('content')
<main class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Online Startup Accelerator</h1>
                <p class="text-xl text-blue-100 mb-10">
                    Grow your startup like crazy without giving up a penny of equity.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="#advisor" class="bg-white text-blue-900 px-6 py-3 rounded-lg font-bold hover:bg-blue-50 transition">
                        Define a Goal
                    </a>
                    <a href="#plan" class="border-2 border-white px-6 py-3 rounded-lg font-bold hover:bg-white/10 transition">
                        Plan For Scale
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Startup Advisor -->
    <section id="advisor" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-4">Dedicated Startup Advisor</h2>
                <p class="text-gray-600 text-center mb-12 max-w-3xl mx-auto">
                    You're not alone anymore. Team up with a dedicated, experienced Startup Advisor who knows exactly where to find the help you need to scale.
                </p>

                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-center mb-8">Meet Your Advisors</h3>
                    <div class="grid md:grid-cols-3 gap-8">
                        <!-- Ed Kang -->
                        <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                            <div class="w-24 h-24 mx-auto rounded-full bg-blue-100 mb-4 flex items-center justify-center">
                                <span class="text-2xl font-bold text-blue-600">EK</span>
                            </div>
                            <h4 class="text-xl font-bold">Ed Kang</h4>
                            <p class="text-gray-600 mb-2">GP, SynergyWorks Fund</p>
                            <div class="text-sm text-gray-500 space-y-1">
                                <p>7 Startups, 2 Exits</p>
                                <p>24 Years Experience</p>
                            </div>
                        </div>

                        <!-- Ryan Rutan -->
                        <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                            <div class="w-24 h-24 mx-auto rounded-full bg-purple-100 mb-4 flex items-center justify-center">
                                <span class="text-2xl font-bold text-purple-600">RR</span>
                            </div>
                            <h4 class="text-xl font-bold">Ryan Rutan</h4>
                            <p class="text-gray-600 mb-2">Serial Founder</p>
                            <div class="text-sm text-gray-500 space-y-1">
                                <p>20+ Years Experience</p>
                                <p>Expert Marketer</p>
                            </div>
                        </div>

                        <!-- Steve Gacka -->
                        <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                            <div class="w-24 h-24 mx-auto rounded-full bg-green-100 mb-4 flex items-center justify-center">
                                <span class="text-2xl font-bold text-green-600">SG</span>
                            </div>
                            <h4 class="text-xl font-bold">Steve Gacka</h4>
                            <p class="text-gray-600 mb-2">Technical Founder</p>
                            <div class="text-sm text-gray-500 space-y-1">
                                <p>15+ Years Experience</p>
                                <p>Multi-Stack Software Engineer</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial -->
                <div class="bg-blue-50 rounded-xl p-8 max-w-3xl mx-auto">
                    <blockquote class="text-xl italic text-gray-800 mb-4">
                        "What Startups has built is a platform that can help you at every stage of growth."
                    </blockquote>
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-gray-200 mr-4 flex items-center justify-center">
                            <span class="font-bold">NC</span>
                        </div>
                        <div>
                            <p class="font-bold">Nate Checketts, Founder</p>
                            <p class="text-gray-600">Raised $50M+ • Apparel</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Customized Action Plan -->
    <section id="plan" class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-4">Customized Action Plan</h2>
                <p class="text-gray-600 text-center mb-12 max-w-3xl mx-auto">
                    You tell us what you want to achieve, we'll build a kick-ass plan to get it done fast.
                </p>

                <div class="grid md:grid-cols-3 gap-8 mb-12">
                    <div class="text-center p-6">
                        <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Custom Funding Plan</h3>
                        <p class="text-gray-600">Tailored fundraising strategies</p>
                    </div>

                    <div class="text-center p-6">
                        <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Grow Your Network</h3>
                        <p class="text-gray-600">Connect with investors & partners</p>
                    </div>

                    <div class="text-center p-6">
                        <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Curated Peer Groups</h3>
                        <p class="text-gray-600">Join intimate founder communities</p>
                    </div>
                </div>

                <!-- Peer Groups Categories -->
                <div class="mb-12">
                    <h3 class="text-2xl font-bold text-center mb-6">Peer Group Categories</h3>
                    <div class="flex flex-wrap justify-center gap-3">
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">d2c</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">climate-tech</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">crypto</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">education</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">fashion</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">female-founders</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">fintech</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">food-bev</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">saas</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">health-tech</span>
                        <span class="bg-gray-100 text-gray-800 px-4 py-2 rounded-full text-sm">more</span>
                    </div>
                </div>

                <!-- Testimonial -->
                <div class="bg-gray-50 rounded-xl p-8 max-w-3xl mx-auto">
                    <blockquote class="text-xl italic text-gray-800 mb-4">
                        "Having an expert advisor that knows what you're experiencing and has been through this before is incredibly helpful."
                    </blockquote>
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-pink-100 mr-4 flex items-center justify-center">
                            <span class="font-bold text-pink-600">CP</span>
                        </div>
                        <div>
                            <p class="font-bold">Christina Perla</p>
                            <p class="text-gray-600">Founder, MakeLab</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10x Your Rolodex -->
    <section class="py-16 bg-gradient-to-r from-blue-50 to-purple-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-4">10x Your Rolodex</h2>
                <p class="text-gray-600 text-center mb-12 max-w-3xl mx-auto">
                    Weekly curated Speed Networking events - like Tinder for Founders, on steroids.
                </p>

                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-green-500 mt-1 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Get More Customers</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-green-500 mt-1 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Find Investors</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-green-500 mt-1 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-700">Build Strategic Partnerships</span>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <h3 class="text-2xl font-bold mb-4">Masterclasses from World-renowned Founders</h3>
                        <p class="text-gray-600 mb-6">650+ video classes covering every aspect of starting a company.</p>
                        
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="text-center p-4 bg-blue-50 rounded-lg">
                                <div class="text-3xl font-bold text-blue-700">23M</div>
                                <div class="text-sm text-gray-600">Customers Acquired</div>
                            </div>
                            <div class="text-center p-4 bg-purple-50 rounded-lg">
                                <div class="text-3xl font-bold text-purple-700">237K</div>
                                <div class="text-sm text-gray-600">Startup Launches</div>
                            </div>
                            <div class="text-center p-4 bg-green-50 rounded-lg">
                                <div class="text-3xl font-bold text-green-700">15</div>
                                <div class="text-sm text-gray-600">Startup IPOs</div>
                            </div>
                        </div>
                        
                        <a href="/courses" class="block w-full bg-blue-600 text-white text-center py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                            Browse Masterclasses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Get More Customers -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Get More Customers</h2>
                <p class="text-gray-600 mb-8 max-w-3xl mx-auto">
                    Supercharge your acquisition efforts, from first customer to millions.
                </p>
                <a href="/customer-acquisition" class="inline-block bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                    Launched on our Platforms
                </a>
            </div>
        </div>
    </section>

    <!-- Raise Capital -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-4">Looking for Funding?</h2>
                <p class="text-gray-600 text-center mb-12 max-w-3xl mx-auto">
                    We've helped startups raise over $600 million. Get help with every aspect of your fundraise.
                </p>

                <div class="grid md:grid-cols-4 gap-6 mb-12">
                    <div class="bg-white p-6 rounded-lg shadow text-center">
                        <h3 class="font-bold mb-2">Fundraise Strategy</h3>
                        <p class="text-sm text-gray-600">Complete roadmap</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow text-center">
                        <h3 class="font-bold mb-2">Pitch Deck Creation</h3>
                        <p class="text-sm text-gray-600">Professional templates</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow text-center">
                        <h3 class="font-bold mb-2">Step-by-Step Courses</h3>
                        <p class="text-sm text-gray-600">Interactive learning</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow text-center">
                        <h3 class="font-bold mb-2">Investor Research</h3>
                        <p class="text-sm text-gray-600">Targeted matching</p>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl p-8">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="text-center md:text-left mb-6 md:mb-0">
                            <div class="text-4xl font-bold">$600 Million</div>
                            <p class="text-xl">Raised by Startups</p>
                            <p class="text-blue-100 mt-2">15 Startup IPOs</p>
                        </div>
                        <a href="/funding" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                            Get Funding Help
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Courses -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4">Interactive Courses</h2>
                <p class="text-gray-600 mb-8 max-w-3xl mx-auto">
                    Step-by-step guides on validating ideas, crafting pitch decks, finding investors, and more.
                </p>
                <a href="/courses" class="inline-block bg-purple-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-purple-700 transition">
                    Browse Courses
                </a>
            </div>
        </div>
    </section>

    <!-- Get Expert Help -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-center mb-12">Get Expert Help</h2>

                <div class="grid md:grid-cols-2 gap-12">
                    <!-- Connect with Experts -->
                    <div>
                        <h3 class="text-2xl font-bold mb-6">Connect Directly with Experts</h3>
                        <p class="text-gray-700 mb-6">
                            Get instant answers on any topic from "How to Optimize Facebook Spend" to "Review my Pitch Deck".
                        </p>
                        
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-8">
                            <span class="bg-blue-100 text-blue-800 px-3 py-2 rounded text-sm text-center">Funding</span>
                            <span class="bg-purple-100 text-purple-800 px-3 py-2 rounded text-sm text-center">Legal</span>
                            <span class="bg-green-100 text-green-800 px-3 py-2 rounded text-sm text-center">Finance</span>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-2 rounded text-sm text-center">Marketing</span>
                            <span class="bg-red-100 text-red-800 px-3 py-2 rounded text-sm text-center">Product</span>
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-2 rounded text-sm text-center">Sales</span>
                            <span class="bg-pink-100 text-pink-800 px-3 py-2 rounded text-sm text-center">Scaling</span>
                            <span class="bg-teal-100 text-teal-800 px-3 py-2 rounded text-sm text-center">Strategy</span>
                            <span class="bg-gray-100 text-gray-800 px-3 py-2 rounded text-sm text-center">Hiring</span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600">17K+</div>
                                <div class="text-sm text-gray-600">Questions Answered</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600">73K</div>
                                <div class="text-sm text-gray-600">Expert Calls</div>
                            </div>
                        </div>
                    </div>

                    <!-- Live Chat -->
                    <div class="bg-white rounded-xl shadow-lg p-8">
                        <h3 class="text-2xl font-bold mb-6">Live Chat 24x7</h3>
                        <p class="text-gray-700 mb-6">
                            Get live feedback from experienced founders. Like having an advisory board in your pocket.
                        </p>
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <div class="flex items-center mb-3">
                                <div class="w-10 h-10 rounded-full bg-blue-500 mr-3"></div>
                                <div>
                                    <div class="font-bold">Founder Expert</div>
                                    <div class="text-sm text-gray-600">Online now</div>
                                </div>
                            </div>
                            <p class="text-gray-700 italic">"Happy to help with your pitch deck review! Send it over."</p>
                        </div>
                        <a href="/community" class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-bold hover:bg-green-700 transition">
                            Join Community Chat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 bg-gradient-to-r from-blue-900 to-purple-900 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-6">Grow your startup like crazy without giving up equity.</h2>
            <p class="text-xl mb-10 max-w-3xl mx-auto">Join thousands of successful founders who have scaled with our platform.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="bg-white text-blue-900 px-8 py-4 rounded-lg font-bold text-lg hover:bg-blue-50 transition shadow-lg">
                    Start Free Trial
                </a>
                <a href="/demo" class="border-2 border-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white/10 transition">
                    Book a Demo
                </a>
            </div>
            <p class="mt-6 text-blue-200">No credit card required • 14-day free trial</p>
        </div>
    </section>
</main>
@endsection
