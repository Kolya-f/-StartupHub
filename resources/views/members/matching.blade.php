@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Member Matching</h1>
            <p class="text-gray-600">Find the perfect team members for your startup</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Sidebar - Filters -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">I am looking for:</h3>
                    
                    <div class="space-y-6">
                        <div>
                            <h4 class="font-medium text-gray-700 mb-3">Experience & Skills:</h4>
                            <div class="space-y-2">
                                @foreach(['Product Management', 'Software Development', 'Marketing', 'Sales', 'Design', 'Finance', 'Operations', 'Fundraising'] as $skill)
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-gray-700">{{ $skill }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-medium text-gray-700 mb-3">Startup Stage:</h4>
                            <div class="space-y-2">
                                @foreach(['Idea', 'Prelaunch', 'Launch', 'Growth', 'Scale'] as $stage)
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                    <span class="ml-2 text-gray-700">{{ $stage }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-medium text-gray-700 mb-3">Location:</h4>
                            <select class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option>Anywhere</option>
                                <option>North America</option>
                                <option>Europe</option>
                                <option>Asia</option>
                                <option>Remote Only</option>
                            </select>
                        </div>
                        
                        <button class="w-full bg-gradient-to-r from-primary-600 to-secondary-600 text-white py-3 rounded-xl font-bold hover:shadow-lg transition-all duration-300">
                            Find Matches
                        </button>
                    </div>
                </div>
                
                <!-- Your Searches -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Your Searches</h3>
                    <div class="text-center py-8">
                        <i class="fas fa-search text-gray-400 text-4xl mb-4"></i>
                        <p class="text-gray-600">No searches yet.</p>
                    </div>
                </div>
            </div>

            <!-- Main Content - Results -->
            <div class="lg:col-span-2">
                <!-- Results Header -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Good news! You have 5,643 potential matches.</h3>
                            <p class="text-gray-600">Start by selecting filters to narrow down results</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button class="text-gray-600 hover:text-gray-900">
                                <i class="fas fa-sliders-h"></i>
                            </button>
                            <select class="border border-gray-300 rounded-lg px-4 py-2">
                                <option>Sort by: Best Match</option>
                                <option>Sort by: Most Recent</option>
                                <option>Sort by: Location</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Member Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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
                        ['name' => 'Sofia Solis', 'company' => 'Klaia', 'stage' => 'Prelaunch', 'location' => 'Boca Raton, Florida']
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

                <!-- Load More -->
                <div class="text-center mt-8">
                    <button class="bg-white border-2 border-primary-600 text-primary-600 px-8 py-3 rounded-xl font-bold hover:bg-primary-50 transition-all duration-300">
                        Load More Members
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
