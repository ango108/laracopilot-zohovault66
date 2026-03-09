@extends('layouts.admin')
@section('title', 'Edit Category')
@section('page_title', 'Edit Category')
@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow p-8">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Category Name *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-400" required>
        </div>
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Type *</label>
            <select name="type" class="w-full px-4 py-3 border rounded-lg focus:outline-none" required>
                <option value="sale" {{ old('type', $category->type) === 'sale' ? 'selected' : '' }}>For Sale</option>
                <option value="rent" {{ old('type', $category->type) === 'rent' ? 'selected' : '' }}>For Rent</option>
                <option value="commercial" {{ old('type', $category->type) === 'commercial' ? 'selected' : '' }}>Commercial</option>
            </select>
        </div>
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Icon (Emoji)</label>
            <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="🏠" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
        </div>
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 border rounded-lg focus:outline-none">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="mb-6 flex items-center">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="mr-2">
            <label for="is_active" class="text-sm font-semibold text-gray-700">Active (visible to users)</label>
        </div>
        <div class="flex space-x-4">
            <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 font-semibold">Update Category</button>
            <a href="{{ route('admin.categories.index') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300">Cancel</a>
        </div>
    </form>
</div>
@endsection
