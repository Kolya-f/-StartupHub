@extends('layouts.app')

@section('title', 'Perks - Startups Platform')

@section('content')
<div class="bg-gradient-to-b from-white to-blue-50 min-h-screen">
    <!-- Hero Section -->
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-6xl mx-auto">
            <!-- Header with navigation -->
            <div class="mb-8">
                <nav class="flex items-center text-sm text-gray-600 mb-6">
                    <a href="/" class="text-gray-400 hover:text-gray-600">Home</a>
                    <span class="mx-2">›</span>
                    <span class="text-gray-900 font-medium">Perks</span>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Startup Perks & Benefits</h1>
                <p class="text-xl text-gray-600 mb-8">
                    Exclusive discounts, credits, and special offers from our premium partners
                </p>
            </div>

            <!-- Main Content -->
            <div class="grid lg:grid-cols-3 gap-8 mb-12">
                <!-- Left Column - Intro -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Access Premium Partner Benefits</h2>
                        
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-blue-50 rounded-xl p-6">
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-bold">Cloud Credits</h3>
                                </div>
                                <p class="text-gray-600">Up to $200,000 in Google Cloud credits for eligible startups.</p>
                            </div>
                            
                            <div class="bg-green-50 rounded-xl p-6">
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm2.5 3a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm6.207.293a1 1 0 00-1.414 0l-6 6a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414zM12.5 10a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-bold">Software Discounts</h3>
                                </div>
                                <p class="text-gray-600">30-75% off on tools like Hubspot, Stripe, and Canva.</p>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl p-8">
                            <h3 class="text-2xl font-bold mb-4">Ready to Access All Benefits?</h3>
                            <p class="mb-6 opacity-90">Join our platform to unlock exclusive partner offers worth thousands of dollars.</p>
                            <a href="/perks/partners" class="inline-flex items-center bg-white text-blue-600 hover:bg-gray-100 px-6 py-3 rounded-lg font-bold transition-colors">
                                View All Partner Offers
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Quick Stats -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-bold mb-4">Quick Stats</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="text-3xl font-bold text-blue-600">25+</div>
                                <div class="text-gray-600">Premium Partners</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-green-600">$200K</div>
                                <div class="text-gray-600">Max Cloud Credits</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-purple-600">75%</div>
                                <div class="text-gray-600">Highest Discount</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-bold mb-4">Popular Partners</h3>
                        <div class="space-y-3">
                            <a href="/perks/partners#google-cloud" class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <span class="font-bold text-blue-600">GC</span>
                                </div>
                                <div>
                                    <div class="font-medium">Google Cloud</div>
                                    <div class="text-sm text-green-600">Up to $200K credits</div>
                                </div>
                            </a>
                            <a href="/perks/partners#stripe" class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <span class="font-bold text-purple-600">ST</span>
                                </div>
                                <div>
                                    <div class="font-medium">Stripe</div>
                                    <div class="text-sm text-green-600">No fees on $10K</div>
                                </div>
                            </a>
                            <a href="/perks/partners#hubspot" class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition">
                                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                    <span class="font-bold text-orange-600">HS</span>
                                </div>
                                <div>
                                    <div class="font-medium">Hubspot</div>
                                    <div class="text-sm text-green-600">30-75% off</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom CTA -->
            <div class="text-center">
                <a href="/perks/partners" class="inline-flex items-center justify-center bg-blue-600 text-white hover:bg-blue-700 px-8 py-4 rounded-lg font-bold text-lg transition-colors shadow-lg">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    View All Partner Benefits
                </a>
                <p class="mt-4 text-gray-600">Exclusive offers available only to members</p>
            </div>
        </div>
    </div>
</div>
@endsection
