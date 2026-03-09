@extends('layouts.app')

@section('title', 'Nepal Real Estate - Buy, Sell & Rent Properties in Nepal')
@section('meta_description', 'Find properties for sale and rent in Kathmandu, Pokhara, and across Nepal. Apartments, houses, land, offices and more.')

@section('content')
<!-- Hero -->
<section class="hero-gradient text-white py-20 px-4">
    <div class="max-w-5xl mx-auto text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-4 leading-tight">Find Your Dream Property<br><span class="text-yellow-300">Across Nepal</span></h1>
        <p class="text-lg text-gray-200 mb-10">Nepal's most trusted marketplace for buying, selling, and renting properties.</p>

        <!-- Search Bar -->
        <div class="bg-white rounded-2xl shadow-2xl p-4 max-w-4xl mx-auto">
            <form action="{{ route('listings.search') }}" method="GET">
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="flex-1">
                        <input type="text" name="q" placeholder="Search by location, type..." class="w-full px-4 py-3 rounded-lg border border-gray-200 text-gray-800 focus:outline-none focus:border-red-400">
                    </div>
                    <select name="type" class="px-4 py-3 rounded-lg border border-gray-200 text-gray-800 focus:outline-none">
                        <option value="">All Types</option>
                        <option value="sale">For Sale</option>
                        <option value="rent">For Rent</option>
                        <option value="commercial">Commercial</option>
                    </select>
                    <select name="district" class="px-4 py-3 rounded-lg border border-gray-200 text-gray-800 focus:outline-none">
                        <option value="">All Districts</option>
                        @foreach(['Kathmandu','Lalitpur','Bhaktapur','Kaski','Chitwan','Rupandehi','Morang','Sunsari'] as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-bold transition-colors whitespace-nowrap">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-12 max-w-3xl mx-auto">
            <div class="text-center"><div class="text-3xl font-bold text-yellow-300">{{ number_format($stats['total_listings']) }}+</div><div class="text-sm text-gray-300">Total Listings</div></div>
            <div class="text-center"><div class="text-3xl font-bold text-yellow-300">{{ number_format($stats['sale_listings']) }}+</div><div class="text-sm text-gray-300">For Sale</div></div>
            <div class="text-center"><div class="text-3xl font-bold text-yellow-300">{{ number_format($stats['rent_listings']) }}+</div><div class="text-sm text-gray-300">For Rent</div></div>
            <div class="text-center"><div class="text-3xl font-bold text-yellow-300">{{ number_format($stats['total_categories']) }}+</div><div class="text-sm text-gray-300">Categories</div></div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">Browse by Category</h2>
        <p class="text-center text-gray-500 mb-10">Find exactly what you're looking for</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($categories as $cat)
            <a href="{{ route('listings.category', $cat->slug) }}" class="card-hover bg-gray-50 border border-gray-100 rounded-xl p-6 text-center hover:border-red-200 hover:bg-red-50 group">
                <div class="text-4xl mb-3">{{ $cat->icon ?? '🏠' }}</div>
                <h3 class="font-semibold text-gray-800 group-hover:text-red-600 text-sm">{{ $cat->name }}</h3>
                <p class="text-xs text-gray-500 mt-1">{{ $cat->listings_count }} listings</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Listings -->
@if($featuredListings->count())
<section class="py-16 px-4" style="background: linear-gradient(135deg, #f8f9fa, #fff0f0);">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Featured Properties</h2>
                <p class="text-gray-500">Hand-picked premium listings</p>
            </div>
            <a href="{{ route('listings.index') }}" class="text-red-600 hover:underline font-medium">View All <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredListings as $listing)
                @include('partials.listing-card', ['listing' => $listing])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Listings -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Latest Properties</h2>
                <p class="text-gray-500">Freshly added listings across Nepal</p>
            </div>
            <a href="{{ route('listings.index') }}" class="text-red-600 hover:underline font-medium">View All <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($latestListings as $listing)
                @include('partials.listing-card', ['listing' => $listing])
            @endforeach
        </div>
    </div>
</section>

<!-- Why NepalGhar -->
<section class="py-16 px-4 bg-gray-900 text-white">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center mb-12">Why Choose <span class="text-red-400">NepalGhar</span>?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-red-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Verified Listings</h3>
                <p class="text-gray-400">All listings are reviewed by our admin team before going live. No spam, no fraud.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-red-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gavel text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Smart Bidding</h3>
                <p class="text-gray-400">Negotiate directly with sellers using our built-in bidding and bargaining system.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-red-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-comments text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Direct Messaging</h3>
                <p class="text-gray-400">Connect directly with buyers and sellers through our real-time inbox system.</p>
            </div>
        </div>
    </div>
</section>
@endsection
