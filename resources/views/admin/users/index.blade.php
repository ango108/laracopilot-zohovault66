@extends('layouts.admin')
@section('title', 'Manage Users')
@section('page_title', 'Manage Users')
@section('content')

<div class="bg-white rounded-xl shadow p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or email..." class="flex-1 min-w-48 px-4 py-2 border rounded-lg focus:outline-none focus:border-red-400">
        <select name="role" class="px-4 py-2 border rounded-lg focus:outline-none">
            <option value="">All Roles</option>
            <option value="buyer" {{ request('role') === 'buyer' ? 'selected' : '' }}>Buyer</option>
            <option value="seller" {{ request('role') === 'seller' ? 'selected' : '' }}>Seller</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg">Reset</a>
    </form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                            <span class="text-red-700 font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            @if($user->phone)<p class="text-xs text-gray-400">{{ $user->phone }}</p>@endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    @if(!$user->isAdmin())
                    <form action="{{ route('admin.users.role', $user->id) }}" method="POST" class="flex items-center space-x-2">
                        @csrf @method('PUT')
                        <select name="role" class="text-sm border rounded px-2 py-1 focus:outline-none">
                            <option value="buyer" {{ $user->role === 'buyer' ? 'selected' : '' }}>Buyer</option>
                            <option value="seller" {{ $user->role === 'seller' ? 'selected' : '' }}>Seller</option>
                        </select>
                        <button type="submit" class="text-xs bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700">Set</button>
                    </form>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">Admin</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4 text-right">
                    @if(!$user->isAdmin())
                    <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="inline">
                        @csrf @method('PUT')
                        <button class="text-xs {{ $user->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white px-3 py-1 rounded">
                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4">{{ $users->withQueryString()->links() }}</div>
</div>
@endsection
