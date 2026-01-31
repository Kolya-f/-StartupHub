@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-primary-500 via-purple-500 to-primary-600"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center opacity-20"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    Get Started with <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">StartupHub</span>
                </h1>
                <p class="text-2xl text-white/90 mb-10 max-w-3xl mx-auto">
                    Join the world's largest community of entrepreneurs
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Tell us your goal section -->
        <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 mb-16">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Tell us your goal.</h2>
                <p class="text-2xl text-gray-600 mb-8">We'll show you how to get there.</p>
                
                <!-- Goal selection buttons -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto mb-12">
                    @foreach([
                        ['icon' => 'fa-lightbulb', 'title' => 'Validate Idea', 'desc' => 'Test if your startup idea has potential'],
                        ['icon' => 'fa-rocket', 'title' => 'Launch Product', 'desc' => 'Build and launch your MVP'],
                        ['icon' => 'fa-chart-line', 'title' => 'Grow Business', 'desc' => 'Scale your existing startup']
                    ] as $goal)
                    <div class="bg-gray-50 rounded-2xl p-6 text-center hover:shadow-xl transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-primary-500">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-r from-primary-100 to-secondary-100 flex items-center justify-center">
                            <i class="fas {{ $goal['icon'] }} text-2xl text-primary-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $goal['title'] }}</h3>
                        <p class="text-gray-600">{{ $goal['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
                
                <div class="max-w-2xl mx-auto bg-gradient-to-r from-green-50 to-blue-50 rounded-2xl p-8 border border-green-200">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">We recommend a Basic Membership.</h3>
                    <p class="text-gray-600 mb-6">Perfect for getting started with essential tools and learning resources.</p>
                    
                    <div class="bg-white rounded-xl p-6 mb-6">
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-4">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">Startup Courses</h4>
                                <p class="text-gray-600">Access to comprehensive startup courses</p>
                            </div>
                            <div class="mt-2 md:mt-0">
                                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                            </div>
                        </div>
                        
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">Startup Discounts</h4>
                                <p class="text-gray-600">Exclusive deals on top startup tools</p>
                            </div>
                            <div class="mt-2 md:mt-0">
                                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Section -->
        <div class="bg-gradient-to-r from-gray-900 to-black rounded-3xl shadow-2xl p-8 md:p-12 mb-16">
            <div class="text-center mb-8">
                <h2 class="text-4xl font-bold text-white mb-4">Start Your Journey Today</h2>
                <p class="text-xl text-white/80">Join thousands of successful founders</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-6xl mx-auto">
                <!-- Left side - Payment details -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Due Today</h3>
                    
                    <div class="text-center mb-8">
                        <div class="text-6xl font-bold text-white mb-2">$29.00</div>
                        <p class="text-white/70">Renews at $29.00 every month. Cancel anytime.</p>
                    </div>
                    
                    <div class="space-y-6">
                        <h4 class="text-xl font-bold text-white mb-4">Confirm Your Info</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-white/80 mb-2">First Name</label>
                                <input type="text" class="w-full bg-white/10 border border-white/30 rounded-xl px-4 py-3 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="John">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-white/80 mb-2">Last Name</label>
                                <input type="text" class="w-full bg-white/10 border border-white/30 rounded-xl px-4 py-3 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Doe">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">Email</label>
                            <input type="email" class="w-full bg-white/10 border border-white/30 rounded-xl px-4 py-3 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="john@example.com">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">Phone Number - Include country code if outside U.S.</label>
                            <input type="tel" class="w-full bg-white/10 border border-white/30 rounded-xl px-4 py-3 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="+1 (555) 123-4567">
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" id="terms" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                            <label for="terms" class="ml-2 text-sm text-white/80">
                                Submission confirms agreement to our Terms of Service
                            </label>
                        </div>
                        
                        <button class="w-full bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-bold py-4 rounded-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                            Get Started Now
                        </button>
                    </div>
                </div>
                
                <!-- Right side - Stats and alternative plans -->
                <div class="space-y-8">
                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-4">
                        @foreach([
                            ['value' => '1M+', 'label' => 'Startups'],
                            ['value' => '$700M+', 'label' => 'Raised'],
                            ['value' => '4.7', 'label' => 'on TrustPilot'],
                            ['value' => '50+', 'label' => 'Countries']
                        ] as $stat)
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold text-white">{{ $stat['value'] }}</div>
                            <div class="text-sm text-white/70">{{ $stat['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- OR separator -->
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-white/30"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-gray-900 text-white/60">OR</span>
                        </div>
                    </div>
                    
                    <!-- Alternative plans button -->
                    <div class="text-center">
                        <h4 class="text-xl font-bold text-white mb-4">Explore All Plans</h4>
                        <a href="#" class="inline-block bg-white text-gray-900 font-bold py-4 px-8 rounded-xl hover:bg-gray-100 transition-all duration-300">
                            Compare Membership Options <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Plans Section -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Choose Your <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">Membership</span></h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @foreach([
                    [
                        'name' => 'Basic',
                        'price' => '$29',
                        'period' => '/mo',
                        'tagline' => 'Perfect for getting started with essential tools and learning.',
                        'features' => [
                            'Startup Courses - Access to comprehensive startup courses',
                            'Startup Discounts - Exclusive deals on top startup tools',
                            'Member Matching - Get introduced to relevant members',
                            'Virtual Meetups - Weekly networking events',
                            'Expert Workshops - Daily sessions with industry experts',
                            'Advisor Office Hours - Personal guidance from advisors',
                            'Investor Database - Access to curated investor contacts',
                            'Investor Match & Outreach - Curated investor list with outreach'
                        ],
                        'popular' => false,
                        'color' => 'from-blue-500 to-cyan-500'
                    ],
                    [
                        'name' => 'Community',
                        'price' => '$99',
                        'period' => '/mo',
                        'tagline' => 'Connect with founder peers and access expert-led workshops.',
                        'features' => [
                            'Everything in Basic, plus:',
                            'Priority Community Access',
                            'Advanced Networking Tools',
                            'Group Coaching Sessions',
                            'Exclusive Workshops',
                            'Early Access to New Features'
                        ],
                        'popular' => false,
                        'color' => 'from-purple-500 to-pink-500'
                    ],
                    [
                        'name' => 'Advisor',
                        'price' => '$299',
                        'period' => '/mo',
                        'tagline' => '1-1 access to advisors for personalized guidance and fundraising tools.',
                        'features' => [
                            'Everything in Community, plus:',
                            '1-on-1 Advisor Sessions',
                            'Fundraising Support',
                            'Pitch Deck Review',
                            'Investor Introductions',
                            'Personalized Roadmap'
                        ],
                        'popular' => true,
                        'color' => 'from-orange-500 to-red-500'
                    ]
                ] as $plan)
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 {{ $plan['popular'] ? 'border-primary-500' : 'border-gray-200' }} hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    @if($plan['popular'])
                    <div class="bg-gradient-to-r {{ $plan['color'] }} text-white text-center py-3">
                        <span class="font-bold">Most Popular</span>
                    </div>
                    @endif
                    
                    <div class="p-8">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan['name'] }}</h3>
                            <div class="flex items-center justify-center mb-2">
                                <span class="text-5xl font-bold bg-gradient-to-r {{ $plan['color'] }} bg-clip-text text-transparent">{{ $plan['price'] }}</span>
                                <span class="text-gray-600 ml-2">{{ $plan['period'] }}</span>
                            </div>
                            <p class="text-gray-600">{{ $plan['tagline'] }}</p>
                        </div>
                        
                        <div class="space-y-4 mb-8">
                            @foreach($plan['features'] as $feature)
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">{{ $feature }}</span>
                            </div>
                            @endforeach
                        </div>
                        
                        <button class="w-full bg-gradient-to-r {{ $plan['color'] }} text-white font-bold py-4 rounded-xl hover:shadow-xl transition-all duration-300">
                            Get Started with {{ $plan['name'] }}
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Comparison Table -->
        <div class="bg-gray-50 rounded-3xl p-8 mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Detailed <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">Comparison</span></h2>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-left p-4">Feature</th>
                            <th class="text-center p-4 bg-white rounded-tl-xl">Basic<br><span class="text-2xl font-bold">$29/mo</span></th>
                            <th class="text-center p-4 bg-white">Community<br><span class="text-2xl font-bold">$99/mo</span></th>
                            <th class="text-center p-4 bg-white rounded-tr-xl">Advisor<br><span class="text-2xl font-bold">$299/mo</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach([
                            ['feature' => 'Master the Startup Fundamentals', 'desc' => 'Get unlimited access to our library of extensive courses covering everything from idea validation, product development, pitch decks, and funding. Learn at your own pace with video lessons, playbooks, and interactive exercises.'],
                            ['feature' => 'Save $25K+ on Essential Startup Tools', 'desc' => 'Get $25,000+ in credits and savings from Google Cloud, Stripe, HubSpot, and 50+ other services. These perks alone can pay for your membership many times over!'],
                            ['feature' => 'Find Your Perfect Co-Founder, Hire, or Mentor', 'desc' => 'Our AI-powered matching system connects you with members who have complementary skills, experience, or interests. Get warm introductions to potential co-founders, advisors, or partners.'],
                            ['feature' => 'Network at Virtual Meetups', 'desc' => 'Join weekly virtual meetups organized by industry, stage, or interest. These casual video calls are perfect for making connections and getting help during your startup journey.'],
                            ['feature' => 'Daily Workshops led by Experts and Advisors', 'desc' => 'Attend daily live workshops led by successful founders, VCs, and industry experts. Topics include fundraising, marketing, product development, and more.'],
                            ['feature' => 'Get 1-on-1 Access to Advisors', 'desc' => 'Book monthly 1-on-1 calls with experienced advisors. Get personalized feedback on your pitch deck, business model, go-to-market strategy, product development, or any other challenge you are facing.'],
                            ['feature' => 'Access 10K+ Investors with Contact Information', 'desc' => 'Search our database of 10,000+ angel, VCs, and other investors with detailed profiles, investment criteria, and contact information. Filter by industry, stage, check size, location, and more.'],
                            ['feature' => 'AI-Powered Investor Matching & Outreach Tools', 'desc' => 'Get a personalized list of investors curated to match your startup is industry, stage, and funding needs. Use our AI-powered tools to craft compelling outreach emails and track your investor communications.']
                        ] as $item)
                        <tr class="hover:bg-gray-100">
                            <td class="p-6">
                                <div class="font-bold text-gray-900">{{ $item['feature'] }}</div>
                                <div class="text-sm text-gray-600 mt-1">{{ $item['desc'] }}</div>
                            </td>
                            <td class="text-center p-6"><i class="fas fa-check text-green-500 text-xl"></i></td>
                            <td class="text-center p-6"><i class="fas fa-check text-green-500 text-xl"></i></td>
                            <td class="text-center p-6"><i class="fas fa-check text-green-500 text-xl"></i></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="text-center mt-12">
                <div class="inline-flex space-x-8">
                    <a href="#" class="text-primary-600 hover:text-primary-700 font-bold">Still not sure?</a>
                    <button class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-bold py-3 px-8 rounded-xl hover:shadow-xl transition-all duration-300">
                        Talk to Our Team
                    </button>
                </div>
            </div>
        </div>

        <!-- Success Stories Section -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Join Over <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">1 Million Startups</span> on our Platform</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Left column -->
                <div class="space-y-8">
                    <!-- Satisfaction rating -->
                    <div class="bg-gradient-to-br from-green-50 to-blue-50 rounded-2xl p-8">
                        <div class="text-center mb-6">
                            <div class="text-6xl font-bold bg-gradient-to-r from-green-500 to-blue-500 bg-clip-text text-transparent">96%</div>
                            <div class="text-xl font-bold text-gray-900 mt-2">Founder Satisfaction Rating</div>
                        </div>
                        <div class="bg-white rounded-xl p-6">
                            <div class="flex items-start mb-4">
                                <div class="avatar w-12 h-12 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold mr-4">
                                    JW
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900">James Wilson</div>
                                    <div class="text-sm text-gray-500">Co-Founder, ReUser</div>
                                </div>
                            </div>
                            <p class="text-gray-600 italic">"My Advisor listened to my problem, explored different solutions, and then provided different opportunities for further exploration. I would highly recommend this session."</p>
                        </div>
                    </div>
                    
                    <!-- Podcast review -->
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h4 class="text-xl font-bold text-gray-900 mb-4">Startup Therapy Podcast</h4>
                        <p class="text-gray-600 mb-4">Great Startup Advice</p>
                        <p class="text-gray-600 mb-6">"I feel like a Startup Expert and it comes in handy with my consultancy work after listening to every podcast on their channel. These two Co-Founders have not only great startup advice but the psychology of Startups is very deep..."</p>
                        <div class="text-sm text-gray-500">@ScottSorgent</div>
                    </div>
                </div>
                
                <!-- Right column -->
                <div class="space-y-8">
                    <!-- Stats grid -->
                    <div class="grid grid-cols-2 gap-6">
                        @foreach([
                            ['value' => '1,000,000', 'label' => 'Number of Emails (Users)', 'color' => 'from-blue-500 to-cyan-500'],
                            ['value' => '237,000', 'label' => 'Number of Launched Sites', 'color' => 'from-purple-500 to-pink-500'],
                            ['value' => '17,000', 'label' => 'Number of Questions Answered', 'color' => 'from-orange-500 to-red-500'],
                            ['value' => '50,000+', 'label' => 'Active Community Members', 'color' => 'from-green-500 to-teal-500']
                        ] as $stat)
                        <div class="bg-gradient-to-br {{ $stat['color'] }} text-white rounded-2xl p-6">
                            <div class="text-2xl font-bold mb-2">{{ $stat['value'] }}</div>
                            <div class="text-sm opacity-90">{{ $stat['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Success stories -->
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <div class="flex items-start mb-6">
                            <div class="avatar w-12 h-12 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold mr-4">
                                CP
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">Christina Perla</div>
                                <div class="text-sm text-gray-500">Founder, MakeLab</div>
                            </div>
                        </div>
                        <p class="text-gray-600 italic mb-6">"As a founder, sh!t gets overwhelming and oftentimes lonely. As you reach more and more success, it gets harder and harder to find a support group, someone to help you see wider, bigger. Having an expert advisor that knows what you're experiencing and has been through this before is incredibly helpful. It's completely invaluable and it's hard to put a price tag on it."</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Funding Success Stories -->
        <div class="mb-16">
            <h3 class="text-2xl font-bold text-center text-gray-900 mb-8">Funding <span class="bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">Success Stories</span></h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['name' => 'ThredUp', 'amount' => '$505,000,000', 'category' => 'Launchrock'],
                    ['name' => 'Lower.com', 'amount' => '$100,000,000', 'category' => 'Accelerator'],
                    ['name' => 'Branch Insurance', 'amount' => '$229,500,000', 'category' => 'Accelerator'],
                    ['name' => 'Arcimoto', 'amount' => '$45,000,000', 'category' => 'Fundable'],
                    ['name' => 'Instacart', 'amount' => '$2,740,000,000', 'category' => 'Launchrock'],
                    ['name' => 'UNYQ', 'amount' => '$23,000,000', 'category' => 'Fundable'],
                    ['name' => 'Laird Superfood', 'amount' => '$51,000,000', 'category' => 'Fundable'],
                    ['name' => 'Owlet', 'amount' => '$178,000,000', 'category' => 'Fundable']
                ] as $company)
                <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
                    <div class="text-sm text-primary-600 font-semibold mb-2">{{ $company['category'] }}</div>
                    <div class="text-lg font-bold text-gray-900 mb-2">{{ $company['name'] }}</div>
                    <div class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">{{ $company['amount'] }}</div>
                    <div class="text-sm text-gray-500 mt-2">Total Raised</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
.avatar {
    display: flex;
    align-items: center;
    justify-content: center;
}

.nav-link {
    @apply text-gray-700 hover:text-primary-600 transition-colors duration-300 font-medium;
}

.nav-link.active {
    @apply text-primary-600;
}

.card {
    @apply bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300;
}

.badge {
    @apply bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full;
}

.btn-primary {
    @apply bg-gradient-to-r from-primary-500 to-secondary-500 text-white hover:shadow-2xl transition-all duration-300;
}

.animate-slide-up {
    animation: slideUp 0.6s ease-out;
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}
</style>
@endsection
