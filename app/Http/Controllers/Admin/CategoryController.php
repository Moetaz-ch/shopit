<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::with('parent')->withCount('products')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_fr' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $base = Str::slug($data['name_fr']) ?: 'category';
        $data['slug'] = Category::where('slug', $base)->exists() ? $base.'-'.Str::lower(Str::random(4)) : $base;
        $data['sort_order'] ??= 0;
        $data['is_active'] = $request->boolean('is_active', true);

        Category::create($data);

        return back()->with('success', __('ui.saved'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_fr' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] ??= 0;
        $category->update($data);

        return back()->with('success', __('ui.saved'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        return back()->with('success', __('ui.deleted'));
    }
}
