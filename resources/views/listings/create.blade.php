@extends('layouts.app')
@section('title', 'Post a Listing | NepalGhar')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Post Your Property</h1>
    <p class="text-gray-500 mb-8">Fill in the details below. Your listing will be live after admin approval.</p>

    <div class="bg-white rounded-xl shadow p-8">
        <form action="{{ route('listings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Listing Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., 3BHK Modern Apartment in Kathmandu" class="w-full px-4 py-3 border @error('title') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:border-red-400" required>
                    @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Category *</label>
                    <select name="category_id" class="w-full px-4 py-3 border @error('category_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->icon }} {{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Price (Rs.) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" placeholder="e.g., 5000000" class="w-full px-4 py-3 border @error('price') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none" required>
                    @error('price')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Location / Area *</label>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g., Lazimpat, Kathmandu" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">District *</label>
                    <select name="district" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                        <option value="">Select District</option>
                        @foreach(['Kathmandu','Lalitpur','Bhaktapur','Kaski','Chitwan','Rupandehi','Morang','Sunsari','Banke','Bardiya','Kailali','Jhapa','Ilam','Solukhumbu','Mustang','Manang'] as $d)
                            <option value="{{ $d }}" {{ old('district') === $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bedrooms</label>
                    <select name="bedrooms" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
                        <option value="">N/A</option>
                        @foreach([1,2,3,4,5,6,7,8] as $b)
                            <option value="{{ $b }}" {{ old('bedrooms') == $b ? 'selected' : '' }}>{{ $b }} Bedroom{{ $b > 1 ? 's' : '' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bathrooms</label>
                    <select name="bathrooms" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
                        <option value="">N/A</option>
                        @foreach([1,2,3,4,5] as $b)
                            <option value="{{ $b }}" {{ old('bathrooms') == $b ? 'selected' : '' }}>{{ $b }} Bathroom{{ $b > 1 ? 's' : '' }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Area (Sq. Ft.)</label>
                    <input type="number" name="area_sq_ft" value="{{ old('area_sq_ft') }}" placeholder="e.g., 1200" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Contact Name *</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name', Auth::user()->name) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Contact Phone *</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', Auth::user()->phone) }}" placeholder="98XXXXXXXX" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Description * (min 50 characters)</label>
                    <textarea name="description" rows="6" placeholder="Describe the property in detail - amenities, condition, surroundings, nearby landmarks..." class="w-full px-4 py-3 border @error('description') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none" required>{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Property Images</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-red-400 transition-colors">
                        <i class="fas fa-camera text-4xl text-gray-400 mb-3"></i>
                        <p class="text-gray-500 mb-3">Upload up to 10 images (JPEG, PNG, WebP - max 5MB each)</p>
                        <input type="file" name="images[]" multiple accept="image/*" class="w-full" id="imageInput">
                    </div>
                    @error('images.*')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2 flex flex-wrap gap-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_negotiable" value="1" {{ old('is_negotiable', '1') ? 'checked' : '' }} class="w-4 h-4 text-red-600 mr-3">
                        <span class="text-sm font-semibold text-gray-700">Price is Negotiable</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="bidding_enabled" value="1" {{ old('bidding_enabled') ? 'checked' : '' }} class="w-4 h-4 text-orange-500 mr-3">
                        <span class="text-sm font-semibold text-gray-700"><i class="fas fa-gavel text-orange-500 mr-1"></i>Enable Bidding / Bargaining Mode</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 flex space-x-4">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-lg transition-colors">
                    <i class="fas fa-paper-plane mr-2"></i>Submit for Approval
                </button>
                <a href="{{ route('listings.mine') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-300">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
