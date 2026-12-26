<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slide;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $cards = fn () => Product::active()->forCards();

        return view('frontend.home.index', [
            'slides' => Slide::where('is_active', true)->orderBy('sort_order')->get(),
            'categories' => Category::active()->withCount(['products' => fn ($q) => $q->active()])->orderBy('sort_order')->get(),
            'brands' => Brand::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(),
            'featured' => $cards()->featured()->latest()->take(8)->get(),
            'sale' => $cards()->whereColumn('compare_price', '>', 'price')->latest()->take(4)->get(),
            'latest' => $cards()->latest('id')->take(8)->get(),
        ]);
    }
}
