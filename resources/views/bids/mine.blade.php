@extends('layouts.app')
@section('title', 'My Bids | NepalGhar')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">My Bids</h1>

    @if($bids->isEmpty())
    <div class="text-center py-16 bg-white rounded-xl shadow">
        <i class="fas fa-gavel text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-600">No bids placed yet</h3>
        <p class="text-gray-400 mt-2">Browse listings with bidding enabled to place offers.</p>
        <a href="{{ route('listings.index') }}" class="mt-4 inline-block bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">Browse Listings</a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($bids as $bid)
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-start gap-6">
                <div class="w-24 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100">
                    @if($bid->listing->primaryImage)
                        <img src="{{ Storage::url($bid->listing->primaryImage->image_path) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center"><i class="fas fa-home text-gray-400"></i></div>
                    @endif
                </div>
                <div class="flex-1">
                    <a href="{{ route('listings.show', $bid->listing->slug) }}" class="font-bold text-gray-800 hover:text-red-600">
                        {{ $bid->listing->title }}
                    </a>
                    <p class="text-sm text-gray-500">Listed price: Rs. {{ number_format($bid->listing->price) }}</p>
                    <p class="text-sm text-gray-500 mt-1">Your bid: <strong class="text-green-600">Rs. {{ number_format($bid->amount) }}</strong></p>
                    @if($bid->message)<p class="text-sm text-gray-500">Note: {{ $bid->message }}</p>@endif
                    @if($bid->seller_note)<p class="text-sm text-blue-600 mt-1">Seller: {{ $bid->seller_note }}</p>@endif
                    @if($bid->counter_amount)<p class="text-sm text-orange-500">Counter offer: Rs. {{ number_format($bid->counter_amount) }}</p>@endif
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $bid->status === 'accepted' ? 'bg-green-100 text-green-700' : ($bid->status === 'rejected' ? 'bg-red-100 text-red-700' : ($bid->status === 'countered' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')) }}">
                        {{ ucfirst($bid->status) }}
                    </span>
                    <p class="text-xs text-gray-400 mt-2">{{ $bid->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $bids->links() }}</div>
    @endif
</div>
@endsection
