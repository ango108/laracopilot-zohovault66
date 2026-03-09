<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function placeBid(Request $request, $id)
    {
        if (!Auth::check()) return redirect()->route('login');

        $listing = Listing::findOrFail($id);

        if (!$listing->bidding_enabled) abort(403, 'Bidding is not enabled for this listing.');
        if ($listing->seller_id === Auth::id()) return back()->withErrors(['amount' => 'You cannot bid on your own listing.']);

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'message' => 'nullable|string|max:500',
        ]);

        Bid::create([
            'listing_id' => $listing->id,
            'buyer_id' => Auth::id(),
            'amount' => $request->amount,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your bid has been submitted! The seller will review it shortly.');
    }

    public function listBids($id)
    {
        if (!Auth::check()) return redirect()->route('login');
        $listing = Listing::with(['bids.buyer'])->findOrFail($id);
        if ($listing->seller_id !== Auth::id() && !Auth::user()->isAdmin()) abort(403);
        return view('bids.list', compact('listing'));
    }

    public function respond(Request $request, $id)
    {
        if (!Auth::check()) return redirect()->route('login');

        $bid = Bid::with('listing')->findOrFail($id);
        if ($bid->listing->seller_id !== Auth::id()) abort(403);

        $request->validate([
            'status' => 'required|in:accepted,rejected,countered',
            'seller_note' => 'nullable|string|max:500',
            'counter_amount' => 'required_if:status,countered|nullable|numeric|min:1',
        ]);

        $bid->update([
            'status' => $request->status,
            'seller_note' => $request->seller_note,
            'counter_amount' => $request->counter_amount,
        ]);

        return back()->with('success', 'Response sent to buyer.');
    }

    public function myBids()
    {
        if (!Auth::check()) return redirect()->route('login');
        $bids = Bid::with(['listing.primaryImage', 'listing.category'])
            ->where('buyer_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('bids.mine', compact('bids'));
    }
}