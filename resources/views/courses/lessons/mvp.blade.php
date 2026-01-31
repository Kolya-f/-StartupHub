<h3 class="text-2xl font-bold text-gray-900 mb-6">Building Your Minimum Viable Product</h3>

<p class="text-gray-700 mb-6 leading-relaxed">
    An MVP is the simplest version of your product that allows you to collect validated learning about customers with the least effort. 
    It's not about building a perfect product—it's about learning what your customers truly need.
</p>

<div class="grid md:grid-cols-2 gap-8 mb-8">
    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6">
        <h4 class="font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-check-circle text-green-600 mr-3"></i>
            What an MVP IS
        </h4>
        <ul class="space-y-3">
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-3"></i>
                <span>The simplest test of your core hypothesis</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-3"></i>
                <span>A learning tool, not a final product</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-3"></i>
                <span>Built with speed and agility</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-3"></i>
                <span>Designed for quick iteration</span>
            </li>
        </ul>
    </div>
    
    <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-2xl p-6">
        <h4 class="font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-times-circle text-red-600 mr-3"></i>
            What an MVP ISN'T
        </h4>
        <ul class="space-y-3">
            <li class="flex items-start">
                <i class="fas fa-times text-red-500 mt-1 mr-3"></i>
                <span>A buggy or low-quality product</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-times text-red-500 mt-1 mr-3"></i>
                <span>A product with all features planned</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-times text-red-500 mt-1 mr-3"></i>
                <span>Built without user feedback</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-times text-red-500 mt-1 mr-3"></i>
                <span>A one-time release</span>
            </li>
        </ul>
    </div>
</div>

<h4 class="text-xl font-bold text-gray-900 mt-10 mb-4">MVP Development Process</h4>
<div class="mb-8">
    <div class="relative">
        <div class="hidden md:block absolute left-0 right-0 top-1/2 h-0.5 bg-gradient-to-r from-primary-400 to-secondary-500 -translate-y-1/2"></div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
            @foreach([
                ['Define Core Hypothesis', 'Identify the single most important assumption to test', '1', 'primary'],
                ['Build Minimum Features', 'Develop only what\'s needed to test the hypothesis', '2', 'blue'],
                ['Test with Real Users', 'Get the MVP in front of target customers quickly', '3', 'green'],
                ['Measure & Iterate', 'Analyze feedback and decide: pivot, persevere, or kill', '4', 'purple']
            ] as $step)
            <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center relative">
                <div class="w-12 h-12 bg-{{ $step[3] }}-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-{{ $step[3] }}-700 font-bold">{{ $step[2] }}</span>
                </div>
                <h5 class="font-bold text-gray-900 mb-2">{{ $step[0] }}</h5>
                <p class="text-gray-700 text-sm">{{ $step[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl p-6 mb-8">
    <h4 class="font-bold text-blue-900 mb-4 flex items-center">
        <i class="fas fa-chart-line text-blue-600 mr-3"></i>
        MVP Success Metrics
    </h4>
    <div class="grid md:grid-cols-2 gap-6">
        <div>
            <h5 class="font-semibold text-gray-900 mb-2">Engagement Metrics</h5>
            <ul class="space-y-2">
                <li class="flex items-center text-sm">
                    <i class="fas fa-user-check text-green-500 mr-2"></i>
                    <span>Activation rate (users who reach "aha" moment)</span>
                </li>
                <li class="flex items-center text-sm">
                    <i class="fas fa-clock text-blue-500 mr-2"></i>
                    <span>Time spent using core features</span>
                </li>
                <li class="flex items-center text-sm">
                    <i class="fas fa-redo text-purple-500 mr-2"></i>
                    <span>Retention and repeat usage</span>
                </li>
            </ul>
        </div>
        <div>
            <h5 class="font-semibold text-gray-900 mb-2">Business Metrics</h5>
            <ul class="space-y-2">
                <li class="flex items-center text-sm">
                    <i class="fas fa-heart text-red-500 mr-2"></i>
                    <span>Net Promoter Score (NPS)</span>
                </li>
                <li class="flex items-center text-sm">
                    <i class="fas fa-dollar-sign text-yellow-500 mr-2"></i>
                    <span>Willingness to pay/conversion rate</span>
                </li>
                <li class="flex items-center text-sm">
                    <i class="fas fa-share-alt text-green-500 mr-2"></i>
                    <span>Referral/viral coefficient</span>
                </li>
            </ul>
        </div>
    </div>
</div>
