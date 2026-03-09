@extends('layouts.app')
@section('title', 'Register | NepalGhar')
@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4" style="background: linear-gradient(135deg, #1e3a5f11, #c0392b11);">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 mb-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);">
                    <span class="text-white font-bold text-xl">NG</span>
                </div>
            </a>
            <h2 class="text-3xl font-extrabold text-gray-900">Create Account</h2>
            <p class="text-gray-500 mt-1">Join thousands of Nepali property seekers</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Ram Sharma"
                        class="w-full px-4 py-3 rounded-lg border @error('name') border-red-500 @else border-gray-300 @enderror focus:outline-none focus:border-red-400" required>
                    @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                        class="w-full px-4 py-3 rounded-lg border @error('email') border-red-500 @else border-gray-300 @enderror focus:outline-none focus:border-red-400" required>
                    @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="98XXXXXXXX"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-400">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">I am a</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center justify-center p-3 border-2 rounded-lg cursor-pointer transition-colors {{ old('role') === 'buyer' ? 'border-red-500 bg-red-50' : 'border-gray-200' }} hover:border-red-300">
                            <input type="radio" name="role" value="buyer" class="sr-only" {{ old('role', 'buyer') === 'buyer' ? 'checked' : '' }}>
                            <span><i class="fas fa-search-location mr-2 text-blue-500"></i>Buyer / Renter</span>
                        </label>
                        <label class="flex items-center justify-center p-3 border-2 rounded-lg cursor-pointer transition-colors {{ old('role') === 'seller' ? 'border-red-500 bg-red-50' : 'border-gray-200' }} hover:border-red-300">
                            <input type="radio" name="role" value="seller" class="sr-only" {{ old('role') === 'seller' ? 'checked' : '' }}>
                            <span><i class="fas fa-home mr-2 text-green-500"></i>Seller / Owner</span>
                        </label>
                    </div>
                    @error('role')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" placeholder="Min. 6 characters"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-400" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Re-enter password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-400" required>
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg transition-colors">
                    <i class="fas fa-user-plus mr-2"></i>Create Account
                </button>
            </form>
            <p class="text-center text-gray-500 mt-6 text-sm">
                Already have an account? <a href="{{ route('login') }}" class="text-red-600 font-semibold hover:underline">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection
