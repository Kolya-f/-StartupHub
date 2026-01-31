<h3 class="text-2xl font-bold text-gray-900 mb-6">Advanced Growth Marketing Strategies</h3>

<p class="text-gray-700 mb-6 leading-relaxed">
    Growth marketing is a data-driven approach to acquiring, activating, and retaining customers. 
    It combines creativity with analytics to find scalable ways to grow your startup.
</p>

<div class="mb-8">
    <h4 class="text-xl font-bold text-gray-900 mb-6">The Growth Funnel Framework</h4>
    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl p-6">
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
            @foreach([
                ['Awareness', 'Get noticed by potential customers', 'indigo'],
                ['Acquisition', 'Turn awareness into signups/users', 'blue'],
                ['Activation', 'Get users to experience core value', 'green'],
                ['Retention', 'Keep users coming back', 'yellow'],
                ['Revenue', 'Convert users to paying customers', 'orange'],
                ['Referral', 'Turn users into advocates', 'red']
            ] as $stage)
            <div class="text-center">
                <div class="w-12 h-12 bg-{{ $stage[2] }}-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-arrow-down text-{{ $stage[2] }}-600"></i>
                </div>
                <h5 class="font-bold text-gray-900 text-sm mb-1">{{ $stage[0] }}</h5>
                <p class="text-gray-700 text-xs">{{ $stage[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-8 mb-8">
    <div class="bg-gradient-to-b from-blue-50 to-cyan-50 rounded-2xl p-6">
        <h4 class="font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-ad text-blue-600 mr-3"></i>
            Paid Acquisition Channels
        </h4>
        <div class="space-y-4">
            @foreach([
                ['Facebook/Instagram Ads', 'Great for B2C, visual products, demographic targeting'],
                ['Google Search Ads', 'Perfect for intent-based searches, B2B, local businesses'],
                ['LinkedIn Ads', 'Ideal for B2B, professional services, recruitment'],
                ['Twitter Ads', 'Good for news, tech, real-time content, influencer marketing']
            ] as $channel)
            <div class="flex items-start">
                <i class="fas fa-check-circle text-blue-500 mt-1 mr-3"></i>
                <div>
                    <h5 class="font-semibold text-gray-900 text-sm">{{ $channel[0] }}</h5>
                    <p class="text-gray-700 text-xs">{{ $channel[1] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="bg-gradient-to-b from-green-50 to-emerald-50 rounded-2xl p-6">
        <h4 class="font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-virus text-green-600 mr-3"></i>
            Viral Growth Tactics
        </h4>
        <div class="space-y-4">
            @foreach([
                ['Referral Programs', 'Dropbox style: give storage for referrals'],
                ['Social Sharing', 'Make sharing content/value natural'],
                ['Network Effects', 'Product becomes more valuable with more users'],
                ['Content Virality', 'Create share-worthy content/memes']
            ] as $tactic)
            <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                    <h5 class="font-semibold text-gray-900 text-sm">{{ $tactic[0] }}</h5>
                    <p class="text-gray-700 text-xs">{{ $tactic[1] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<h4 class="text-xl font-bold text-gray-900 mt-10 mb-4">Growth Metrics Dashboard</h4>
<div class="bg-white border border-gray-200 rounded-2xl p-6 mb-8">
    <div class="grid md:grid-cols-4 gap-6">
        <div class="text-center">
            <div class="text-3xl font-bold text-primary-600 mb-2">CAC</div>
            <div class="text-sm text-gray-600">Customer Acquisition Cost</div>
            <div class="text-xs text-gray-500 mt-1">How much to acquire a customer</div>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-green-600 mb-2">LTV</div>
            <div class="text-sm text-gray-600">Customer Lifetime Value</div>
            <div class="text-xs text-gray-500 mt-1">Total revenue from a customer</div>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-blue-600 mb-2">3:1</div>
            <div class="text-sm text-gray-600">LTV:CAC Ratio</div>
            <div class="text-xs text-gray-500 mt-1">Healthy ratio for SaaS businesses</div>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-purple-600 mb-2">k</div>
            <div class="text-sm text-gray-600">Viral Coefficient</div>
            <div class="text-xs text-gray-500 mt-1">How many new users each user brings</div>
        </div>
    </div>
</div>

<div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-2xl p-6">
    <h4 class="font-bold text-yellow-900 mb-4 flex items-center">
        <i class="fas fa-flask text-yellow-600 mr-3"></i>
        Growth Experiment Framework
    </h4>
    <div class="space-y-4">
        <div class="flex items-start">
            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                <span class="text-yellow-700 font-bold">1</span>
            </div>
            <div>
                <h5 class="font-semibold text-gray-900">Form Hypothesis</h5>
                <p class="text-gray-700 text-sm">"Changing the signup button from blue to green will increase conversions by 10%"</p>
            </div>
        </div>
        <div class="flex items-start">
            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                <span class="text-yellow-700 font-bold">2</span>
            </div>
            <div>
                <h5 class="font-semibold text-gray-900">Design Experiment</h5>
                <p class="text-gray-700 text-sm">Create A/B test with 50% of traffic seeing each variation</p>
            </div>
        </div>
        <div class="flex items-start">
            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                <span class="text-yellow-700 font-bold">3</span>
            </div>
            <div>
                <h5 class="font-semibold text-gray-900">Measure Results</h5>
                <p class="text-gray-700 text-sm">Track conversion rates, statistical significance, and secondary metrics</p>
            </div>
        </div>
        <div class="flex items-start">
            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                <span class="text-yellow-700 font-bold">4</span>
            </div>
            <div>
                <h5 class="font-semibold text-gray-900">Learn & Iterate</h5>
                <p class="text-gray-700 text-sm">Implement winning variation, document learnings, design next experiment</p>
            </div>
        </div>
    </div>
</div>
