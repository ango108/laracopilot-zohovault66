@extends('layouts.admin')
@section('title', 'Manage Listings')
@section('page_title', 'Manage Listings')
@section('content')

<!-- Filters -->
<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search listings..." class="flex-1 min-w-48 px-4 py-2 border rounded-lg focus:outline-none focus:border-red-400">
        <select name="status" class="px-4 py-2 border rounded-lg focus:outline-none">
            <option value="">All Status</option>
            @foreach(['pending','approved','rejected','sold','inactive'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700"><i class="fas fa-search mr-1"></i>Filter</button>
        <a href="{{ route('admin.listings.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">Reset</a>
    </form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Listing</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Seller</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($listings as $listing)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <p class="font-semibold text-gray-800 text-sm">{{ Str::limit($listing->title, 45) }}</p>
                    <p class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i>{{ $listing->location }}</p>
                    <p class="text-xs text-gray-400">{{ $listing->created_at->format('d M Y') }}</p>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $listing->seller->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $listing->category->name }}</td>
                <td class="px-6 py-4 text-sm font-bold text-gray-800">Rs. {{ number_format($listing->price) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full font-medium
                        {{ $listing->status === 'approved' ? 'bg-green-100 text-green-700' :
                           ($listing->status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                           ($listing->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')) }}">
                        {{ ucfirst($listing->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end space-x-2">
                        @if($listing->status === 'pending')
                        <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST" class="inline">
                            @csrf @method('PUT')
                            <button class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Approve</button>
                        </form>
                        <form action="{{ route('admin.listings.reject', $listing->id) }}" method="POST" class="inline">
                            @csrf @method('PUT')
                            <button class="text-xs bg-orange-500 text-white px-3 py-1 rounded hover:bg-orange-600">Reject</button>
                        </form>
                        @endif
                        <a href="{{ route('listings.show', $listing->slug) }}" target="_blank" class="text-xs text-blue-600 hover:underline">View</a>
                        <form action="{{ route('admin.listings.destroy', $listing->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this listing?')" class="text-xs bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">No listings found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $listings->withQueryString()->links() }}</div>
</div>
@endsection
