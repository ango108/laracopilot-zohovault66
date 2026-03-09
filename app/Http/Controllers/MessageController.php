<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function inbox()
    {
        if (!Auth::check()) return redirect()->route('login');

        $userId = Auth::id();
        $conversations = Message::where(fn($q) => $q->where('sender_id', $userId)->orWhere('receiver_id', $userId))
            ->with(['sender', 'receiver', 'listing'])
            ->latest()
            ->get()
            ->groupBy(fn($msg) => $msg->sender_id === $userId ? $msg->receiver_id : $msg->sender_id)
            ->map(fn($msgs) => $msgs->first());

        $unreadCount = Message::where('receiver_id', $userId)->where('is_read', false)->count();

        return view('messages.inbox', compact('conversations', 'unreadCount'));
    }

    public function conversation($userId)
    {
        if (!Auth::check()) return redirect()->route('login');

        $authId = Auth::id();
        $otherUser = User::findOrFail($userId);

        $messages = Message::where(fn($q) =>
            $q->where(fn($sub) => $sub->where('sender_id', $authId)->where('receiver_id', $userId))
              ->orWhere(fn($sub) => $sub->where('sender_id', $userId)->where('receiver_id', $authId))
        )->with(['sender', 'listing'])->orderBy('created_at')->get();

        Message::where('sender_id', $userId)->where('receiver_id', $authId)->where('is_read', false)->update(['is_read' => true]);

        return view('messages.conversation', compact('messages', 'otherUser'));
    }

    public function send(Request $request)
    {
        if (!Auth::check()) return redirect()->route('login');

        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body' => 'required|string|max:2000',
            'listing_id' => 'nullable|exists:listings,id',
        ]);

        if ($request->receiver_id == Auth::id()) {
            return back()->withErrors(['body' => 'You cannot message yourself.']);
        }

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'listing_id' => $request->listing_id,
            'body' => $request->body,
        ]);

        return redirect()->route('messages.conversation', $request->receiver_id)->with('success', 'Message sent!');
    }

    public function unreadCount()
    {
        if (!Auth::check()) return response()->json(['count' => 0]);
        $count = Message::where('receiver_id', Auth::id())->where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }
}