@extends('layouts.app')
@section('title', 'My Profile | NepalGhar')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="h-32" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);"></div>
        <div class="px-8 pb-8">
            <div class="flex items-end justify-between -mt-12 mb-6">
                <div class="w-24 h-24 rounded-full bg-white border-4 border-white shadow-lg flex items-center justify-center overflow-hidden">
                    @if($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-4xl font-bold text-red-700">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>
                <a href="{{ route('profile.edit') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">
                    <i class="fas fa-edit mr-1"></i>Edit Profile
                </a>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
            <p class="text-gray-500">{{ $user->email }}</p>
            @if($user->phone)<p class="text-gray-500"><i class="fas fa-phone mr-1"></i>{{ $user->phone }}</p>@endif
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-medium {{ $user->role === 'seller' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                {{ ucfirst($user->role) }}
            </span>
            @if($user->bio)<p class="text-gray-600 mt-4">{{ $user->bio }}</p>@endif
        </div>
    </div>

    @if($user->isSeller() && $user->listings->count())
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Active Listings ({{ $user->listings->where('status', 'approved')->count() }})</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($user->listings->where('status', 'approved')->take(6) as $listing)
                @include('partials.listing-card', ['listing' => $listing->load(['category', 'primaryImage'])])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
