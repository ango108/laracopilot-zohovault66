<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) return redirect()->route('admin.login');
        return null;
    }

    public function index()
    {
        if ($r = $this->checkAdmin()) return $r;
        $categories = Category::withCount('listings')->orderBy('sort_order')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        if ($r = $this->checkAdmin()) return $r;
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        if ($r = $this->checkAdmin()) return $r;
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:sale,rent,commercial',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:10',
        ]);
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon,
            'is_active' => true,
        ]);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit($id)
    {
        if ($r = $this->checkAdmin()) return $r;
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        if ($r = $this->checkAdmin()) return $r;
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:sale,rent,commercial',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:10',
        ]);
        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon,
            'is_active' => $request->boolean('is_active', true),
        ]);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy($id)
    {
        if ($r = $this->checkAdmin()) return $r;
        Category::findOrFail($id)->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }
}