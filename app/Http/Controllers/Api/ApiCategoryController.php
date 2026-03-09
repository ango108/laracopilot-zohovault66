<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;

class ApiCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['listings' => fn($q) => $q->where('status', 'approved')])
            ->orderBy('sort_order')
            ->get();
        return response()->json($categories);
    }

    public function listings($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $listings = Listing::with(['seller:id,name', 'primaryImage'])
            ->approved()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(20);
        return response()->json(['category' => $category, 'listings' => $listings]);
    }
}