<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) return redirect()->route('admin.login');
        return null;
    }

    public function index(Request $request)
    {
        if ($r = $this->checkAdmin()) return $r;
        $query = User::query();
        if ($request->filled('role')) $query->where('role', $request->role);
        if ($request->filled('q')) $query->where(fn($sub) => $sub->where('name', 'like', '%' . $request->q . '%')->orWhere('email', 'like', '%' . $request->q . '%'));
        $users = $query->latest()->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus($id)
    {
        if ($r = $this->checkAdmin()) return $r;
        $user = User::findOrFail($id);
        if ($user->isAdmin()) return back()->withErrors(['error' => 'Cannot deactivate admin account.']);
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated.');
    }

    public function changeRole(Request $request, $id)
    {
        if ($r = $this->checkAdmin()) return $r;
        $request->validate(['role' => 'required|in:buyer,seller']);
        $user = User::findOrFail($id);
        if ($user->isAdmin()) return back()->withErrors(['error' => 'Cannot change admin role.']);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'User role updated to ' . $request->role . '.');
    }
}