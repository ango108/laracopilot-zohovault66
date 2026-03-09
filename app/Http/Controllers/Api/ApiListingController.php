<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['category', 'seller:id,name', 'primaryImage'])->approved();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($sub) => $sub->where('title', 'like', "%$q%")->orWhere('location', 'like', "%$q%"));
        }
        if ($request->filled('category')) $query->whereHas('category', fn($s) => $s->where('slug', $request->category));
        if ($request->filled('district')) $query->where('district', $request->district);
        if ($request->filled('min_price')) $query->where('price', '>=', $request->min_price);
        if ($request->filled('max_price')) $query->where('price', '<=', $request->max_price);

        return response()->json($query->latest()->paginate(20));
    }

    public function show($slug)
    {
        $listing = Listing::with(['category', 'seller:id,name,phone', 'images'])->where('slug', $slug)->approved()->firstOrFail();
        return response()->json($listing);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user->isBuyer()) return response()->json(['message' => 'Only sellers can post listings'], 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string',
            'district' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $slug = Str::slug($request->title) . '-' . time();
        $listing = Listing::create(array_merge($request->only(['title', 'description', 'price', 'location', 'district', 'category_id']), [
            'slug' => $slug, 'seller_id' => $user->id, 'status' => 'pending',
        ]));

        return response()->json($listing, 201);
    }

    public function update(Request $request, $id)
    {
        $listing = Listing::findOrFail($id);
        if ($listing->seller_id !== $request->user()->id) return response()->json(['message' => 'Unauthorized'], 403);
        $listing->update($request->only(['title', 'description', 'price', 'location', 'district']));
        return response()->json($listing);
    }

    public function destroy(Request $request, $id)
    {
        $listing = Listing::findOrFail($id);
        if ($listing->seller_id !== $request->user()->id) return response()->json(['message' => 'Unauthorized'], 403);
        $listing->delete();
        return response()->json(['message' => 'Deleted']);
    }
}