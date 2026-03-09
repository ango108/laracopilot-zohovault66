@extends('layouts.app')
@section('title', $listing->title . ' | NepalGhar')
@section('meta_description', Str::limit(strip_tags($listing->description), 155))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-red-600">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('listings.category', $listing->category->slug) }}" class="hover:text-red-600">{{ $listing->category->name }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">{{ Str::limit($listing->title, 50) }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Images -->
            <div class="bg-white rounded-xl shadow overflow-hidden mb-6">
                @if($listing->images->count())
                <div class="relative">
                    <img id="mainImage" src="{{ Storage::url($listing->images->first()->image_path) }}" alt="{{ $listing->title }}" class="w-full h-80 object-cover">
                    @if($listing->images->count() > 1)
                    <div class="flex overflow-x-auto gap-2 p-3 bg-gray-50">
                        @foreach($listing->images as $img)
                        <img src="{{ Storage::url($img->image_path) }}" onclick="document.getElementById('mainImage').src=this.src"
                            class="w-20 h-16 object-cover rounded cursor-pointer border-2 border-transparent hover:border-red-400 flex-shrink-0">
                        @endforeach
                    </div>
                    @endif
                </div>
                @else
                <div class="w-full h-80 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                    <i class="fas fa-home text-6xl text-gray-400"></i>
                </div>
                @endif
            </div>

            <!-- Title & Description -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                    <div>
                        <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full font-medium">{{ $listing->category->icon }} {{ $listing->category->name }}</span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-2">{{ $listing->title }}</h1>
                        <p class="text-gray-500 mt-1"><i class="fas fa-map-marker-alt text-red-400 mr-1"></i>{{ $listing->location }}, {{ $listing->district }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-bold text-red-600">Rs. {{ number_format($listing->price) }}</div>
                        @if($listing->category->type === 'rent')<span class="text-gray-400 text-sm">/month</span>@endif
                        @if($listing->is_negotiable)<p class="text-green-600 text-sm mt-1"><i class="fas fa-check-circle mr-1"></i>Negotiable</p>@endif
                        @if($listing->bidding_enabled)<p class="text-orange-500 text-sm"><i class="fas fa-gavel mr-1"></i>Bidding Enabled</p>@endif
                    </div>
                </div>

                <!-- Property Details -->
                @if($listing->bedrooms || $listing->bathrooms || $listing->area_sq_ft)
                <div class="grid grid-cols-3 gap-4 py-4 border-t border-b my-4">
                    @if($listing->bedrooms)
                    <div class="text-center">
                        <i class="fas fa-bed text-red-500 text-xl"></i>
                        <p class="font-bold text-lg">{{ $listing->bedrooms }}</p>
                        <p class="text-xs text-gray-500">Bedrooms</p>
                    </div>
                    @endif
                    @if($listing->bathrooms)
                    <div class="text-center">
                        <i class="fas fa-bath text-blue-500 text-xl"></i>
                        <p class="font-bold text-lg">{{ $listing->bathrooms }}</p>
                        <p class="text-xs text-gray-500">Bathrooms</p>
                    </div>
                    @endif
                    @if($listing->area_sq_ft)
                    <div class="text-center">
                        <i class="fas fa-ruler-combined text-green-500 text-xl"></i>
                        <p class="font-bold text-lg">{{ number_format($listing->area_sq_ft) }}</p>
                        <p class="text-xs text-gray-500">Sq. Ft.</p>
                    </div>
                    @endif
                </div>
                @endif

                <h2 class="text-xl font-bold text-gray-800 mb-3">Description</h2>
                <div class="text-gray-600 leading-relaxed">{!! nl2br(e($listing->description)) !!}</div>

                <div class="mt-4 text-xs text-gray-400">
                    <i class="fas fa-eye mr-1"></i>{{ $listing->views_count }} views
                    &bull; Posted {{ $listing->created_at->diffForHumans() }}
                </div>
            </div>

            <!-- Bidding Section -->
            @if($listing->bidding_enabled)
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4"><i class="fas fa-gavel text-orange-500 mr-2"></i>Place a Bid</h2>
                @auth
                    @if(Auth::id() !== $listing->seller_id)
                    <form action="{{ route('bids.place', $listing->id) }}" method="POST">
                        @csrf
                        <div class="flex gap-4 mb-4">
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Your Offer (Rs.)</label>
                                <input type="number" name="amount" min="1" placeholder="Enter your bid amount" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-400" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Message to Seller (Optional)</label>
                            <textarea name="message" rows="2" placeholder="Introduce yourself and explain your offer..." class="w-full px-4 py-3 border rounded-lg focus:outline-none"></textarea>
                        </div>
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-lg transition-colors">
                            <i class="fas fa-gavel mr-2"></i>Submit Bid
                        </button>
                    </form>
                    @endif
                @else
                    <p class="text-gray-500"><a href="{{ route('login') }}" class="text-red-600 font-semibold hover:underline">Login</a> to place a bid on this property.</p>
                @endauth

                @if($listing->bids->count())
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-700 mb-3">Negotiation History ({{ $listing->bids->count() }} bids)</h3>
                    <div class="space-y-3">
                        @foreach($listing->bids->take(5) as $bid)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-semibold text-sm">{{ $bid->buyer->name }}</p>
                                <p class="text-xs text-gray-500">{{ $bid->created_at->diffForHumans() }}</p>
                                @if($bid->message)<p class="text-xs text-gray-600 mt-1">{{ $bid->message }}</p>@endif
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600">Rs. {{ number_format($bid->amount) }}</p>
                                <span class="text-xs px-2 py-1 rounded-full {{ $bid->status === 'accepted' ? 'bg-green-100 text-green-700' : ($bid->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($bid->status) }}
                                </span>
                                @if($bid->counter_amount)<p class="text-xs text-blue-600 mt-1">Counter: Rs. {{ number_format($bid->counter_amount) }}</p>@endif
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
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-red-700 font-bold text-lg">{{ strtoupper(substr($listing->seller->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $listing->seller->name }}</p>
                        <p class="text-xs text-gray-500">Property Seller</p>
                    </div>
                </div>
                @if($listing->contact_phone)
                <a href="tel:{{ $listing->contact_phone }}" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-3 rounded-lg font-semibold mb-3 transition-colors">
                    <i class="fas fa-phone mr-2"></i>{{ $listing->contact_phone }}
                </a>
                @endif
                @auth
                    @if(Auth::id() !== $listing->seller_id)
                    <form action="{{ route('messages.send') }}" method="POST">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $listing->seller_id }}">
                        <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                        <textarea name="body" rows="3" placeholder="Write a message to the seller..." class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none mb-3" required></textarea>
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold transition-colors">
                            <i class="fas fa-envelope mr-2"></i>Send Message
                        </button>
                    </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full bg-red-600 hover:bg-red-700 text-white text-center py-3 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Contact
                    </a>
                @endauth
            </div>

            <!-- Property Summary -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Property Summary</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Type</dt>
                        <dd class="font-semibold">{{ $listing->category->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Location</dt>
                        <dd class="font-semibold text-right">{{ $listing->location }}</dd>
                    </div>
                    @if($listing->floor)
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Floor</dt>
                        <dd class="font-semibold">{{ $listing->floor }}</dd>
                    </div>
                    @endif
                    @if($listing->facing)
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Facing</dt>
                        <dd class="font-semibold">{{ $listing->facing }}</dd>
                    </div>
                    @endif
                    @if($listing->road_access)
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Road Access</dt>
                        <dd class="font-semibold">{{ $listing->road_access }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between border-t pt-3">
                        <dt class="text-gray-500">Price</dt>
                        <dd class="font-bold text-red-600 text-base">Rs. {{ number_format($listing->price) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Related Listings -->
    @if($related->count())
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Similar Properties</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($related as $r)
                @include('partials.listing-card', ['listing' => $r])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
