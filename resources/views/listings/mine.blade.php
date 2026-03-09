@extends('layouts.app')
@section('title', 'My Listings | NepalGhar')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">My Listings</h1>
            <p class="text-gray-500 mt-1">Manage your property listings</p>
        </div>
        <a href="{{ route('listings.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
            <i class="fas fa-plus mr-2"></i>Post New Ad
        </a>
    </div>

    @if($listings->isEmpty())
    <div class="text-center py-16 bg-white rounded-xl shadow">
        <i class="fas fa-home text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-600">No listings yet</h3>
        <p class="text-gray-400 mt-2 mb-6">Start posting your property listings to reach buyers.</p>
        <a href="{{ route('listings.create') }}" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700">Post Your First Listing</a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($listings as $listing)
        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-6">
            <div class="w-32 h-24 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100">
                @if($listing->primaryImage)
                    <img src="{{ Storage::url($listing->primaryImage->image_path) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-home text-gray-400 text-2xl"></i></div>
                @endif
            </div>
            <div class="flex-1">
                <div class="flex items-start justify-between">
                    <div>
                        <a href="{{ route('listings.show', $listing->slug) }}" class="font-bold text-gray-800 hover:text-red-600 text-lg">{{ $listing->title }}</a>
                        <p class="text-sm text-gray-500"><i class="fas fa-map-marker-alt text-red-400 mr-1"></i>{{ $listing->location }}</p>
                        <p class="text-sm text-gray-500">{{ $listing->category->name }} &bull; Rs. {{ number_format($listing->price) }}</p>
                    </div>
                    <span class="px-3 py-1 text-sm rounded-full font-medium {{ $listing->status === 'approved' ? 'bg-green-100 text-green-700' : ($listing->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($listing->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')) }}">
                        {{ ucfirst($listing->status) }}
                    </span>
                </div>
                <div class="flex items-center gap-4 mt-3">
                    <a href="{{ route('listings.edit', $listing->id) }}" class="text-blue-600 hover:underline text-sm"><i class="fas fa-edit mr-1"></i>Edit</a>
                    @if($listing->bidding_enabled)
                    <a href="{{ route('bids.list', $listing->id) }}" class="text-orange-500 hover:underline text-sm"><i class="fas fa-gavel mr-1"></i>View Bids ({{ $listing->bids_count ?? $listing->bids()->count() }})</a>
                    @endif
                    <a href="{{ route('listings.show', $listing->slug) }}" class="text-gray-500 hover:underline text-sm"><i class="fas fa-eye mr-1"></i>{{ $listing->views_count }} Views</a>
                    <form action="{{ route('listings.destroy', $listing->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete this listing permanently?')" class="text-red-600 hover:underline text-sm"><i class="fas fa-trash mr-1"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $listings->links() }}</div>
    @endif
</div>
@endsection
