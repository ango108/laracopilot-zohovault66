@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Admin Dashboard')
@section('content')

<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Listings</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_listings'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-building text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Pending Approval</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_listings'] }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Users</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-green-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-2 text-xs text-gray-400">{{ $stats['sellers'] }} sellers · {{ $stats['buyers'] }} buyers</div>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Messages</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_messages'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-envelope text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Bids</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_bids'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-gavel text-orange-600 text-xl"></i>
            </div>
        </div>
        <div class="mt-2 text-xs text-gray-400">{{ $stats['pending_bids'] }} pending</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Pending Listings -->
    <div class="bg-white rounded-xl shadow">
        <div class="flex items-center justify-between p-6 border-b">
            <h2 class="font-bold text-lg text-gray-800">Pending Approvals</h2>
            <a href="{{ route('admin.listings.index', ['status' => 'pending']) }}" class="text-red-600 text-sm hover:underline">View All</a>
        </div>
        <div class="p-6 space-y-4">
            @forelse($pendingListings as $listing)
            <div class="flex items-start justify-between p-3 bg-yellow-50 rounded-lg">
                <div>
                    <p class="font-semibold text-gray-800 text-sm">{{ Str::limit($listing->title, 40) }}</p>
                    <p class="text-xs text-gray-500">{{ $listing->seller->name }} · {{ $listing->category->name }}</p>
                    <p class="text-xs text-gray-500">{{ $listing->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex space-x-2">
                    <form action="{{ route('admin.listings.approve', $listing->id) }}" method="POST">
                        @csrf @method('PUT')
                        <button class="bg-green-600 text-white text-xs px-3 py-1 rounded hover:bg-green-700">Approve</button>
                    </form>
                    <form action="{{ route('admin.listings.reject', $listing->id) }}" method="POST">
                        @csrf @method('PUT')
                        <button class="bg-red-600 text-white text-xs px-3 py-1 rounded hover:bg-red-700">Reject</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-sm text-center py-4"><i class="fas fa-check-circle text-green-500 mr-2"></i>No pending listings</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Users -->
    <div class="bg-white rounded-xl shadow">
        <div class="flex items-center justify-between p-6 border-b">
            <h2 class="font-bold text-lg text-gray-800">Recent Users</h2>
            <a href="{{ route('admin.users.index') }}" class="text-red-600 text-sm hover:underline">View All</a>
        </div>
        <div class="p-6">
            <table class="w-full">
                <thead><tr class="text-xs text-gray-500 border-b">
                    <th class="text-left pb-2">Name</th>
                    <th class="text-left pb-2">Role</th>
                    <th class="text-left pb-2">Joined</th>
                </tr></thead>
                <tbody>
                @foreach($recentUsers as $u)
                <tr class="border-b last:border-0">
                    <td class="py-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-red-700 font-bold text-xs">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $u->name }}</p>
                                <p class="text-xs text-gray-400">{{ $u->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3"><span class="text-xs px-2 py-1 rounded-full {{ $u->role === 'admin' ? 'bg-red-100 text-red-700' : ($u->role === 'seller' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700') }}">{{ ucfirst($u->role) }}</span></td>
                    <td class="py-3 text-xs text-gray-500">{{ $u->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
