<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        if (!Auth::check()) return redirect()->route('login');
        $user = Auth::user()->load('listings');
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        if (!Auth::check()) return redirect()->route('login');
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        if (!Auth::check()) return redirect()->route('login');
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->bio = $request->bio;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }
}