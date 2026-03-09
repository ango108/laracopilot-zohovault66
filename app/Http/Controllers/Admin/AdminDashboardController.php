<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\User;
use App\Models\Category;
use App\Models\Message;
use App\Models\Bid;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) return redirect()->route('admin.login');

        $stats = [
            'total_listings' => Listing::count(),
            'pending_listings' => Listing::where('status', 'pending')->count(),
            'approved_listings' => Listing::where('status', 'approved')->count(),
            'total_users' => User::count(),
            'sellers' => User::where('role', 'seller')->count(),
            'buyers' => User::where('role', 'buyer')->count(),
            'total_categories' => Category::count(),
            'total_messages' => Message::count(),
            'total_bids' => Bid::count(),
            'pending_bids' => Bid::where('status', 'pending')->count(),
        ];

        $pendingListings = Listing::with(['seller', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::latest()->take(5)->get();

        $recentListings = Listing::with(['seller', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingListings', 'recentUsers', 'recentListings'));
    }
}