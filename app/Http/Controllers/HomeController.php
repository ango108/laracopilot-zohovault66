<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredListings = Listing::with(['category', 'seller', 'primaryImage'])
            ->approved()
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $latestListings = Listing::with(['category', 'seller', 'primaryImage'])
            ->approved()
            ->latest()
            ->take(12)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount(['listings' => fn($q) => $q->where('status', 'approved')])
            ->orderBy('sort_order')
            ->get();

        $stats = [
            'total_listings' => Listing::approved()->count(),
            'total_categories' => Category::where('is_active', true)->count(),
            'sale_listings' => Listing::approved()->whereHas('category', fn($q) => $q->where('type', 'sale'))->count(),
            'rent_listings' => Listing::approved()->whereHas('category', fn($q) => $q->where('type', 'rent'))->count(),
        ];

        return view('home', compact('featuredListings', 'latestListings', 'categories', 'stats'));
    }
}