@extends('layouts.app')
@section('title', 'Login | NepalGhar')
@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4" style="background: linear-gradient(135deg, #1e3a5f11, #c0392b11);">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 mb-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);">
                    <span class="text-white font-bold text-xl">NG</span>
                </div>
            </a>
            <h2 class="text-3xl font-extrabold text-gray-900">Welcome back</h2>
            <p class="text-gray-500 mt-1">Sign in to your NepalGhar account</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                        class="w-full px-4 py-3 rounded-lg border @error('email') border-red-500 @else border-gray-300 @enderror focus:outline-none focus:border-red-400" required>
                    @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-400" required>
                </div>
                <div class="flex items-center mb-6">
                    <input type="checkbox" name="remember" id="remember" class="mr-2">
                    <label for="remember" class="text-sm text-gray-600">Remember me</label>
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg transition-colors">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                </button>
            </form>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg text-sm">
                <p class="font-semibold text-blue-800 mb-2">Test Credentials:</p>
                <p class="text-blue-700"><strong>Buyer:</strong> priya@nepalestate.com / buyer123</p>
                <p class="text-blue-700"><strong>Seller:</strong> ram@nepalestate.com / seller123</p>
                <p class="text-blue-700"><strong>Admin:</strong> <a href="{{ route('admin.login') }}" class="underline">Use Admin Login</a></p>
            </div>

            <p class="text-center text-gray-500 mt-6 text-sm">
                Don't have an account? <a href="{{ route('register') }}" class="text-red-600 font-semibold hover:underline">Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection
