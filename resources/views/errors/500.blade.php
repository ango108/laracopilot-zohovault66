@extends('layouts.app')
@section('title', '500 - Server Error')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="text-center">
        <div class="text-9xl font-extrabold text-gray-200">500</div>
        <h1 class="text-3xl font-bold text-gray-800 mt-4">Something Went Wrong</h1>
        <p class="text-gray-500 mt-2 mb-8">We're experiencing a technical issue. Please try again later.</p>
        <a href="{{ route('home') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-lg">
            <i class="fas fa-home mr-2"></i>Back to Home
        </a>
    </div>
</div>
@endsection
