@extends('layouts.admin')
@section('title', 'Add Category')
@section('page_title', 'Add Category')
@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow p-8">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Category Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-400 @error('name') border-red-500 @enderror" required>
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Type *</label>
            <select name="type" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                <option value="sale" {{ old('type') === 'sale' ? 'selected' : '' }}>For Sale</option>
                <option value="rent" {{ old('type') === 'rent' ? 'selected' : '' }}>For Rent</option>
                <option value="commercial" {{ old('type') === 'commercial' ? 'selected' : '' }}>Commercial</option>
            </select>
        </div>
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Icon (Emoji)</label>
            <input type="text" name="icon" value="{{ old('icon') }}" placeholder="🏠" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
        </div>
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 border rounded-lg focus:outline-none">{{ old('description') }}</textarea>
        </div>
        <div class="flex space-x-4">
            <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 font-semibold">Create Category</button>
            <a href="{{ route('admin.categories.index') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300">Cancel</a>
        </div>
    </form>
</div>
@endsection
