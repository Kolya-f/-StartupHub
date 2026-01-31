<h3 class="text-2xl font-bold text-gray-900 mb-6">Crafting the Perfect Pitch Deck</h3>

<p class="text-gray-700 mb-6 leading-relaxed">
    A pitch deck is more than just slides—it's a storytelling device that convinces investors your startup is worth their time and money. 
    The best pitch decks follow a clear narrative arc and focus on what matters most to investors.
</p>

<div class="mb-8">
    <h4 class="text-xl font-bold text-gray-900 mb-6">The 10 Essential Slides</h4>
    <div class="grid md:grid-cols-2 gap-4">
        @foreach([
            ['Problem', 'Clearly define the pain point you\'re solving', 'red'],
            ['Solution', 'Show how your product solves this problem', 'green'],
            ['Market Size', 'Demonstrate the opportunity (TAM, SAM, SOM)', 'blue'],
            ['Product', 'Showcase your product with visuals/demos', 'purple'],
            ['Business Model', 'Explain how you make money', 'yellow'],
            ['Traction', 'Show progress with metrics and growth', 'indigo'],
            ['Competition', 'Position your unique advantages', 'pink'],
            ['Team', 'Highlight founder expertise and experience', 'teal'],
            ['Financials', 'Project revenue, margins, and key metrics', 'orange'],
            ['Ask', 'State what you\'re raising and what it\'s for', 'primary']
        ] as $slide)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 bg-{{ $slide[2] }}-100 rounded-lg flex items-center justify-center mr-3">
                    <span class="text-{{ $slide[2] }}-700 font-bold">{{ $loop->iteration }}</span>
                </div>
                <h5 class="font-bold text-gray-900">{{ $slide[0] }}</h5>
            </div>
            <p class="text-gray-700 text-sm">{{ $slide[1] }}</p>
        </div>
        @endforeach
    </div>
</div>

<div class="bg-gradient-to-r from-purple-50 to-pink-50 border border-purple-200 rounded-2xl p-6 mb-8">
    <h4 class="font-bold text-purple-900 mb-4 flex items-center">
        <i class="fas fa-lightbulb text-purple-600 mr-3"></i>
        Pro Tips for Pitch Success
    </h4>
    <div class="space-y-4">
        <div class="flex items-start">
            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
            <div>
                <h5 class="font-semibold text-gray-900 mb-1">Show, Don't Tell</h5>
                <p class="text-gray-700 text-sm">Use screenshots, demos, or customer testimonials instead of just describing your product.</p>
            </div>
        </div>
        <div class="flex items-start">
            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
            <div>
                <h5 class="font-semibold text-gray-900 mb-1">Focus on Traction</h5>
                <p class="text-gray-700 text-sm">Investors care about what you've done, not just what you plan to do. Show metrics, growth, and validation.</p>
            </div>
        </div>
        <div class="flex items-start">
            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
            <div>
                <h5 class="font-semibold text-gray-900 mb-1">Practice Extensively</h5>
                <p class="text-gray-700 text-sm">Practice your pitch until it feels natural. Be prepared for any question an investor might ask.</p>
            </div>
        </div>
    </div>
</div>

<h4 class="text-xl font-bold text-gray-900 mt-10 mb-4">Real Pitch Deck Examples</h4>
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-4">
            <i class="fab fa-airbnb text-red-600"></i>
        </div>
        <h5 class="font-bold text-gray-900 mb-2">Airbnb's Original Deck</h5>
        <p class="text-gray-700 text-sm mb-3">Focused on market opportunity, traction growth, and the sharing economy trend.</p>
        <a href="#" class="text-primary-600 hover:text-primary-700 font-medium text-sm">View Example →</a>
    </div>
    
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
            <i class="fab fa-uber text-blue-600"></i>
        </div>
        <h5 class="font-bold text-gray-900 mb-2">Uber's Seed Deck</h5>
        <p class="text-gray-700 text-sm mb-3">Emphasized solving transportation pain points and scalability of the platform model.</p>
        <a href="#" class="text-primary-600 hover:text-primary-700 font-medium text-sm">View Example →</a>
    </div>
</div>
