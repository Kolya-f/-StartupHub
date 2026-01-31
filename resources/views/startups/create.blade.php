@extends('layouts.auth')

@section('title', 'Add New Startup')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">Add New Startup</h1>
                    <p class="mt-2 text-gray-600">Share your startup with our community of entrepreneurs and investors.</p>
                </div>

                <form method="POST" action="{{ route('startups.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
                            
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Startup Name *</label>
                                <input type="text" name="name" id="name" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tagline" class="block text-sm font-medium text-gray-700">Tagline</label>
                                <input type="text" name="tagline" id="tagline"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       value="{{ old('tagline') }}"
                                       placeholder="Brief description of your startup">
                                @error('tagline')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="stage" class="block text-sm font-medium text-gray-700">Stage *</label>
                                <select name="stage" id="stage" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Select stage</option>
                                    <option value="idea" {{ old('stage') == 'idea' ? 'selected' : '' }}>Idea Stage</option>
                                    <option value="mvp" {{ old('stage') == 'mvp' ? 'selected' : '' }}>MVP / Prototype</option>
                                    <option value="growth" {{ old('stage') == 'growth' ? 'selected' : '' }}>Growth Stage</option>
                                    <option value="scaling" {{ old('stage') == 'scaling' ? 'selected' : '' }}>Scaling</option>
                                </select>
                                @error('stage')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Company Details -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Company Details</h3>
                            
                            <div>
                                <label for="industry" class="block text-sm font-medium text-gray-700">Industry</label>
                                <input type="text" name="industry" id="industry"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       value="{{ old('industry') }}"
                                       placeholder="e.g., Technology, Healthcare, Education">
                                @error('industry')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
                                <input type="text" name="location" id="location"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       value="{{ old('location') }}"
                                       placeholder="City, Country">
                                @error('location')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="team_size" class="block text-sm font-medium text-gray-700">Team Size</label>
                                <input type="number" name="team_size" id="team_size" min="1"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       value="{{ old('team_size') }}">
                                @error('team_size')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="website" class="block text-sm font-medium text-gray-700">Website</label>
                                <input type="url" name="website" id="website"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       value="{{ old('website') }}"
                                       placeholder="https://example.com">
                                @error('website')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mt-6">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                        <textarea name="description" id="description" rows="6" required
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                  placeholder="Tell us about your startup, what problem it solves, and your vision.">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Additional Information (optional) -->
                    <div class="mt-6 border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Additional Information (Optional)</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="funding_amount" class="block text-sm font-medium text-gray-700">Funding Amount ($)</label>
                                <input type="number" name="funding_amount" id="funding_amount" min="0" step="0.01"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       value="{{ old('funding_amount') }}">
                            </div>

                            <div>
                                <label for="funding_round" class="block text-sm font-medium text-gray-700">Funding Round</label>
                                <select name="funding_round" id="funding_round"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Select funding round</option>
                                    <option value="pre-seed" {{ old('funding_round') == 'pre-seed' ? 'selected' : '' }}>Pre-seed</option>
                                    <option value="seed" {{ old('funding_round') == 'seed' ? 'selected' : '' }}>Seed</option>
                                    <option value="series-a" {{ old('funding_round') == 'series-a' ? 'selected' : '' }}>Series A</option>
                                    <option value="series-b" {{ old('funding_round') == 'series-b' ? 'selected' : '' }}>Series B</option>
                                    <option value="series-c" {{ old('funding_round') == 'series-c' ? 'selected' : '' }}>Series C+</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-3">
                        <a href="{{ route('startups.public.index') }}" 
                           class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Create Startup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const slugPreview = document.getElementById('slug-preview');
    
    if (nameInput && slugPreview) {
        nameInput.addEventListener('input', function() {
            const slug = this.value
                .toLowerCase()
                .replace(/[^\w\s]/gi, '')
                .replace(/\s+/g, '-');
            slugPreview.textContent = 'https://yourdomain.com/startups/' + slug;
        });
    }
});
</script>
