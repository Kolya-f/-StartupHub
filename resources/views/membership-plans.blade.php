@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Membership Plans</h1>
            <p class="text-xl text-gray-600">Choose the perfect plan for your startup journey</p>
        </div>

        <!-- Здесь можно добавить таблицу сравнения планов как на Get Started page -->
        @include('partials.pricing-table')
    </div>
</div>
@endsection
