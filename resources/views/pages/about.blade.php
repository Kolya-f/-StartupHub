@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">About Startups Platform</h1>
            <p class="text-lg text-gray-600 mb-8">Empowering entrepreneurs to build successful startups</p>
        </div>

        <div class="prose prose-lg max-w-none mb-12">
            <p class="text-gray-700 mb-6">
                Startups Platform is a comprehensive ecosystem designed to help entrepreneurs at every stage of their journey. 
                From idea validation to funding and scaling, we provide the tools, resources, and community support needed 
                to build successful companies.
            </p>
            
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h2>
            <p class="text-gray-700 mb-6">
                To democratize entrepreneurship by making startup education, resources, and networking accessible to everyone, 
                regardless of location or background.
            </p>
            
            <h2 class="text-2xl font-bold text-gray-900 mb-4">What We Offer</h2>
            <div class="grid md:grid-cols-3 gap-6 mb-12">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-3">Education</h3>
                    <p>Comprehensive courses, articles, and guides on all aspects of startup building.</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-3">Community</h3>
                    <p>Connect with fellow founders, investors, and mentors through forums and chat.</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-3">Resources</h3>
                    <p>Templates, tools, and playbooks to streamline your startup journey.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
