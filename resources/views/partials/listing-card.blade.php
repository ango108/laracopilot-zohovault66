@php
    $imageUrl = null;
    if (!empty($listing->primaryImage) && !empty($listing->primaryImage->image_path)) {
        $path = $listing->primaryImage->image_path;
        // Handle both full URLs and relative storage paths
        if (str_starts_with($path, 'http')) {
            $imageUrl = $path;
        } else {
            $imageUrl = asset('storage/' . ltrim($path, '/'));
        }
    }
@endphp

<div class="card-hover bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
    <div class="relative">
        @if($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $listing->title }}"
                class="w-full h-48 object-cover"
                onerror="this.onerror=null;this.src='https://placehold.co/400x200/e2e8f0/94a3b8?text=No+Image';"
            >
        @else
            <div class="w-full h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center">
                <i class="fas fa-home text-4xl text-gray-300 mb-2"></i>
                <span class="text-xs text-gray-400">No Image Available</span>
            </div>
        @endif

        <!-- Type Badge -->
        <div class="absolute top-3 left-3">
            @if(isset($listing->category))
            <span class="text-xs font-bold px-2 py-1 rounded-full
                {{ $listing->category->type === 'rent' ? 'bg-blue-100 text-blue-700' : ($listing->category->type === 'commercial' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700') }}">
                {{ strtoupper($listing->category->type === 'rent' ? 'FOR RENT' : ($listing->category->type === 'commercial' ? 'COMMERCIAL' : 'FOR SALE')) }}
            </span>
            @endif
        </div>

        <!-- Bidding Badge -->
        @if($listing->bidding_enabled)
        <div class="absolute top-3 right-3">
            <span class="bg-orange-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                <i class="fas fa-gavel mr-1"></i>Bidding
            </span>
        </div>
        @endif
    </div>

    <div class="p-4">
        @if(isset($listing->category))
        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
            {{ $listing->category->icon ?? '' }} {{ $listing->category->name }}
        </span>
        @endif

        <a href="{{ route('listings.show', $listing->slug) }}">
            <h3 class="font-bold text-gray-800 mt-2 hover:text-red-600 transition-colors line-clamp-2 leading-snug">
                {{ $listing->title }}
            </h3>
        </a>

        <p class="text-sm text-gray-500 mt-1">
            <i class="fas fa-map-marker-alt text-red-400 mr-1"></i>{{ $listing->location }}
        </p>

        <div class="flex items-center justify-between mt-3">
            <div>
                <span class="price-tag text-white font-bold text-sm px-3 py-1 rounded-lg inline-block"
                    style="background: linear-gradient(135deg, #c0392b, #e74c3c);">
                    Rs. {{ number_format($listing->price) }}
                    @if(isset($listing->category) && $listing->category->type === 'rent')
                        <span class="text-xs font-normal">/mo</span>
                    @endif
                </span>
            </div>
            <div class="flex space-x-2 text-xs text-gray-400">
                @if($listing->bedrooms)
                    <span><i class="fas fa-bed mr-1"></i>{{ $listing->bedrooms }}</span>
                @endif
                @if($listing->bathrooms)
                    <span><i class="fas fa-bath mr-1"></i>{{ $listing->bathrooms }}</span>
                @endif
                @if($listing->area_sq_ft)
                    <span><i class="fas fa-ruler-combined mr-1"></i>{{ number_format($listing->area_sq_ft) }}</span>
                @endif
            </div>
        </div>

        @if($listing->is_negotiable)
        <p class="text-xs text-green-600 mt-2">
            <i class="fas fa-check-circle mr-1"></i>Negotiable
        </p>
        @endif
    </div>
</div>
