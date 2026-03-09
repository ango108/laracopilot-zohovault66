@extends('layouts.app')
@section('title', 'Bids for ' . $listing->title)
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('listings.mine') }}" class="text-gray-500 hover:text-red-600 text-sm"><i class="fas fa-arrow-left mr-1"></i>Back to My Listings</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Bids for: {{ Str::limit($listing->title, 60) }}</h1>
        <p class="text-gray-500">{{ $listing->bids->count() }} total bids | Listed at Rs. {{ number_format($listing->price) }}</p>
    </div>

    @if($listing->bids->isEmpty())
    <div class="text-center py-12 bg-white rounded-xl shadow">
        <i class="fas fa-gavel text-5xl text-gray-300 mb-3"></i>
        <p class="text-gray-500">No bids received yet.</p>
    </div>
    @else
    <div class="space-y-4">
        @foreach($listing->bids as $bid)
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-700 font-bold">{{ strtoupper(substr($bid->buyer->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $bid->buyer->name }}</p>
                        <p class="text-xs text-gray-400">{{ $bid->created_at->format('d M Y, h:i A') }}</p>
                        <p class="text-2xl font-bold text-green-600 mt-2">Rs. {{ number_format($bid->amount) }}</p>
                        @if($bid->message)<p class="text-sm text-gray-600 mt-1">"{{ $bid->message }}"</p>@endif
                        @if($bid->seller_note)<p class="text-sm text-blue-600 mt-1"><strong>Your note:</strong> {{ $bid->seller_note }}</p>@endif
                        @if($bid->counter_amount)<p class="text-sm text-orange-500">Counter offered: Rs. {{ number_format($bid->counter_amount) }}</p>@endif
                    </div>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $bid->status === 'accepted' ? 'bg-green-100 text-green-700' : ($bid->status === 'rejected' ? 'bg-red-100 text-red-700' : ($bid->status === 'countered' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')) }}">
                        {{ ucfirst($bid->status) }}
                    </span>
                </div>
            </div>

            @if($bid->status === 'pending')
            <div class="mt-4 pt-4 border-t">
                <form action="{{ route('bids.respond', $bid->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <select name="status" class="px-3 py-2 border rounded-lg focus:outline-none text-sm" required>
                            <option value="">Choose Response</option>
                            <option value="accepted">✅ Accept Bid</option>
                            <option value="rejected">❌ Reject Bid</option>
                            <option value="countered">🔄 Counter Offer</option>
                        </select>
                        <input type="number" name="counter_amount" placeholder="Counter amount (Rs.)" class="px-3 py-2 border rounded-lg focus:outline-none text-sm">
                        <input type="text" name="seller_note" placeholder="Note to buyer..." class="px-3 py-2 border rounded-lg focus:outline-none text-sm">
                    </div>
                    <button type="submit" class="mt-3 bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-700 text-sm">Send Response</button>
                </form>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
