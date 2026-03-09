@extends('layouts.admin')
@section('title', 'Manage Categories')
@section('page_title', 'Manage Categories')
@section('content')

<div class="flex justify-end mb-6">
    <a href="{{ route('admin.categories.create') }}" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
        <i class="fas fa-plus mr-2"></i>Add Category
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Listings</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($categories as $cat)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">{{ $cat->icon ?? '🏠' }}</span>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $cat->name }}</p>
                            <p class="text-xs text-gray-400">{{ $cat->slug }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $cat->type === 'sale' ? 'bg-green-100 text-green-700' : ($cat->type === 'rent' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700') }}">
                        {{ ucfirst($cat->type) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $cat->listings_count }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $cat->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $cat->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right space-x-2">
                    <a href="{{ route('admin.categories.edit', $cat->id) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete this category?')" class="text-red-600 hover:underline text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $categories->links() }}</div>
</div>
@endsection
