@extends('layouts.app')

@section('title', 'Partners & Perks - Startups Platform')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <!-- Header with Navigation -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-4">
            <nav class="flex items-center text-sm text-gray-600">
                <a href="/" class="text-gray-400 hover:text-gray-600">Home</a>
                <span class="mx-2">›</span>
                <a href="/perks" class="text-gray-400 hover:text-gray-600">Perks</a>
                <span class="mx-2">›</span>
                <span class="text-gray-900 font-medium">Partners</span>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-50 to-indigo-100 py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Every startup service you use, at a fraction of the price
                </h1>
                <p class="text-xl text-gray-700 mb-10 max-w-3xl mx-auto">
                    Exclusive discounts and benefits from the world's best tools and services for startups
                </p>
                <div class="inline-flex items-center bg-white px-6 py-3 rounded-full shadow-sm">
                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold text-gray-800">Save thousands on essential tools</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Partners Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Featured Partners</h2>
            
            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Google Cloud -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-2xl p-8 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <span class="bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-full">FEATURED</span>
                        <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center shadow-sm">
                            <span class="text-2xl font-bold text-blue-600">GC</span>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Google Cloud</h3>
                    <p class="text-gray-600 mb-6">Start and Scale with the Google for Startups Cloud Program</p>
                    <div class="bg-white rounded-lg p-4 border border-blue-100">
                        <div class="text-xs font-semibold text-blue-500 uppercase tracking-wider mb-1">BENEFIT</div>
                        <div class="text-lg font-bold text-gray-900">Up to $200,000 in Credits</div>
                    </div>
                </div>

                <!-- Hubspot -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 rounded-2xl p-8 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <span class="bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full">FEATURED</span>
                        <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center shadow-sm">
                            <span class="text-2xl font-bold text-orange-600">HS</span>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Hubspot</h3>
                    <p class="text-gray-600 mb-6">The ultimate platform for inbound marketing, sales, and customer service under one roof.</p>
                    <div class="bg-white rounded-lg p-4 border border-orange-100">
                        <div class="text-xs font-semibold text-orange-500 uppercase tracking-wider mb-1">BENEFIT</div>
                        <div class="text-lg font-bold text-gray-900">30-75% Off over 1-3 Years</div>
                    </div>
                </div>

                <!-- Stripe -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-2xl p-8 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <span class="bg-purple-500 text-white text-xs font-bold px-3 py-1 rounded-full">FEATURED</span>
                        <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center shadow-sm">
                            <span class="text-2xl font-bold text-purple-600">ST</span>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Stripe</h3>
                    <p class="text-gray-600 mb-6">Stripe makes it easy for businesses of all sizes to accept payments and manage their businesses online.</p>
                    <div class="bg-white rounded-lg p-4 border border-purple-100">
                        <div class="text-xs font-semibold text-purple-500 uppercase tracking-wider mb-1">BENEFIT</div>
                        <div class="text-lg font-bold text-gray-900">No fees on the first $10,000 in processed payments</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- All Partners Grid -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-3xl font-bold text-center text-gray-900 mb-4">All Partner Benefits</h2>
                <p class="text-gray-600 text-center mb-12 max-w-3xl mx-auto">
                    Access exclusive discounts and offers from our network of premium partners
                </p>

                <!-- Partners Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Partner Item Template -->
                    <?php
                    $partners = [
                        [
                            'name' => 'Google Cloud',
                            'description' => 'A full suite of cloud computing services designed to help businesses build, innovate, and scale.',
                            'benefit' => 'Up to $200,000 in Credits',
                            'category' => 'Cloud Services',
                            'icon_color' => 'blue'
                        ],
                        [
                            'name' => 'Zendesk',
                            'description' => 'The sophisticated business software for customer engagement that\'s putting all customer interactions in one dynamic interface.',
                            'benefit' => 'Get 6 months free of Zendesk Support and Sales CRM',
                            'category' => 'Customer Support',
                            'icon_color' => 'green'
                        ],
                        [
                            'name' => 'Hubspot',
                            'description' => 'The ultimate platform for inbound marketing, sales, and customer service under one roof.',
                            'benefit' => '30-75% Off over 1-3 Years',
                            'category' => 'Marketing',
                            'icon_color' => 'orange'
                        ],
                        [
                            'name' => 'RevSend',
                            'description' => 'Send gifts that help grow your business',
                            'benefit' => 'Starter Plan: Free for 1 Year',
                            'category' => 'Gifting',
                            'icon_color' => 'red'
                        ],
                        [
                            'name' => 'Notion',
                            'description' => 'Your all-in-one workspace for notes, tasks, wikis, and databases.',
                            'benefit' => '6 Months Free of Notion\'s Plus Plan, Including Unlimited AI',
                            'category' => 'Productivity',
                            'icon_color' => 'gray'
                        ],
                        [
                            'name' => 'Vouch',
                            'description' => 'Simple, effective, and designed for startups.',
                            'benefit' => '5% off premium',
                            'category' => 'Insurance',
                            'icon_color' => 'indigo'
                        ],
                        [
                            'name' => 'Telescope',
                            'description' => 'Validate your big ideas and scale your business, with unlimited UX, UI, and digital design, along with bespoke product strategy tailored to you.',
                            'benefit' => '£3,000 Off First Month',
                            'category' => 'Design',
                            'icon_color' => 'purple'
                        ],
                        [
                            'name' => 'Makelab',
                            'description' => 'Makelab is a 3D printing service in NYC that prints parts, prototypes, displays, and more for companies.',
                            'benefit' => '25% off for 6 Months',
                            'category' => 'Manufacturing',
                            'icon_color' => 'orange'
                        ],
                        [
                            'name' => 'Capbase',
                            'description' => 'Capbase puts your startup on a rock-solid legal & financial foundation',
                            'benefit' => '30% Off',
                            'category' => 'Legal',
                            'icon_color' => 'blue'
                        ],
                        [
                            'name' => 'Airtable',
                            'description' => 'Airtable enables collaboration by combining the flexibility of a spreadsheet with the power of a database.',
                            'benefit' => '$500 Airtable credit & access to Airtable for Startups',
                            'category' => 'Productivity',
                            'icon_color' => 'blue'
                        ],
                        [
                            'name' => 'Woodpecker',
                            'description' => 'Emails and follow-ups sent automatically from your mailbox.',
                            'benefit' => 'First month free + 20% off',
                            'category' => 'Marketing',
                            'icon_color' => 'green'
                        ],
                        [
                            'name' => 'Stripe Atlas',
                            'description' => 'With Stripe Atlas, your company can be set up within days. They help with all the paperwork.',
                            'benefit' => '$100 Off Business Formation',
                            'category' => 'Legal',
                            'icon_color' => 'purple'
                        ],
                        [
                            'name' => 'Canva',
                            'description' => 'Design presentations, social media graphics, and more with Canva\'s drag-and-drop format and layouts.',
                            'benefit' => '30 Days Free',
                            'category' => 'Design',
                            'icon_color' => 'pink'
                        ],
                        [
                            'name' => 'Chargebee',
                            'description' => 'Chargebee\'s subscription management solution helps you handle all the aspects of the subscription life cycle.',
                            'benefit' => 'Free for up to 2 Years',
                            'category' => 'Finance',
                            'icon_color' => 'blue'
                        ],
                        [
                            'name' => 'SlideBean',
                            'description' => 'Design professional presentations in seconds using SlideBean\'s AI-powered presentation software.',
                            'benefit' => '25% Off',
                            'category' => 'Productivity',
                            'icon_color' => 'purple'
                        ],
                        [
                            'name' => 'Clarus R+D',
                            'description' => 'Clarus tax credit software streamlines R&D studies and maximizes ROI.',
                            'benefit' => '10% Off',
                            'category' => 'Finance',
                            'icon_color' => 'green'
                        ],
                        [
                            'name' => 'Carta',
                            'description' => 'Changing the way private company investors, Founders, and employees manage their equity and ownership.',
                            'benefit' => '20% Off Cap Table Management',
                            'category' => 'Finance',
                            'icon_color' => 'blue'
                        ],
                        [
                            'name' => 'Fiverr',
                            'description' => 'The world\'s largest marketplace for freelance services.',
                            'benefit' => '20% off first purchase',
                            'category' => 'Freelance',
                            'icon_color' => 'green'
                        ],
                        [
                            'name' => 'Brex',
                            'description' => 'The corporate charge card for startups that doesn\'t require a personal guarantee.',
                            'benefit' => 'Up to 40,000 Points (Worth $400)',
                            'category' => 'Finance',
                            'icon_color' => 'indigo'
                        ],
                        [
                            'name' => 'Tailor Brands',
                            'description' => 'Kick start your business with good branding and design.',
                            'benefit' => '40% off Tailor Brand plans',
                            'category' => 'Design',
                            'icon_color' => 'purple'
                        ],
                        [
                            'name' => 'Launchrock',
                            'description' => 'The Launchrock marketing platform has helped over 500,000 startups acquire 19 million early customers to quickly scale their company launches.',
                            'benefit' => 'Free Unlimited Account',
                            'category' => 'Marketing',
                            'icon_color' => 'orange'
                        ],
                        [
                            'name' => 'Fundable',
                            'description' => 'Fundable has helped startups in every industry generate over $500 million in capital commitments from qualified investors using its streamlined platform.',
                            'benefit' => 'One Free Fundraise',
                            'category' => 'Funding',
                            'icon_color' => 'blue'
                        ],
                        [
                            'name' => 'Clarity.fm',
                            'description' => 'Clarity provides access to over 20,000 world-class mentors and subject matter experts on every topic from customer acquisition to fundraising to legal challenges and more.',
                            'benefit' => '15% Discount on All Bookings',
                            'category' => 'Mentorship',
                            'icon_color' => 'green'
                        ],
                        [
                            'name' => 'Bizplan',
                            'description' => 'A modern take on startup business planning that walks Founders through every step of plan creation from articulating the problem to delivering comprehensive financial projections.',
                            'benefit' => 'Free Unlimited Account',
                            'category' => 'Business Planning',
                            'icon_color' => 'purple'
                        ],
                        [
                            'name' => 'Growth Division',
                            'description' => 'Helping startups go-to-market through a community of growth experts.',
                            'benefit' => '50% off Growth Strategy',
                            'category' => 'Marketing',
                            'icon_color' => 'indigo'
                        ],
                        [
                            'name' => 'Fig Learning',
                            'description' => 'Launch your online learning programs with Fig Learning. The all-in-one eLearning solution for Small & Mid-sized businesses.',
                            'benefit' => '20% off all products and services',
                            'category' => 'Education',
                            'icon_color' => 'blue'
                        ],
                    ];
                    ?>
                    
                    @foreach($partners as $partner)
                    <div class="bg-white rounded-xl border border-gray-200 hover:border-blue-300 hover:shadow-lg transition-all duration-300 overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-start mb-4">
                                <div class="w-12 h-12 bg-{{ $partner['icon_color'] }}-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                                    <span class="text-lg font-bold text-{{ $partner['icon_color'] }}-600">
                                        {{ substr($partner['name'], 0, 2) }}
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-lg font-bold text-gray-900">{{ $partner['name'] }}</h3>
                                        <span class="text-xs font-semibold px-2 py-1 bg-gray-100 text-gray-700 rounded">
                                            {{ $partner['category'] }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-2">{{ $partner['description'] }}</p>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Benefit</div>
                                        <div class="text-base font-bold text-gray-900">{{ $partner['benefit'] }}</div>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                        Claim Offer →
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Note for unavailable services -->
                <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg max-w-3xl mx-auto">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-sm text-yellow-800">
                            <span class="font-semibold">Note:</span> Some partner benefits like SendGrid are temporarily unavailable but will return soon.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-blue-900 to-indigo-900 text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Access All Partner Benefits</h2>
                <p class="text-xl mb-8 opacity-90">
                    Join thousands of startups saving thousands on essential tools. These exclusive offers are available only to our members.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/register" class="bg-white text-blue-900 hover:bg-gray-100 px-8 py-4 rounded-lg font-bold text-lg transition-colors duration-300 shadow-lg hover:shadow-xl">
                        Join Now & Get All Perks
                    </a>
                    <a href="/pricing" class="bg-transparent border-2 border-white hover:bg-white/10 px-8 py-4 rounded-lg font-bold text-lg transition-colors duration-300">
                        View Membership Plans
                    </a>
                </div>
                <div class="mt-8 grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                    <div class="text-center">
                        <div class="text-3xl font-bold">25+</div>
                        <div class="text-blue-200 text-sm">Premium Partners</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">$200K</div>
                        <div class="text-blue-200 text-sm">Max Value</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">100%</div>
                        <div class="text-blue-200 text-sm">Exclusive</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Note -->
    <div class="bg-gray-900 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <p class="text-gray-400">
                    Perks and offers are subject to change. Some benefits require active membership.
                    Contact support for help claiming partner benefits.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: transform 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
    }
    .partner-card {
        transition: all 0.3s ease;
    }
    .partner-card:hover {
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>

<script>
    // Add smooth scrolling for anchor links
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.partner-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.classList.add('shadow-lg');
            });
            card.addEventListener('mouseleave', function() {
                this.classList.remove('shadow-lg');
            });
        });
    });
</script>
@endsection
