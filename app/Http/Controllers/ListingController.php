<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Category;
use App\Models\ListingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['category', 'seller', 'primaryImage'])->approved();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($sub) => $sub->where('title', 'like', "%$q%")
                ->orWhere('description', 'like', "%$q%")
                ->orWhere('location', 'like', "%$q%"));
        }
        if ($request->filled('category')) {
            $query->whereHas('category', fn($sub) => $sub->where('slug', $request->category));
        }
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('type')) {
            $query->whereHas('category', fn($sub) => $sub->where('type', $request->type));
        }
        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        $sortBy = $request->get('sort', 'latest');
        match ($sortBy) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->latest(),
        };

        $listings = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $districts = Listing::approved()->distinct()->pluck('district')->filter()->sort()->values();

        return view('listings.index', compact('listings', 'categories', 'districts'));
    }

    public function show($slug)
    {
        $listing = Listing::with(['category', 'seller', 'images', 'bids.buyer'])
            ->where('slug', $slug)
            ->firstOrFail();

        if ($listing->status !== 'approved' && (!Auth::check() || (Auth::id() !== $listing->seller_id && !Auth::user()->isAdmin()))) {
            abort(404);
        }

        $listing->increment('views_count');

        $related = Listing::with(['primaryImage'])
            ->approved()
            ->where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->take(4)
            ->get();

        return view('listings.show', compact('listing', 'related'));
    }

    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $listings = Listing::with(['seller', 'primaryImage'])
            ->approved()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);
        return view('listings.category', compact('category', 'listings'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function myListings()
    {
        if (!Auth::check()) return redirect()->route('login');
        $listings = Listing::with(['category', 'primaryImage'])
            ->where('seller_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('listings.mine', compact('listings'));
    }

    public function create()
    {
        if (!Auth::check() || Auth::user()->isBuyer()) {
            return redirect()->route('login')->with('error', 'Only sellers can post listings.');
        }
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('listings.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->isBuyer()) return redirect()->route('login');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'district' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'bedrooms' => 'nullable|integer|min:0|max:20',
            'bathrooms' => 'nullable|integer|min:0|max:10',
            'area_sq_ft' => 'nullable|numeric|min:0',
            'is_negotiable' => 'nullable|boolean',
            'bidding_enabled' => 'nullable|boolean',
            'contact_name' => 'required|string|max:100',
            'contact_phone' => 'required|string|max:15',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $slug = Str::slug($validated['title']) . '-' . time();
        $listing = Listing::create(array_merge($validated, [
            'seller_id' => Auth::id(),
            'slug' => $slug,
            'status' => 'pending',
            'is_negotiable' => $request->boolean('is_negotiable'),
            'bidding_enabled' => $request->boolean('bidding_enabled'),
        ]));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('listings', 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $path,
                    'is_primary' => $i === 0,
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('listings.mine')->with('success', 'Listing submitted for approval. You will be notified once approved.');
    }

    public function edit($id)
    {
        if (!Auth::check()) return redirect()->route('login');
        $listing = Listing::findOrFail($id);
        if ($listing->seller_id !== Auth::id() && !Auth::user()->isAdmin()) abort(403);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('listings.edit', compact('listing', 'categories'));
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) return redirect()->route('login');
        $listing = Listing::findOrFail($id);
        if ($listing->seller_id !== Auth::id() && !Auth::user()->isAdmin()) abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'district' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'area_sq_ft' => 'nullable|numeric',
            'contact_name' => 'required|string|max:100',
            'contact_phone' => 'required|string|max:15',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $listing->update(array_merge($validated, [
            'is_negotiable' => $request->boolean('is_negotiable'),
            'bidding_enabled' => $request->boolean('bidding_enabled'),
            'status' => 'pending',
        ]));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('listings', 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $path,
                    'is_primary' => $listing->images()->count() === 0 && $i === 0,
                    'sort_order' => $listing->images()->count() + $i,
                ]);
            }
        }

        return redirect()->route('listings.mine')->with('success', 'Listing updated and re-submitted for approval.');
    }

    public function destroy($id)
    {
        if (!Auth::check()) return redirect()->route('login');
        $listing = Listing::findOrFail($id);
        if ($listing->seller_id !== Auth::id() && !Auth::user()->isAdmin()) abort(403);
        foreach ($listing->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $listing->delete();
        return redirect()->route('listings.mine')->with('success', 'Listing deleted successfully.');
    }
}