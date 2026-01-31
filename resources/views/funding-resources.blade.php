@extends('layouts.app')

@section('content')
<div class="animate-slide-up">
    <!-- Hero Section -->
    <div class="relative overflow-hidden rounded-2xl mb-8 bg-gradient-to-r from-emerald-600 to-green-600">
        <div class="px-8 py-12">
            <div class="max-w-4xl mx-auto text-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-4 capitalize">funding resources</h1>
                <p class="text-xl opacity-90">This page is coming soon. Our team is working hard to bring you amazing content!</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <div class="card p-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-r from-emerald-100 to-green-100 flex items-center justify-center">
                <i class="fas fa-clock text-3xl text-emerald-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-4">Page Under Construction</h2>
            <p class="text-slate-600 mb-6">We're building something amazing for you. Check back soon!</p>
            <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 btn-gradient text-white rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                <i class="fas fa-home mr-2"></i> Back to Home
            </a>
        </div>
    </div>
</div>
@endsection
