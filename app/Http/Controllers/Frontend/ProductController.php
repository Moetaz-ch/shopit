<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $f = $request->validate([
            'q' => 'nullable|string|max:100', 'category' => 'nullable|string', 'brand' => 'nullable|string',
            'min' => 'nullable|numeric|min:0', 'max' => 'nullable|numeric|min:0',
            'stock' => 'nullable|boolean', 'sale' => 'nullable|boolean',
            'sort' => 'nullable|in:new,price_asc,price_desc,rating',
        ]);
        $query = Product::active()->forCards()
            ->when($f['category'] ?? null, fn ($q, $v) => $q->whereHas('category', fn ($c) => $c->where('slug', $v)))
            ->when($f['brand'] ?? null, fn ($q, $v) => $q->whereHas('brand', fn ($b) => $b->where('slug', $v)))
            ->when(isset($f['min']), fn ($q) => $q->where('price', '>=', $f['min']))
            ->when(isset($f['max']), fn ($q) => $q->where('price', '<=', $f['max']))
            ->when($f['stock'] ?? false, fn ($q) => $q->where(fn ($s) => $s->where('track_stock', false)->orWhere('stock', '>', 0)))
            ->when($f['sale'] ?? false, fn ($q) => $q->whereColumn('compare_price', '>', 'price'))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($b) => $b
                ->where('name_ar', 'like', "%$v%")->orWhere('name_fr', 'like', "%$v%")
                ->orWhere('name_en', 'like', "%$v%")->orWhere('sku', 'like', "%$v%")));

        match ($f['sort'] ?? 'new') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating'),
            default => $query->orderBy('sort_order')->orderByDesc('id'),
        };

        return view('frontend.product.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::active()->orderBy('sort_order')->get(),
            'brands' => Brand::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::active()->forCards()
            ->with(['variants' => fn ($q) => $q->where('is_active', true),
                'reviews' => fn ($q) => $q->where('is_approved', true)->latest()])
            ->where('slug', $slug)
            ->firstOrFail();

        // Same category or brand first, then fill with other products.
        $related = Product::active()->forCards()
            ->where('id', '!=', $product->id)
            ->where(fn ($q) => $q->where('category_id', $product->category_id)
                ->when($product->brand_id, fn ($b) => $b->orWhere('brand_id', $product->brand_id)))
            ->take(4)->get();

        if ($related->count() < 8) {
            $related = $related->concat(Product::active()->forCards()
                ->whereNotIn('id', $related->pluck('id')->push($product->id))
                ->latest('id')->take(8 - $related->count())->get());
        }

        return view('frontend.product.show', compact('product', 'related'));
    }

    public function review(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [], ['name' => __('ui.name'), 'rating' => __('ui.rating')]);
        $product->reviews()->create($data);

        return back()->with('success', __('ui.review_sent'));
    }
}
