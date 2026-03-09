@extends('layouts.app')
@section('title', $listing->title . ' | NepalGhar')
@section('meta_description', Str::limit(strip_tags($listing->description), 155))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-6 flex items-center space-x-1">
        <a href="{{ route('home') }}" class="hover:text-red-600">Home</a>
        <span>/</span>
        <a href="{{ route('listings.category', $listing->category->slug) }}" class="hover:text-red-600">{{ $listing->category->name }}</a>
        <span>/</span>
        <span class="text-gray-800">{{ Str::limit($listing->title, 50) }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">

            <!-- Image Gallery -->
            <div class="bg-white rounded-xl shadow overflow-hidden mb-6">
                @if($listing->images->count() > 0)
                    @php
                        $firstImg = $listing->images->first();
                        $firstUrl = str_starts_with($firstImg->image_path, 'http')
                            ? $firstImg->image_path
                            : asset('storage/' . ltrim($firstImg->image_path, '/'));
                    @endphp
                    <div class="relative">
                        <img
                            id="mainImage"
                            src="{{ $firstUrl }}"
                            alt="{{ $listing->title }}"
                            class="w-full h-96 object-cover"
                            onerror="this.onerror=null;this.src='https://placehold.co/800x400/e2e8f0/94a3b8?text=Image+Not+Found';"
                        >
                    </div>
                    @if($listing->images->count() > 1)
                    <div class="flex overflow-x-auto gap-2 p-3 bg-gray-50">
                        @foreach($listing->images as $img)
                            @php
                                $thumbUrl = str_starts_with($img->image_path, 'http')
                                    ? $img->image_path
                                    : asset('storage/' . ltrim($img->image_path, '/'));
                            @endphp
                            <img
                                src="{{ $thumbUrl }}"
                                onclick="document.getElementById('mainImage').src='{{ $thumbUrl }}'"
                                class="w-20 h-16 object-cover rounded cursor-pointer border-2 border-transparent hover:border-red-400 flex-shrink-0 transition-colors"
                                onerror="this.style.display='none'"
                                alt="Property image"
                            >
                        @endforeach
                    </div>
                    @endif
                @else
                    <div class="w-full h-80 bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center">
                        <i class="fas fa-home text-6xl text-gray-300 mb-3"></i>
                        <p class="text-gray-400">No images available</p>
                    </div>
                @endif
            </div>

            <!-- Title & Info -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                    <div class="flex-1">
                        <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full font-medium">
                            {{ $listing->category->icon ?? '' }} {{ $listing->category->name }}
                        </span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-2">{{ $listing->title }}</h1>
                        <p class="text-gray-500 mt-1">
                            <i class="fas fa-map-marker-alt text-red-400 mr-1"></i>
                            {{ $listing->location }}@if($listing->district), {{ $listing->district }}@endif
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold text-red-600">Rs. {{ number_format($listing->price) }}</div>
                        @if($listing->category->type === 'rent')
                            <span class="text-gray-400 text-sm">/month</span>
                        @endif
                        @if($listing->is_negotiable)
                            <p class="text-green-600 text-sm mt-1"><i class="fas fa-check-circle mr-1"></i>Negotiable</p>
                        @endif
                        @if($listing->bidding_enabled)
                            <p class="text-orange-500 text-sm"><i class="fas fa-gavel mr-1"></i>Bidding Enabled</p>
                        @endif
                    </div>
                </div>

                <!-- Property Specs -->
                @if($listing->bedrooms || $listing->bathrooms || $listing->area_sq_ft)
                <div class="grid grid-cols-3 gap-4 py-4 border-y my-4">
                    @if($listing->bedrooms)
                    <div class="text-center">
                        <i class="fas fa-bed text-red-400 text-xl"></i>
                        <p class="font-bold text-xl mt-1">{{ $listing->bedrooms }}</p>
                        <p class="text-xs text-gray-500">Bedrooms</p>
                    </div>
                    @endif
                    @if($listing->bathrooms)
                    <div class="text-center">
                        <i class="fas fa-bath text-blue-400 text-xl"></i>
                        <p class="font-bold text-xl mt-1">{{ $listing->bathrooms }}</p>
                        <p class="text-xs text-gray-500">Bathrooms</p>
                    </div>
                    @endif
                    @if($listing->area_sq_ft)
                    <div class="text-center">
                        <i class="fas fa-ruler-combined text-green-400 text-xl"></i>
                        <p class="font-bold text-xl mt-1">{{ number_format($listing->area_sq_ft) }}</p>
                        <p class="text-xs text-gray-500">Sq. Ft.</p>
                    </div>
                    @endif
                </div>
                @endif

                <h2 class="text-xl font-bold text-gray-800 mb-3">Description</h2>
                <div class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $listing->description }}</div>

                <div class="mt-4 pt-4 border-t text-xs text-gray-400 flex items-center gap-4">
                    <span><i class="fas fa-eye mr-1"></i>{{ number_format($listing->views_count) }} views</span>
                    <span><i class="fas fa-clock mr-1"></i>Posted {{ $listing->created_at->diffForHumans() }}</span>
                </div>
            </div>

            <!-- Bidding Section -->
            @if($listing->bidding_enabled)
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-gavel text-orange-500 mr-2"></i>Place a Bid / Make an Offer
                </h2>

                @auth
                    @if(Auth::id() !== $listing->seller_id)
                    <form action="{{ route('bids.place', $listing->id) }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Your Offer (Rs.) *</label>
                                <input type="number" name="amount" min="1" placeholder="Enter your bid amount"
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-orange-400" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Message (Optional)</label>
                                <input type="text" name="message" placeholder="Brief note to seller..."
                                    class="w-full px-4 py-3 border rounded-lg focus:outline-none">
                            </div>
                        </div>
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-8 py-3 rounded-lg transition-colors">
                            <i class="fas fa-gavel mr-2"></i>Submit Bid
                        </button>
                        <p class="text-xs text-gray-400 mt-2">Listed price: Rs. {{ number_format($listing->price) }}. Your bid will be reviewed by the seller.</p>
                    </form>
                    @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-yellow-700 text-sm"><i class="fas fa-info-circle mr-2"></i>This is your own listing. <a href="{{ route('bids.list', $listing->id) }}" class="font-semibold underline">View all bids received</a>.</p>
                    </div>
                    @endif
                @else
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="text-gray-600"><a href="{{ route('login') }}" class="text-red-600 font-semibold hover:underline">Login</a> to place a bid on this property.</p>
                    </div>
                @endauth

                @if($listing->bids->count() > 0)
                <div class="mt-6 pt-4 border-t">
                    <h3 class="font-semibold text-gray-700 mb-3">Negotiation History ({{ $listing->bids->count() }} offers)</h3>
                    <div class="space-y-3">
                        @foreach($listing->bids->sortByDesc('created_at')->take(5) as $bid)
                        <div class="flex items-start justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-semibold text-sm text-gray-800">{{ $bid->buyer->name }}</p>
                                <p class="text-xs text-gray-400">{{ $bid->created_at->diffForHumans() }}</p>
                                @if($bid->message)
                                    <p class="text-xs text-gray-600 mt-1 italic">"{{ $bid->message }}"</p>
                                @endif
                                @if($bid->seller_note)
                                    <p class="text-xs text-blue-600 mt-1"><strong>Seller:</strong> {{ $bid->seller_note }}</p>
                                @endif
                            </div>
                            <div class="text-right ml-4">
                                <p class="font-bold text-green-600">Rs. {{ number_format($bid->amount) }}</p>
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    {{ $bid->status === 'accepted' ? 'bg-green-100 text-green-700' :
                                       ($bid->status === 'rejected' ? 'bg-red-100 text-red-700' :
                                       ($bid->status === 'countered' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')) }}">
                                    {{ ucfirst($bid->status) }}
                                </span>
                                @if($bid->counter_amount)
                                    <p class="text-xs text-orange-600 mt-1">Counter: Rs. {{ number_format($bid->counter_amount) }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Contact Card -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Contact Seller</h3>
                <div class="flex items-center mb-5">
                    <div class="w-14 h-14 bg-gradient-to-br from-red-400 to-red-700 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                        <span class="text-white font-bold text-xl">{{ strtoupper(substr($listing->seller->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $listing->seller->name }}</p>
                        <p class="text-xs text-gray-500">Property {{ ucfirst($listing->seller->role) }}</p>
                    </div>
                </div>

                @if($listing->contact_phone)
                <a href="tel:{{ $listing->contact_phone }}"
                    class="flex items-center justify-center w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-semibold mb-3 transition-colors">
                    <i class="fas fa-phone mr-2"></i>{{ $listing->contact_phone }}
                </a>
                @endif

                @auth
                    @if(Auth::id() !== $listing->seller_id)
                    <form action="{{ route('messages.send') }}" method="POST">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $listing->seller_id }}">
                        <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                        <textarea name="body" rows="3"
                            placeholder="Hi, I'm interested in this property..."
                            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:border-red-400 mb-3" required></textarea>
                        <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold transition-colors">
                            <i class="fas fa-envelope mr-2"></i>Send Message
                        </button>
                    </form>
                    @else
                    <div class="text-center py-2">
                        <a href="{{ route('listings.edit', $listing->id) }}"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-semibold">
                            <i class="fas fa-edit mr-1"></i>Edit Your Listing
                        </a>
                    </div>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                        class="flex items-center justify-center w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Contact
                    </a>
                @endauth
            </div>

            <!-- Property Summary -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Property Details</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-gray-500">Category</dt>
                        <dd class="font-semibold text-right">{{ $listing->category->name }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-gray-500">Location</dt>
                        <dd class="font-semibold text-right">{{ $listing->location }}</dd>
                    </div>
                    @if($listing->district)
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-gray-500">District</dt>
                        <dd class="font-semibold">{{ $listing->district }}</dd>
                    </div>
                    @endif
                    @if($listing->area_sq_ft)
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-gray-500">Area</dt>
                        <dd class="font-semibold">{{ number_format($listing->area_sq_ft) }} sq.ft.</dd>
                    </div>
                    @endif
                    @if($listing->floor)
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-gray-500">Floor</dt>
                        <dd class="font-semibold">{{ $listing->floor }}</dd>
                    </div>
                    @endif
                    @if($listing->facing)
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-gray-500">Facing</dt>
                        <dd class="font-semibold">{{ $listing->facing }}</dd>
                    </div>
                    @endif
                    @if($listing->road_access)
                    <div class="flex justify-between py-2 border-b">
                        <dt class="text-gray-500">Road Access</dt>
                        <dd class="font-semibold">{{ $listing->road_access }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between py-2">
                        <dt class="text-gray-500">Listed Price</dt>
                        <dd class="font-bold text-red-600 text-base">Rs. {{ number_format($listing->price) }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Share -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Share This Property</h3>
                <div class="flex space-x-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                        target="_blank"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-lg text-sm font-semibold transition-colors">
                        <i class="fab fa-facebook mr-1"></i>Facebook
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($listing->title . ' - Rs. ' . number_format($listing->price) . ' - ' . request()->url()) }}"
                        target="_blank"
                        class="flex-1 bg-green-500 hover:bg-green-600 text-white text-center py-2 rounded-lg text-sm font-semibold transition-colors">
                        <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Listings -->
    @if($related->count())
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Similar Properties in {{ $listing->category->name }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($related as $r)
                @include('partials.listing-card', ['listing' => $r])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
