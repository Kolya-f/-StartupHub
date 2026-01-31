@if($lesson['id'] == 1)
<!-- Lesson 1: Startup Funding Landscape -->
<p class="text-gray-700 mb-4">
    Understanding the startup funding landscape is crucial for any entrepreneur. This lesson provides an overview of the different funding options available at various stages of your startup journey.
</p>
<p class="text-gray-700 mb-4">
    From bootstrapping with personal savings to raising venture capital, each funding path has its advantages and trade-offs. The key is to choose the right funding strategy that aligns with your business model, growth plans, and personal goals.
</p>
<p class="text-gray-700 mb-4">
    The funding landscape has evolved significantly in recent years, with more options than ever before. Understanding these options will help you make informed decisions about how to finance your startup's growth.
</p>

<div class="bg-blue-50 border border-blue-200 rounded-lg p-4 my-6">
    <h4 class="font-bold text-blue-900 mb-2">Key Funding Stages</h4>
    <ul class="list-disc pl-5 text-blue-800 space-y-1">
        <li><strong>Pre-seed:</strong> $50K - $250K for idea validation and MVP</li>
        <li><strong>Seed:</strong> $500K - $2M for product-market fit and early growth</li>
        <li><strong>Series A:</strong> $2M - $15M for scaling the business</li>
        <li><strong>Series B+:</strong> $15M+ for market expansion and dominance</li>
    </ul>
</div>

@elseif($lesson['id'] == 2)
<!-- Lesson 2: Seed vs Series A -->
<p class="text-gray-700 mb-4">
    Seed rounds and Series A rounds serve different purposes and come with different investor expectations. Understanding these differences is crucial for timing your fundraising efforts correctly.
</p>
<p class="text-gray-700 mb-4">
    <strong>Seed Funding</strong> is typically used to prove your business model, achieve product-market fit, and show initial traction. Investors at this stage are betting on the team and the idea.
</p>
<p class="text-gray-700 mb-4">
    <strong>Series A Funding</strong> is about scaling a proven business model. By this stage, you should have clear metrics showing growth, a repeatable sales process, and a path to profitability.
</p>

<div class="bg-green-50 border border-green-200 rounded-lg p-4 my-6">
    <h4 class="font-bold text-green-900 mb-2">Key Differences</h4>
    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <h5 class="font-semibold text-gray-900 mb-1">Seed Round</h5>
            <ul class="list-disc pl-5 text-green-800 text-sm space-y-1">
                <li>Focus on team and idea</li>
                <li>Smaller check sizes</li>
                <li>Less formal due diligence</li>
                <li>Higher risk for investors</li>
            </ul>
        </div>
        <div>
            <h5 class="font-semibold text-gray-900 mb-1">Series A</h5>
            <ul class="list-disc pl-5 text-green-800 text-sm space-y-1">
                <li>Focus on metrics and traction</li>
                <li>Larger investments</li>
                <li>Formal due diligence process</li>
                <li>Board seats and governance</li>
            </ul>
        </div>
    </div>
</div>

@elseif($lesson['id'] == 3)
<!-- Lesson 3: Understanding Term Sheets -->
<p class="text-gray-700 mb-4">
    A term sheet is a non-binding agreement that outlines the key terms and conditions of an investment. It serves as the foundation for the legal documents that will follow.
</p>
<p class="text-gray-700 mb-4">
    While term sheets are typically 5-10 pages, they contain critical terms that will govern your relationship with investors for years to come. Understanding each component is essential for negotiating favorable terms.
</p>
<p class="text-gray-700 mb-4">
    The most important terms to understand include valuation, liquidation preferences, board composition, and protective provisions. Each of these can significantly impact your control and financial outcome.
</p>

<div class="bg-purple-50 border border-purple-200 rounded-lg p-4 my-6">
    <h4 class="font-bold text-purple-900 mb-2">Key Term Sheet Components</h4>
    <div class="grid md:grid-cols-2 gap-3">
        <div class="flex items-start">
            <i class="fas fa-dollar-sign text-purple-600 mt-1 mr-2"></i>
            <div>
                <h5 class="font-semibold text-gray-900">Valuation</h5>
                <p class="text-purple-800 text-sm">Pre-money vs post-money valuation determines ownership percentage</p>
            </div>
        </div>
        <div class="flex items-start">
            <i class="fas fa-sort-amount-up text-purple-600 mt-1 mr-2"></i>
            <div>
                <h5 class="font-semibold text-gray-900">Liquidation Preference</h5>
                <p class="text-purple-800 text-sm">Order of payout in an exit scenario (typically 1x)</p>
            </div>
        </div>
        <div class="flex items-start">
            <i class="fas fa-users text-purple-600 mt-1 mr-2"></i>
            <div>
                <h5 class="font-semibold text-gray-900">Board Composition</h5>
                <p class="text-purple-800 text-sm">Who gets board seats and voting rights</p>
            </div>
        </div>
        <div class="flex items-start">
            <i class="fas fa-shield-alt text-purple-600 mt-1 mr-2"></i>
            <div>
                <h5 class="font-semibold text-gray-900">Protective Provisions</h5>
                <p class="text-purple-800 text-sm">Actions requiring investor approval</p>
            </div>
        </div>
    </div>
</div>

@elseif($lesson['id'] == 4)
<!-- Lesson 4: Valuation Methods -->
<p class="text-gray-700 mb-4">
    Valuation is one of the most critical and often misunderstood aspects of fundraising. This lesson covers the various methods investors use to value startups and how you can justify your valuation ask.
</p>
<p class="text-gray-700 mb-4">
    Unlike public companies with established trading prices, startup valuation is more art than science. It's influenced by market conditions, competitive landscape, team quality, traction, and growth potential.
</p>
<p class="text-gray-700 mb-4">
    The most common valuation methods for early-stage startups include comparable company analysis, discounted cash flow (for later stages), and the venture capital method. Each has its strengths and limitations.
</p>

<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 my-6">
    <h4 class="font-bold text-yellow-900 mb-2">Common Valuation Methods</h4>
    <div class="space-y-4">
        <div>
            <h5 class="font-semibold text-gray-900 mb-1">Comparable Company Analysis</h5>
            <p class="text-yellow-800 text-sm">Comparing your startup to similar companies that have recently raised funding. Look at revenue multiples, user growth, and other metrics.</p>
        </div>
        <div>
            <h5 class="font-semibold text-gray-900 mb-1">Discounted Cash Flow (DCF)</h5>
            <p class="text-yellow-800 text-sm">Estimating future cash flows and discounting them to present value. More common for later-stage companies with predictable revenue.</p>
        </div>
        <div>
            <h5 class="font-semibold text-gray-900 mb-1">Venture Capital Method</h5>
            <p class="text-yellow-800 text-sm">Working backward from a target exit valuation to determine current valuation based on expected return on investment.</p>
        </div>
        <div>
            <h5 class="font-semibold text-gray-900 mb-1">Berkus Method</h5>
            <p class="text-yellow-800 text-sm">Assigning value to key risk factors: idea, prototype, team, strategic relationships, and sales.</p>
        </div>
    </div>
</div>

<div class="bg-gray-50 rounded-lg p-4 mt-6">
    <h5 class="font-bold text-gray-900 mb-2">Factors That Influence Valuation</h5>
    <ul class="list-disc pl-5 text-gray-700 space-y-1">
        <li><strong>Traction:</strong> Revenue growth, user growth, engagement metrics</li>
        <li><strong>Market Size:</strong> Total addressable market (TAM) and growth rate</li>
        <li><strong>Team:</strong> Founder experience and track record</li>
        <li><strong>Competitive Advantage:</strong> IP, network effects, barriers to entry</li>
        <li><strong>Market Conditions:</strong> Investor sentiment, economic climate</li>
        <li><strong>Terms:</strong> Liquidation preferences, voting rights, other terms</li>
    </ul>
</div>

@endif
