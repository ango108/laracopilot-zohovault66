@extends('layouts.app')
@section('title', '404 - Page Not Found')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-16">
    <div class="text-center">
        <div class="text-9xl font-extrabold text-gray-200">404</div>
        <h1 class="text-3xl font-bold text-gray-800 mt-4">Property Not Found</h1>
        <p class="text-gray-500 mt-2 mb-8">The page or property you're looking for doesn't exist or has been removed.</p>
        <a href="{{ route('home') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-lg transition-colors">
            <i class="fas fa-home mr-2"></i>Back to Home
        </a>
        <a href="{{ route('listings.index') }}" class="ml-4 bg-gray-200 text-gray-700 font-bold px-8 py-3 rounded-lg hover:bg-gray-300 transition-colors">
            Browse Listings
        </a>
    </div>
</div>
@endsection
