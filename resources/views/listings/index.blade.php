@extends('layouts.app')
@section('title', 'All Listings | NepalGhar')
@section('content')
<div class="bg-gray-900 text-white py-10 px-4">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold mb-2">Property Listings</h1>
        <p class="text-gray-400">{{ $listings->total() }} properties found across Nepal</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-72 flex-shrink-0">
            <div class="bg-white rounded-xl shadow p-6 sticky top-20">
                <h3 class="font-bold text-lg mb-4 text-gray-800"><i class="fas fa-filter mr-2 text-red-500"></i>Filter Properties</h3>
                <form method="GET" action="{{ route('listings.index') }}">
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Title, location..." class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:border-red-400">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                        <select name="category" class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->icon }} {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Type</label>
                        <select name="type" class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none">
                            <option value="">All Types</option>
                            <option value="sale" {{ request('type') === 'sale' ? 'selected' : '' }}>For Sale</option>
                            <option value="rent" {{ request('type') === 'rent' ? 'selected' : '' }}>For Rent</option>
                            <option value="commercial" {{ request('type') === 'commercial' ? 'selected' : '' }}>Commercial</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">District</label>
                        <select name="district" class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none">
                            <option value="">All Districts</option>
                            @foreach($districts as $d)
                                <option value="{{ $d }}" {{ request('district') === $d ? 'selected' : '' }}>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Price Range (Rs.)</label>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-1/2 px-3 py-2 border rounded-lg text-sm focus:outline-none">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-1/2 px-3 py-2 border rounded-lg text-sm focus:outline-none">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Min Bedrooms</label>
                        <select name="bedrooms" class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none">
                            <option value="">Any</option>
                            @foreach([1,2,3,4,5] as $b)
                                <option value="{{ $b }}" {{ request('bedrooms') == $b ? 'selected' : '' }}>{{ $b }}+</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Sort By</label>
                        <select name="sort" class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Newest First</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 font-semibold">
                        <i class="fas fa-search mr-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('listings.index') }}" class="block text-center mt-2 text-gray-500 text-sm hover:text-red-600">Clear Filters</a>
                </form>
            </div>
        </aside>

        <!-- Listings Grid -->
        <div class="flex-1">
            @if($listings->isEmpty())
            <div class="text-center py-16">
                <i class="fas fa-search text-5xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-600">No properties found</h3>
                <p class="text-gray-400 mt-2">Try adjusting your search filters.</p>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($listings as $listing)
                    @include('partials.listing-card', ['listing' => $listing])
                @endforeach
            </div>
            <div class="mt-8">{{ $listings->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
