@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="md:grid md:grid-cols-3 md:gap-6">
            <!-- Left sidebar -->
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-medium text-gray-900">Profile Settings</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Update your account's profile information and email address.
                    </p>
                </div>
                
                <!-- Navigation -->
                <div class="mt-6 bg-white shadow rounded-lg overflow-hidden">
                    <nav class="space-y-1">
                        <a href="{{ route('profile.edit') }}" 
                           class="block px-4 py-3 text-sm font-medium text-primary-600 bg-primary-50 border-l-4 border-primary-500">
                            <i class="fas fa-user-circle mr-3"></i>
                            Profile Information
                        </a>
                        <a href="{{ route('dashboard') }}" 
                           class="block px-4 py-3 text-sm text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('bookmarks') }}" 
                           class="block px-4 py-3 text-sm text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                            <i class="fas fa-bookmark mr-3"></i>
                            Saved Articles
                        </a>
                        <a href="#" 
                           class="block px-4 py-3 text-sm text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                        </a>
                        <a href="#" 
                           class="block px-4 py-3 text-sm text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                            <i class="fas fa-lock mr-3"></i>
                            Security
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Right content -->
            <div class="mt-5 md:mt-0 md:col-span-2">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <!-- Profile header -->
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Profile Information</h3>
                                <p class="text-gray-600 mt-1">Update your account's profile information</p>
                            </div>
                            <div class="relative">
                                <div class="w-20 h-20 rounded-full bg-gradient-to-r from-primary-500 to-secondary-500 flex items-center justify-center text-white font-bold text-2xl">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <button class="absolute bottom-0 right-0 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100">
                                    <i class="fas fa-camera text-gray-600"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Success message -->
                        @if(session('status'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-800">{{ session('status') }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Form -->
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                    <input type="text" 
                                           name="name" 
                                           id="name" 
                                           value="{{ Auth::user()->name }}"
                                           class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                    <input type="email" 
                                           name="email" 
                                           id="email" 
                                           value="{{ Auth::user()->email }}"
                                           class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                </div>

                                <div>
                                    <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                                    <textarea id="bio" 
                                              name="bio" 
                                              rows="4" 
                                              class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                              placeholder="Tell us about yourself...">Startup founder passionate about building products that matter.</textarea>
                                </div>

                                <div>
                                    <label for="company" class="block text-sm font-medium text-gray-700">Company</label>
                                    <input type="text" 
                                           name="company" 
                                           id="company" 
                                           value="StartupHub"
                                           class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                </div>

                                <div>
                                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                                    <select id="role" 
                                            name="role" 
                                            class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                        <option>Founder</option>
                                        <option selected>CEO</option>
                                        <option>CTO</option>
                                        <option>Product Manager</option>
                                        <option>Marketing Director</option>
                                        <option>Investor</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-8 pt-8 border-t border-gray-200">
                                <div class="flex justify-between">
                                    <a href="{{ route('dashboard') }}" 
                                       class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                        <i class="fas fa-arrow-left mr-2"></i>
                                        Back to Dashboard
                                    </a>
                                    <button type="submit" 
                                            class="inline-flex items-center px-8 py-3 border border-transparent rounded-lg shadow-sm text-white bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                        <i class="fas fa-save mr-2"></i>
                                        Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Additional cards -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Account Stats -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Account Stats</h4>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Articles Read</span>
                                <span class="font-medium">42</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Courses Completed</span>
                                <span class="font-medium">8</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Member Since</span>
                                <span class="font-medium">{{ Auth::user()->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Subscription -->
                    <div class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white rounded-lg p-6">
                        <h4 class="text-lg font-medium mb-2">Premium Member</h4>
                        <p class="text-primary-100 mb-4">You have access to all premium content</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm">Renews: {{ now()->addMonth()->format('M d, Y') }}</span>
                            <a href="#" class="text-sm bg-white/20 hover:bg-white/30 px-3 py-1 rounded-lg transition-colors">
                                Manage
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
