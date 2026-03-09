<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Nepal Real Estate Marketplace - Find properties for sale and rent across Nepal')">
    <meta name="keywords" content="@yield('meta_keywords', 'Nepal real estate, property Nepal, house for sale Kathmandu, land for sale Nepal')">
    <title>@yield('title', 'Nepal Real Estate') | NepalGhar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .hero-gradient { background: linear-gradient(135deg, #1e3a5f 0%, #c0392b 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .nav-link { transition: color 0.2s ease; }
        .price-tag { background: linear-gradient(135deg, #c0392b, #e74c3c); }
    </style>
</head>
<body class="bg-gray-50 font-sans">

<!-- Top bar -->
<div class="bg-gray-900 text-gray-300 text-xs py-1">
    <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
        <span><i class="fas fa-phone mr-1"></i>+977-01-4567890 | <i class="fas fa-envelope mr-1"></i>info@nepalghar.com</span>
        <div class="flex items-center space-x-4">
            @auth
                <span class="text-green-400"><i class="fas fa-user-circle mr-1"></i>{{ Auth::user()->name }}</span>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-yellow-400 hover:text-yellow-300"><i class="fas fa-cog mr-1"></i>Admin</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="hover:text-white">Register</a>
            @endauth
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);">
                    <span class="text-white font-bold text-lg">NG</span>
                </div>
                <div>
                    <span class="font-bold text-xl text-gray-800">NepalGhar</span>
                    <span class="block text-xs text-red-600 -mt-1">Real Estate Marketplace</span>
                </div>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="{{ route('home') }}" class="nav-link px-3 py-2 text-gray-700 hover:text-red-600 font-medium">Home</a>
                <a href="{{ route('listings.index') }}" class="nav-link px-3 py-2 text-gray-700 hover:text-red-600 font-medium">All Listings</a>
                <div class="relative group">
                    <button class="nav-link px-3 py-2 text-gray-700 hover:text-red-600 font-medium flex items-center">For Sale <i class="fas fa-chevron-down ml-1 text-xs"></i></button>
                    <div class="absolute top-full left-0 bg-white shadow-xl rounded-lg w-56 py-2 hidden group-hover:block z-50">
                        <a href="{{ route('listings.category', 'apartment-for-sale') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏢 Apartment for Sale</a>
                        <a href="{{ route('listings.category', 'house-for-sale') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏠 House for Sale</a>
                        <a href="{{ route('listings.category', 'land-for-sale') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🌱 Land for Sale</a>
                        <a href="{{ route('listings.category', 'commercial-building-for-sale') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏗️ Commercial Building</a>
                        <a href="{{ route('listings.category', 'business-shop-for-sale') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏪 Business & Shop</a>
                    </div>
                </div>
                <div class="relative group">
                    <button class="nav-link px-3 py-2 text-gray-700 hover:text-red-600 font-medium flex items-center">For Rent <i class="fas fa-chevron-down ml-1 text-xs"></i></button>
                    <div class="absolute top-full left-0 bg-white shadow-xl rounded-lg w-56 py-2 hidden group-hover:block z-50">
                        <a href="{{ route('listings.category', 'flat-for-rent') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏘️ Flat for Rent</a>
                        <a href="{{ route('listings.category', 'house-for-rent') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏡 House for Rent</a>
                        <a href="{{ route('listings.category', 'office-for-rent') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏢 Office Space</a>
                        <a href="{{ route('listings.category', 'shop-shutter-for-rent') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">🏬 Shop / Shutter</a>
                        <a href="{{ route('listings.category', 'flatmates-paying-guests') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">👥 Flatmates / PG</a>
                    </div>
                </div>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('messages.inbox') }}" class="relative text-gray-600 hover:text-red-600">
                        <i class="fas fa-envelope text-xl"></i>
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center unread-badge">0</span>
                    </a>
                    @if(Auth::user()->isSeller())
                        <a href="{{ route('listings.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            <i class="fas fa-plus mr-1"></i>Post Ad
                        </a>
                    @endif
                    <div class="relative group">
                        <button class="flex items-center space-x-1 text-gray-700">
                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                <span class="text-red-700 font-bold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                        </button>
                        <div class="absolute right-0 top-full bg-white shadow-xl rounded-lg w-48 py-2 hidden group-hover:block z-50">
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fas fa-user mr-2"></i>My Profile</a>
                            @if(Auth::user()->isSeller())
                                <a href="{{ route('listings.mine') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fas fa-list mr-2"></i>My Listings</a>
                            @endif
                            <a href="{{ route('bids.mine') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fas fa-gavel mr-2"></i>My Bids</a>
                            <hr class="my-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50"><i class="fas fa-sign-out-alt mr-2"></i>Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-red-600 font-medium text-sm">Login</a>
                    <a href="{{ route('register') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Register</a>
                @endauth

                <!-- Mobile menu btn -->
                <button id="mobileMenuBtn" class="md:hidden text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-red-600">Home</a>
            <a href="{{ route('listings.index') }}" class="block py-2 text-gray-700 hover:text-red-600">All Listings</a>
            <a href="{{ route('listings.category', 'apartment-for-sale') }}" class="block py-2 text-gray-700 hover:text-red-600">Apartment for Sale</a>
            <a href="{{ route('listings.category', 'house-for-sale') }}" class="block py-2 text-gray-700 hover:text-red-600">House for Sale</a>
            <a href="{{ route('listings.category', 'flat-for-rent') }}" class="block py-2 text-gray-700 hover:text-red-600">Flat for Rent</a>
            <a href="{{ route('listings.category', 'land-for-sale') }}" class="block py-2 text-gray-700 hover:text-red-600">Land for Sale</a>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 max-w-7xl mx-auto mt-4 rounded" role="alert">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
</div>
@endif
@if(session('error') || $errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 max-w-7xl mx-auto mt-4 rounded" role="alert">
    <i class="fas fa-exclamation-circle mr-2"></i>
    {{ session('error') }}
    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
</div>
@endif

<main>@yield('content')</main>

<footer class="bg-gray-900 text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <div class="flex items-center space-x-2 mb-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);">
                    <span class="text-white font-bold">NG</span>
                </div>
                <span class="font-bold text-xl">NepalGhar</span>
            </div>
            <p class="text-gray-400 text-sm">Nepal's most trusted real estate marketplace. Buy, sell, and rent properties across Nepal.</p>
            <div class="flex space-x-3 mt-4">
                <a href="#" class="text-gray-400 hover:text-blue-400"><i class="fab fa-facebook text-xl"></i></a>
                <a href="#" class="text-gray-400 hover:text-sky-400"><i class="fab fa-twitter text-xl"></i></a>
                <a href="#" class="text-gray-400 hover:text-pink-400"><i class="fab fa-instagram text-xl"></i></a>
            </div>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-4 text-red-400">Properties for Sale</h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><a href="{{ route('listings.category', 'apartment-for-sale') }}" class="hover:text-white">Apartment for Sale</a></li>
                <li><a href="{{ route('listings.category', 'house-for-sale') }}" class="hover:text-white">House for Sale</a></li>
                <li><a href="{{ route('listings.category', 'land-for-sale') }}" class="hover:text-white">Land for Sale</a></li>
                <li><a href="{{ route('listings.category', 'commercial-building-for-sale') }}" class="hover:text-white">Commercial Building</a></li>
                <li><a href="{{ route('listings.category', 'business-shop-for-sale') }}" class="hover:text-white">Business & Shop</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-4 text-red-400">Properties for Rent</h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><a href="{{ route('listings.category', 'flat-for-rent') }}" class="hover:text-white">Flat for Rent</a></li>
                <li><a href="{{ route('listings.category', 'house-for-rent') }}" class="hover:text-white">House for Rent</a></li>
                <li><a href="{{ route('listings.category', 'office-for-rent') }}" class="hover:text-white">Office Space</a></li>
                <li><a href="{{ route('listings.category', 'shop-shutter-for-rent') }}" class="hover:text-white">Shop / Shutter</a></li>
                <li><a href="{{ route('listings.category', 'flatmates-paying-guests') }}" class="hover:text-white">Flatmates / PG</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-4 text-red-400">Quick Links</h3>
            <ul class="space-y-2 text-sm text-gray-400">
                <li><a href="{{ route('listings.index') }}" class="hover:text-white">Browse All</a></li>
                @guest
                <li><a href="{{ route('register') }}" class="hover:text-white">Register as Seller</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-white">Login</a></li>
                @endguest
                @auth
                <li><a href="{{ route('profile.show') }}" class="hover:text-white">My Account</a></li>
                @if(Auth::user()->isSeller())
                <li><a href="{{ route('listings.create') }}" class="hover:text-white">Post Ad</a></li>
                @endif
                @endauth
            </ul>
            <div class="mt-6">
                <p class="text-gray-400 text-sm"><i class="fas fa-map-marker-alt mr-2 text-red-400"></i>Kathmandu, Nepal</p>
                <p class="text-gray-400 text-sm mt-1"><i class="fas fa-phone mr-2 text-red-400"></i>+977-01-4567890</p>
                <p class="text-gray-400 text-sm mt-1"><i class="fas fa-envelope mr-2 text-red-400"></i>info@nepalghar.com</p>
            </div>
        </div>
    </div>
    <div class="border-t border-gray-700 py-6 text-center">
        <p class="text-gray-400 text-sm">© {{ date('Y') }} NepalGhar Real Estate Marketplace. All rights reserved.</p>
        <p class="text-gray-500 text-xs mt-1">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="hover:underline text-gray-400">LaraCopilot</a></p>
    </div>
</footer>

<script>
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});
// Unread message badge
async function updateUnreadBadge() {
    try {
        const res = await fetch('/messages/unread-count');
        const data = await res.json();
        const badge = document.querySelector('.unread-badge');
        if (badge) {
            badge.textContent = data.count;
            badge.style.display = data.count > 0 ? 'flex' : 'none';
        }
    } catch(e) {}
}
updateUnreadBadge();
setInterval(updateUnreadBadge, 30000);
</script>
@yield('scripts')
</body>
</html>
