@extends('layouts.app')
@section('title', 'Edit Profile | NepalGhar')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Edit Profile</h1>
    <div class="bg-white rounded-xl shadow p-8">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-400" required>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="98XXXXXXXX" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-400">
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Bio</label>
                <textarea name="bio" rows="3" placeholder="Tell others about yourself..." class="w-full px-4 py-3 border rounded-lg focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Profile Photo</label>
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" class="w-16 h-16 rounded-full mb-3 object-cover">
                @endif
                <input type="file" name="avatar" accept="image/*" class="w-full border rounded-lg px-4 py-3">
            </div>
            <div class="mb-5 border-t pt-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">New Password (leave blank to keep current)</label>
                <input type="password" name="password" placeholder="New password" class="w-full px-4 py-3 border rounded-lg focus:outline-none mb-3">
                <input type="password" name="password_confirmation" placeholder="Confirm new password" class="w-full px-4 py-3 border rounded-lg focus:outline-none">
            </div>
            <div class="flex space-x-4">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-lg">Save Changes</button>
                <a href="{{ route('profile.show') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-300">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
