@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 to-secondary-600">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center opacity-20"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    Raise Capital <span class="bg-gradient-to-r from-yellow-300 to-pink-400 bg-clip-text text-transparent">10x Faster</span>
                </h1>
                <p class="text-2xl text-white/90 mb-10 max-w-3xl mx-auto">
                    Automate your fundraise with investor matching and outreach.
                </p>
                <a href="#match" class="inline-block bg-white text-primary-600 px-8 py-4 rounded-2xl text-lg font-bold hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    Start Your Fundraise
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Process Steps -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            @foreach([
                ['icon' => 'fa-search', 'title' => 'Match', 'desc' => 'Find & rank the ideal investors.', 'color' => 'from-blue-500 to-cyan-500'],
                ['icon' => 'fa-edit', 'title' => 'Prepare', 'desc' => 'Generate the perfect email pitches.', 'color' => 'from-purple-500 to-pink-500'],
                ['icon' => 'fa-paper-plane', 'title' => 'Pitch', 'desc' => 'Automate investor email outreach.', 'color' => 'from-green-500 to-emerald-500']
            ] as $step)
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-r {{ $step['color'] }} flex items-center justify-center">
                    <i class="fas {{ $step['icon'] }} text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $step['title'] }}</h3>
                <p class="text-gray-600">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Contact Info -->
        <div class="text-center mb-16">
            <p class="text-xl text-gray-700 mb-4">Our team is happy to answer any questions. Give us a call at</p>
            <a href="tel:+18446380008" class="text-3xl font-bold text-primary-600 hover:text-primary-700">+1 844-638-0008</a>
        </div>

        <!-- Key Stats -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Key Stats</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach([
                    ['icon' => 'fa-chart-line', 'value' => 'Over 1 Million', 'label' => 'Startups'],
                    ['icon' => 'fa-money-bill-wave', 'value' => '$20B', 'label' => 'Raised from our Startups'],
                    ['icon' => 'fa-users', 'value' => '$700m+', 'label' => 'Capital Commitments'],
                    ['icon' => 'fa-trophy', 'value' => '15', 'label' => 'IPOs'],
                    ['icon' => 'fa-calendar-alt', 'value' => '11+', 'label' => 'Years of Service'],
                    ['icon' => 'fa-handshake', 'value' => '50,000+', 'label' => 'Investor Matches']
                ] as $stat)
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <i class="fas {{ $stat['icon'] }} text-primary-600 text-3xl mb-4"></i>
                    <div class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</div>
                    <div class="text-sm text-gray-600 mt-2">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Match with Ideal Investors -->
        <div id="match" class="bg-gradient-to-r from-gray-900 to-black rounded-3xl shadow-2xl p-8 md:p-12 mb-16 text-white">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold mb-6">Match with Ideal Investors</h2>
                    <p class="text-xl opacity-90 mb-6">
                        Upload your pitch deck and we'll curate a targeted list of the most relevant investors for your deal.
                    </p>
                    <p class="text-lg opacity-80 mb-8">
                        Stop guessing! We find the best investors for you. Tell us a bit about your startup and we'll do all the heavy lifting to find the most qualified investors for your deal.
                    </p>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-lg font-medium mb-3">How much do you need to raise?</label>
                            <div class="flex">
                                <span class="bg-gray-800 px-4 py-3 rounded-l-lg">USD $</span>
                                <input type="text" placeholder="500,000" class="flex-1 px-4 py-3 bg-gray-800 rounded-r-lg border-0 text-white">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-lg font-medium mb-3">Industries/Verticals:</label>
                            <input type="text" placeholder="Technology, SaaS, Healthcare..." class="w-full px-4 py-3 bg-gray-800 rounded-lg border-0 text-white">
                        </div>
                        
                        <div>
                            <label class="block text-lg font-medium mb-3">Location:</label>
                            <input type="text" placeholder="Anywhere, Silicon Valley, Remote..." class="w-full px-4 py-3 bg-gray-800 rounded-lg border-0 text-white">
                        </div>
                        
                        <button class="w-full bg-gradient-to-r from-primary-500 to-secondary-500 text-white py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300">
                            Find Investors
                        </button>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="bg-gradient-to-br from-primary-500/20 to-secondary-500/20 rounded-2xl p-8 inline-block">
                        <i class="fas fa-rocket text-white text-8xl opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verified Investors Section -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-8">Verified Investors. Ranked with Confidence.</h2>
            <p class="text-xl text-center text-gray-600 mb-12 max-w-3xl mx-auto">
                We show you exactly which investors are the best fit for your deal, and which are the most likely to respond when you reach out.
            </p>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Investor Example -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold text-xl mr-4">
                            RT
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Rick Thompson</h3>
                            <p class="text-gray-600">Angel (Individual) • USA</p>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-700">Matches:</span>
                            <span class="text-2xl font-bold text-green-600">98%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 98%"></div>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-900 mb-3">Why you should pitch:</h4>
                        <ul class="space-y-2">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>15+ years investing in startups</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Specializes in early-stage tech companies</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span>Active in your industry</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Entertainment', 'Social Media', 'Mobile Apps', 'Seed', 'SaaS', 'Marketing', 'Venture Capital'] as $tag)
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                
                <!-- Success Stories -->
                <div class="space-y-6">
                    @foreach([
                        ['company' => 'Owlet', 'amount' => '$178,000,000', 'platform' => 'Fundable'],
                        ['company' => 'Arcimoto', 'amount' => '$45,000,000', 'platform' => 'Fundable'],
                        ['company' => 'Laird Superfood', 'amount' => '$51,000,000', 'platform' => 'Fundable'],
                        ['company' => 'Athletic Greens', 'amount' => '$115,000,000', 'platform' => 'Accelerator']
                    ] as $story)
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="text-sm text-primary-600 font-semibold">{{ $story['platform'] }}</div>
                                <div class="text-lg font-bold text-gray-900">{{ $story['company'] }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold bg-gradient-to-r from-primary-600 to-secondary-600 bg-clip-text text-transparent">{{ $story['amount'] }}</div>
                                <div class="text-sm text-gray-500">Total Raised</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Prepare Your Ideal Pitch -->
        <div class="bg-gradient-to-br from-primary-50 to-secondary-50 rounded-3xl shadow-xl p-8 md:p-12 mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Prepare Your Ideal Pitch</h2>
                    <p class="text-lg text-gray-700 mb-6">
                        Our Pitch Builder generates individualized emails to send to your matched investors.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl p-6">
                            <h4 class="text-xl font-bold text-gray-900 mb-3">Customized Investor Pitch Emails</h4>
                            <p class="text-gray-600">
                                Not sure what to write in your emails? Don't worry about it - we do. We'll use your existing assets to write customized emails based on exactly what our target investor needs to see.
                            </p>
                        </div>
                        
                        <div class="bg-white rounded-xl p-6">
                            <h4 class="text-xl font-bold text-gray-900 mb-3">Comprehensive Pitch Deck Help</h4>
                            <p class="text-gray-600">
                                Is your Pitch Deck ready for prime time? We can walk you through, slide-by-slide, exactly what you need in your pitch deck and even review it for you before it goes out.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="inline-block bg-gradient-to-r from-primary-600 to-secondary-600 rounded-2xl p-8">
                        <i class="fas fa-file-powerpoint text-white text-8xl"></i>
                    </div>
                    <div class="mt-8">
                        <div class="text-4xl font-bold text-gray-900">$652,000,000</div>
                        <div class="text-gray-600">Total Funding Commitments</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Automated Investor Outreach -->
        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12 mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Automated Investor Outreach</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 rounded-2xl p-8">
                    <div class="w-16 h-16 rounded-full bg-primary-100 flex items-center justify-center mb-6">
                        <i class="fas fa-envelope text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Automatic Email Outreach</h3>
                    <p class="text-gray-600 mb-6">
                        Sending individual, customized emails to every investor is a giant pain! Connect your existing email service (Gmail, Outlook) and we'll send all of your outreach directly from you.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Gmail & Outlook integration</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Customized email templates</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Scheduled email sending</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-8">
                    <div class="w-16 h-16 rounded-full bg-secondary-100 flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-secondary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Track Every Investor Email</h3>
                    <p class="text-gray-600 mb-6">
                        We'll provide a report of which emails were sent, who opened them, and who still needs to be followed up with so you can be completely on top of your fundraising campaign.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Real-time email tracking</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Open & click analytics</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Follow-up reminders</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('get-started') }}" class="inline-block bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-12 py-4 rounded-2xl text-lg font-bold hover:shadow-xl transition-all duration-300">
                    Get Started for Free
                </a>
            </div>
        </div>

        <!-- Start a New Investor Match Form -->
        <div class="bg-white rounded-3xl shadow-xl p-8 mb-16 border-2 border-primary-100">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-8">Start a New Investor Match</h2>
            
            <div class="max-w-2xl mx-auto space-y-6">
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-3">How much do you need to raise?</label>
                    <div class="flex">
                        <span class="bg-gray-100 px-4 py-3 rounded-l-lg border border-r-0 border-gray-300">USD $</span>
                        <input type="text" placeholder="500,000" class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
                
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-3">Startup Name:</label>
                    <input type="text" placeholder="Your startup name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-3">Explain your startup:</label>
                    <textarea rows="4" placeholder="Brief description of your product/service, target market, and unique value proposition..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"></textarea>
                </div>
                
                <div>
                    <label class="block text-lg font-medium text-gray-700 mb-3">Industries & Tags:</label>
                    <input type="text" placeholder="Technology, SaaS, Healthcare, AI, FinTech..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-magic text-blue-600 text-2xl mr-3"></i>
                        <h4 class="text-lg font-bold text-gray-900">Optional: Let us do the work! ✨</h4>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Upload your pitch deck or another similar document. Our AI will automatically match investors and generate your outreach templates.
                    </p>
                    <div class="border-2 border-dashed border-blue-300 rounded-lg p-8 text-center">
                        <i class="fas fa-cloud-upload-alt text-blue-400 text-4xl mb-4"></i>
                        <p class="text-gray-600">PDF, PPT, DOC, TXT are supported, max 20MB.</p>
                        <button class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700">
                            Upload Document
                        </button>
                    </div>
                </div>
                
                <button class="w-full bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300">
                    Match with Investors
                </button>
            </div>
        </div>

        <!-- Frequent Questions -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-8">Frequent Questions</h2>
            <p class="text-xl text-center text-gray-600 mb-12">Want to know more? Here's some common questions & answers.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach([
                    ['q' => 'How long does it take to get investor matches?', 'a' => 'Typically within 24-48 hours after submitting your details.'],
                    ['q' => 'What if I don\'t have a pitch deck yet?', 'a' => 'We can help you create one or work with what you have.'],
                    ['q' => 'How many investors will I be matched with?', 'a' => 'Usually 20-50 highly relevant investors based on your criteria.'],
                    ['q' => 'Can I customize the outreach emails?', 'a' => 'Yes, you have full control over all email templates.'],
                    ['q' => 'What\'s the success rate?', 'a' => 'Startups using our system raise 3x faster on average.'],
                    ['q' => 'Is there a free trial?', 'a' => 'Yes, you can start for free and upgrade as needed.']
                ] as $faq)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h4 class="text-lg font-bold text-gray-900 mb-3">{{ $faq['q'] }}</h4>
                    <p class="text-gray-600">{{ $faq['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Plan Options -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Plan Options</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Basic Plan -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-gray-200">
                    <div class="bg-gradient-to-r from-primary-600 to-secondary-600 text-white p-8 text-center">
                        <h3 class="text-2xl font-bold mb-2">Funding Bundle</h3>
                        <div class="text-4xl font-bold">$299<span class="text-xl">/ mo</span></div>
                        <p class="opacity-90 mt-2">Investor Matching + Advisors, Events, and Education</p>
                    </div>
                    <div class="p-8">
                        <h4 class="text-lg font-bold text-gray-900 mb-4">What's Included</h4>
                        <ul class="space-y-3">
                            @foreach([
                                'Investor Matching & Outreach',
                                'Pitch Deck Builder & Review',
                                'Access to 10,000+ Investors',
                                'Email Campaign Automation',
                                'Weekly Advisor Sessions',
                                'Community Events Access'
                            ] as $feature)
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        <button class="w-full mt-8 bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-3 rounded-xl font-bold hover:shadow-lg">
                            Get Started
                        </button>
                    </div>
                </div>
                
                <!-- Pro Plan -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-primary-500 relative">
                    <div class="absolute top-0 right-0 bg-primary-500 text-white px-4 py-2 rounded-bl-lg">
                        <span class="font-bold">MOST POPULAR</span>
                    </div>
                    <div class="bg-gradient-to-r from-gray-900 to-black text-white p-8 text-center">
                        <h3 class="text-2xl font-bold mb-2">Investor Matching Pro</h3>
                        <div class="text-4xl font-bold">$2,999</div>
                        <p class="opacity-90 mt-2">Supercharge your fundraise with live guidance from our funding experts</p>
                    </div>
                    <div class="p-8">
                        <p class="text-gray-600 mb-6">Includes Lifetime Access to Investor Matching + 1 Year of Complimentary Advisor Access.</p>
                        <ul class="space-y-3">
                            @foreach([
                                'Everything in Funding Bundle',
                                '2x Investor Contacts',
                                'Priority Investor Matching',
                                'Dedicated Fundraising Coach',
                                'In-depth Pitch Deck Review',
                                'Guaranteed Investor Intros'
                            ] as $feature)
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span class="font-medium">{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        <button class="w-full mt-8 bg-gradient-to-r from-gray-900 to-black text-white py-3 rounded-xl font-bold hover:shadow-lg">
                            Upgrade to Pro
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Stories -->
        <div class="bg-gradient-to-r from-primary-500 to-secondary-600 rounded-3xl shadow-2xl p-8 md:p-12 text-white">
            <h2 class="text-4xl font-bold text-center mb-12">Join Over 1 Million Startups on our Platform</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Left column -->
                <div class="space-y-8">
                    <!-- Satisfaction rating -->
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8">
                        <div class="text-center mb-6">
                            <div class="text-6xl font-bold">96%</div>
                            <div class="text-xl font-bold mt-2">Founder Satisfaction Rating</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-6">
                            <div class="flex items-start mb-4">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold mr-4">
                                    JW
                                </div>
                                <div>
                                    <div class="font-bold">James Wilson</div>
                                    <div class="text-sm opacity-90">Co-Founder, ReUser</div>
                                </div>
                            </div>
                            <p class="italic opacity-90">"My Advisor listened to my problem, explored different solutions, and then provided different opportunities for further exploration. I would highly recommend this session."</p>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-4">
                        @foreach([
                            ['value' => '1,000,000', 'label' => 'Number of Emails (Users)'],
                            ['value' => '237,000', 'label' => 'Number of Launched Sites'],
                            ['value' => '17,000', 'label' => 'Number of Questions Answered'],
                            ['value' => '50,000+', 'label' => 'Active Community Members']
                        ] as $stat)
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold">{{ $stat['value'] }}</div>
                            <div class="text-sm opacity-90">{{ $stat['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Right column -->
                <div class="space-y-8">
                    <!-- Success stories -->
                    <div class="space-y-6">
                        @foreach([
                            ['company' => 'ThredUp', 'amount' => '$505,000,000', 'platform' => 'Launchrock'],
                            ['company' => 'Lower.com', 'amount' => '$100,000,000', 'platform' => 'Accelerator'],
                            ['company' => 'Branch Insurance', 'amount' => '$229,500,000', 'platform' => 'Accelerator'],
                            ['company' => 'Instacart', 'amount' => '$2,740,000,000', 'platform' => 'Launchrock'],
                            ['company' => 'UNYQ', 'amount' => '$23,000,000', 'platform' => 'Fundable']
                        ] as $company)
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6">
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="text-sm font-semibold">{{ $company['platform'] }}</div>
                                    <div class="text-lg font-bold">{{ $company['company'] }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold">{{ $company['amount'] }}</div>
                                    <div class="text-sm opacity-90">Total Raised</div>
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

<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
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
