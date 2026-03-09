@extends('layouts.app')
@section('title', $category->name . ' | NepalGhar')
@section('meta_description', $category->description)
@section('content')
<div class="bg-gray-900 text-white py-12 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="text-6xl mb-4">{{ $category->icon ?? '🏠' }}</div>
        <h1 class="text-4xl font-extrabold mb-2">{{ $category->name }}</h1>
        @if($category->description)<p class="text-gray-300 text-lg">{{ $category->description }}</p>@endif
        <p class="text-gray-400 mt-2">{{ $listings->total() }} properties available</p>
    </div>
</div>
<div class="max-w-7xl mx-auto px-4 py-10">
    @if($listings->isEmpty())
    <div class="text-center py-16">
        <p class="text-gray-400 text-xl">No properties in this category yet.</p>
        <a href="{{ route('listings.index') }}" class="mt-4 inline-block text-red-600 hover:underline">Browse all listings</a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($listings as $listing)
            @include('partials.listing-card', ['listing' => $listing])
        @endforeach
    </div>
    <div class="mt-8">{{ $listings->links() }}</div>
    @endif
</div>
@endsection
