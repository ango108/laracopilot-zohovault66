<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | NepalGhar Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex-shrink-0 flex flex-col">
        <div class="p-6 border-b border-gray-700">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);">
                    <span class="text-white font-bold">NG</span>
                </div>
                <div>
                    <span class="font-bold text-white">NepalGhar</span>
                    <span class="block text-xs text-red-400">Admin Panel</span>
                </div>
            </a>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-red-700 text-white' : '' }}">
                <i class="fas fa-tachometer-alt w-5 mr-3"></i>Dashboard
            </a>
            <a href="{{ route('admin.listings.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition-colors {{ request()->routeIs('admin.listings*') ? 'bg-red-700 text-white' : '' }}">
                <i class="fas fa-building w-5 mr-3"></i>Listings
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition-colors {{ request()->routeIs('admin.users*') ? 'bg-red-700 text-white' : '' }}">
                <i class="fas fa-users w-5 mr-3"></i>Users
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition-colors {{ request()->routeIs('admin.categories*') ? 'bg-red-700 text-white' : '' }}">
                <i class="fas fa-tags w-5 mr-3"></i>Categories
            </a>
            <hr class="border-gray-700 my-2">
            <a href="{{ route('home') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition-colors">
                <i class="fas fa-globe w-5 mr-3"></i>View Site
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-red-800 hover:text-white transition-colors">
                    <i class="fas fa-sign-out-alt w-5 mr-3"></i>Logout
                </button>
            </form>
        </nav>
        <div class="p-4 border-t border-gray-700">
            <p class="text-xs text-gray-500">Logged in as</p>
            <p class="text-sm text-gray-300 font-medium">{{ Auth::user()->name ?? 'Admin' }}</p>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">@yield('page_title', 'Dashboard')</h1>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">{{ date('D, d M Y') }}</span>
                <a href="{{ route('home') }}" class="text-sm text-red-600 hover:underline"><i class="fas fa-external-link-alt mr-1"></i>View Site</a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
            @endif
            @if(session('error') || $errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
                @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
