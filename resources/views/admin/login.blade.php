<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | NepalGhar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-900">
<div class="max-w-md w-full mx-4">
    <div class="text-center mb-8">
        <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);">
            <span class="text-white font-bold text-2xl">NG</span>
        </div>
        <h1 class="text-3xl font-extrabold text-white">NepalGhar Admin</h1>
        <p class="text-gray-400 mt-1">Sign in to manage the marketplace</p>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl p-8">
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form action="/admin/login" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Admin Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@nepalestate.com') }}"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-400" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" value="admin123"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-400" required>
            </div>
            <button type="submit" class="w-full text-white font-bold py-3 rounded-lg transition-colors" style="background: linear-gradient(135deg, #1e3a5f, #c0392b);">
                <i class="fas fa-lock mr-2"></i>Sign In to Admin Panel
            </button>
        </form>

        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-sm font-bold text-yellow-800 mb-2"><i class="fas fa-key mr-1"></i>Admin Credentials:</p>
            <p class="text-sm text-yellow-700"><strong>Email:</strong> admin@nepalestate.com</p>
            <p class="text-sm text-yellow-700"><strong>Password:</strong> admin123</p>
        </div>

        <p class="text-center text-sm text-gray-500 mt-4">
            <a href="{{ route('home') }}" class="text-red-600 hover:underline"><i class="fas fa-arrow-left mr-1"></i>Back to Website</a>
        </p>
    </div>
</div>
</body>
</html>
