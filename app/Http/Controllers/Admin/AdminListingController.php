<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminListingController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) return redirect()->route('admin.login');
        return null;
    }

    public function index(Request $request)
    {
        if ($r = $this->checkAdmin()) return $r;

        $query = Listing::with(['seller', 'category']);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('q')) $query->where('title', 'like', '%' . $request->q . '%');

        $listings = $query->latest()->paginate(20)->withQueryString();
        return view('admin.listings.index', compact('listings'));
    }

    public function approve($id)
    {
        if ($r = $this->checkAdmin()) return $r;
        Listing::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Listing approved and now live.');
    }

    public function reject($id)
    {
        if ($r = $this->checkAdmin()) return $r;
        Listing::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Listing has been rejected.');
    }

    public function destroy($id)
    {
        if ($r = $this->checkAdmin()) return $r;
        Listing::findOrFail($id)->delete();
        return back()->with('success', 'Listing permanently deleted.');
    }
}