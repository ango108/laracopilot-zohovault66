<div class="card-hover bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
    <div class="relative">
        @if($listing->primaryImage)
            <img src="{{ Storage::url($listing->primaryImage->image_path) }}" alt="{{ $listing->title }}" class="w-full h-48 object-cover">
        @else
            <div class="w-full h-48 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                <i class="fas fa-home text-4xl text-gray-400"></i>
            </div>
        @endif
        <div class="absolute top-3 left-3">
            <span class="text-xs font-bold px-2 py-1 rounded-full {{ $listing->category->type === 'rent' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                {{ $listing->category->type === 'rent' ? 'FOR RENT' : 'FOR SALE' }}
            </span>
        </div>
        @if($listing->bidding_enabled)
        <div class="absolute top-3 right-3">
            <span class="bg-orange-500 text-white text-xs font-bold px-2 py-1 rounded-full"><i class="fas fa-gavel mr-1"></i>Bidding</span>
        </div>
        @endif
    </div>
    <div class="p-4">
        <div class="flex items-start justify-between">
            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $listing->category->icon ?? '' }} {{ $listing->category->name }}</span>
        </div>
        <a href="{{ route('listings.show', $listing->slug) }}">
            <h3 class="font-bold text-gray-800 mt-2 hover:text-red-600 transition-colors line-clamp-2">{{ $listing->title }}</h3>
        </a>
        <p class="text-sm text-gray-500 mt-1"><i class="fas fa-map-marker-alt text-red-400 mr-1"></i>{{ $listing->location }}</p>
        <div class="flex items-center justify-between mt-3">
            <div>
                <span class="price-tag text-white font-bold text-lg px-3 py-1 rounded-lg">
                    Rs. {{ number_format($listing->price) }}
                    @if($listing->category->type === 'rent')<span class="text-xs font-normal">/mo</span>@endif
                </span>
            </div>
            <div class="flex space-x-3 text-xs text-gray-500">
                @if($listing->bedrooms) <span><i class="fas fa-bed mr-1"></i>{{ $listing->bedrooms }}</span> @endif
                @if($listing->bathrooms) <span><i class="fas fa-bath mr-1"></i>{{ $listing->bathrooms }}</span> @endif
                @if($listing->area_sq_ft) <span><i class="fas fa-ruler-combined mr-1"></i>{{ number_format($listing->area_sq_ft) }} sqft</span> @endif
            </div>
        </div>
        @if($listing->is_negotiable)
        <p class="text-xs text-green-600 mt-2"><i class="fas fa-check-circle mr-1"></i>Negotiable</p>
        @endif
    </div>
</div>
