@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Founder Directory</h1>
            <p class="text-gray-600">Browse and connect with startup founders worldwide</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <button class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium">
                        <i class="fas fa-filter mr-2"></i> Filters
                    </button>
                    <button class="text-gray-600 hover:text-gray-900">
                        • Reset
                    </button>
                </div>
                
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <input type="text" placeholder="Keyword" class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <select class="border border-gray-300 rounded-lg px-4 py-2">
                        <option>Company Stage: Any</option>
                        <option>Idea</option>
                        <option>Prelaunch</option>
                        <option>Launch</option>
                        <option>Growth</option>
                    </select>
                    
                    <select class="border border-gray-300 rounded-lg px-4 py-2">
                        <option>Industry: Any</option>
                        <option>Technology</option>
                        <option>Healthcare</option>
                        <option>Finance</option>
                        <option>Education</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4 text-sm text-gray-600">
                <span class="font-medium">Match All Filters</span>
            </div>
        </div>

        <!-- Directory Tabs -->
        <div class="mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8">
                    <button class="py-4 px-1 border-b-2 border-primary-600 text-primary-600 font-medium">
                        Members
                    </button>
                    <button class="py-4 px-1 text-gray-500 hover:text-gray-700 font-medium">
                        Founder Directory
                    </button>
                    <button class="py-4 px-1 text-gray-500 hover:text-gray-700 font-medium">
                        Experts
                    </button>
                </nav>
            </div>
        </div>

        <!-- Members Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach([
                ['name' => 'Justin McAfee', 'company' => 'HyperConnector', 'stage' => 'Launch', 'location' => 'Boston, MA'],
                ['name' => 'James Wilson', 'company' => 'reUser, LLC', 'industry' => 'Food', 'stage' => 'Launch', 'location' => 'Hickory Corners, MI'],
                ['name' => 'Derek Sawyer', 'company' => 'ALL22', 'industry' => 'Sports', 'stage' => 'Launch', 'location' => 'Jacksonville, FL'],
                ['name' => 'Doc Ertas', 'company' => 'Newbond Lab', 'industry' => 'Technology', 'stage' => 'Prelaunch', 'location' => 'Dublin, Ireland'],
                ['name' => 'Devansh Patel', 'company' => 'CryptoMe, Inc.', 'stage' => 'Prelaunch', 'location' => 'Jonesborough, Tennessee'],
                ['name' => 'Robert Berg', 'company' => 'Iridescent Data', 'industry' => 'Services', 'stage' => 'Launch', 'location' => 'New York, NY'],
                ['name' => 'Justin Kistner', 'company' => 'Upfocus', 'industry' => 'Technology', 'stage' => 'Launch', 'location' => 'Seattle, WA'],
                ['name' => 'Pedro Londono', 'company' => 'Fraktal Software', 'industry' => 'Services', 'stage' => 'Launch', 'location' => 'Medellin, Colombia'],
                ['name' => 'Geoff Evans', 'company' => 'Memoresse', 'industry' => 'Technology', 'stage' => 'Prelaunch', 'location' => 'St. Petersburg, FL'],
                ['name' => 'Jen Emerick', 'company' => 'A Mighty Good Time', 'industry' => 'Technology', 'stage' => 'Prelaunch', 'location' => 'Austin, TX'],
                ['name' => 'Istiaque Doza', 'company' => 'EcoBusiness', 'industry' => 'Services', 'stage' => 'Prelaunch', 'location' => 'Chittagong, Bangladesh'],
                ['name' => 'Sofia Solis', 'company' => 'Klaia', 'stage' => 'Prelaunch', 'location' => 'Boca Raton, Florida'],
                ['name' => 'Jason Frye', 'company' => 'Terrapin Strategy Inc.', 'industry' => 'Services', 'stage' => 'Discovery', 'location' => 'Stillwater, MN'],
                ['name' => 'Shadi Atassi', 'company' => 'Milonga Yerba Mate', 'industry' => 'Consumer Products', 'stage' => 'Growth', 'location' => 'Miami, FL'],
                ['name' => 'Dena Medford', 'company' => 'Hint Social, Inc.', 'industry' => 'Technology', 'stage' => 'Development', 'location' => 'Boston, MA'],
                ['name' => 'Kirsten Barrie', 'company' => 'Verte Consulting', 'industry' => 'Finance', 'stage' => 'Growth', 'location' => 'Vancouver, WA']
            ] as $member)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold mr-4">
                            {{ substr($member['name'], 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">{{ $member['name'] }}</h4>
                            <p class="text-sm text-gray-600">{{ $member['company'] }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        @if(isset($member['industry']))
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-industry mr-2"></i>
                            <span>{{ $member['industry'] }}</span>
                        </div>
                        @endif
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-rocket mr-2"></i>
                            <span>{{ $member['stage'] }}</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span>{{ $member['location'] }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-100 px-6 py-4">
                    <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                        View Profile →
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- CTA -->
        <div class="text-center mt-12 p-8 bg-gradient-to-r from-gray-900 to-black rounded-3xl text-white">
            <h3 class="text-2xl font-bold mb-4">Become a Community Member to view the full Founder Directory.</h3>
            <p class="text-gray-300 mb-6">Already a member? Login to access all profiles</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-white text-gray-900 px-8 py-3 rounded-xl font-bold hover:shadow-xl transition-all duration-300">
                    Join Community
                </a>
                <a href="{{ route('login') }}" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-xl font-bold hover:bg-white/10 transition-all duration-300">
                    Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
