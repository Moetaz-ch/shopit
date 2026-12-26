<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request): View
    {
        $query = Product::forCards()->withSum(['orderItems as sold' => fn ($q) => $q->whereHas('order',
            fn ($o) => $o->whereNotIn('status', \App\Models\Order::CLOSED))], 'quantity');

        if ($request->filled('q')) {
            $q = '%' . $request->q . '%';
            $query->where(function ($b) use ($q) {
                $b->where('name_fr', 'like', $q)
                  ->orWhere('name_ar', 'like', $q)
                  ->orWhere('sku', 'like', $q);
            });
        }

        $products = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.form', ['product' => new Product(), 'categories' => $categories, 'brands' => Brand::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        unset($data['images']);
        $data['sort_order'] ??= 0;
        $product = Product::create($data);

        $this->handleImages($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', __('ui.saved'));
    }

    public function edit(Product $product): View
    {
        $product->load('images', 'variants');
        $categories = Category::orderBy('sort_order')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);
        unset($data['images']);
        $data['slug'] = ($data['slug'] ?? null) ?: $product->slug;
        $data['sort_order'] ??= 0;
        $product->update($data);

        $this->handleImages($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', __('ui.saved'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return back()->with('success', __('ui.deleted'));
    }

    private function validateProduct(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_fr' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $id,
            'description_ar' => 'nullable|string',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'short_description_ar' => 'nullable|string|max:500',
            'short_description_fr' => 'nullable|string|max:500',
            'short_description_en' => 'nullable|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $id,
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]) + [
            'track_stock' => $request->boolean('track_stock'),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function handleImages(Request $request, Product $product): void
    {
        foreach ($product->images()->whereIn('id', (array) $request->input('remove_images'))->get() as $image) {
            $this->images->delete($image->path);
            $image->delete();
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $path = $this->images->store($file, 'products');
                $product->images()->create([
                    'path' => $path,
                    'is_primary' => $product->images()->count() === 0 && $i === 0,
                    'sort_order' => $product->images()->count() + $i,
                ]);
            }
        }
    }
}
