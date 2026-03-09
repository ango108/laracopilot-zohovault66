@extends('layouts.app')
@section('title', 'Edit Listing | NepalGhar')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Edit Listing</h1>
    <div class="bg-white rounded-xl shadow p-8">
        <form action="{{ route('listings.update', $listing->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Listing Title *</label>
                    <input type="text" name="title" value="{{ old('title', $listing->title) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Category *</label>
                    <select name="category_id" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $listing->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->icon }} {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Price (Rs.) *</label>
                    <input type="number" name="price" value="{{ old('price', $listing->price) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Location *</label>
                    <input type="text" name="location" value="{{ old('location', $listing->location) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">District *</label>
                    <select name="district" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                        @foreach(['Kathmandu','Lalitpur','Bhaktapur','Kaski','Chitwan','Rupandehi','Morang','Sunsari','Banke','Bardiya','Kailali','Jhapa'] as $d)
                            <option value="{{ $d }}" {{ old('district', $listing->district) === $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bedrooms</label>
                    <select name="bedrooms" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
                        <option value="">N/A</option>
                        @foreach([1,2,3,4,5,6] as $b)
                            <option value="{{ $b }}" {{ old('bedrooms', $listing->bedrooms) == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bathrooms</label>
                    <select name="bathrooms" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
                        <option value="">N/A</option>
                        @foreach([1,2,3,4,5] as $b)
                            <option value="{{ $b }}" {{ old('bathrooms', $listing->bathrooms) == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Area (Sq. Ft.)</label>
                    <input type="number" name="area_sq_ft" value="{{ old('area_sq_ft', $listing->area_sq_ft) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Contact Name *</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name', $listing->contact_name) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Contact Phone *</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $listing->contact_phone) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Description *</label>
                    <textarea name="description" rows="6" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>{{ old('description', $listing->description) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Add More Images</label>
                    <input type="file" name="images[]" multiple accept="image/*" class="w-full border rounded-lg px-4 py-3">
                </div>
                @if($listing->images->count())
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Current Images</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach($listing->images as $img)
                        <img src="{{ Storage::url($img->image_path) }}" class="w-24 h-20 object-cover rounded-lg border">
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="md:col-span-2 flex gap-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_negotiable" value="1" {{ old('is_negotiable', $listing->is_negotiable) ? 'checked' : '' }} class="w-4 h-4 mr-3">
                        <span class="text-sm font-semibold text-gray-700">Price Negotiable</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="bidding_enabled" value="1" {{ old('bidding_enabled', $listing->bidding_enabled) ? 'checked' : '' }} class="w-4 h-4 mr-3">
                        <span class="text-sm font-semibold text-gray-700">Enable Bidding</span>
                    </label>
                </div>
            </div>
            <div class="mt-8 flex space-x-4">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-lg">Update Listing</button>
                <a href="{{ route('listings.mine') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-300">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
