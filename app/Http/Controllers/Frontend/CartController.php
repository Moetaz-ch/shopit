<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(): View
    {
        $this->cart->refreshPricesFromDatabase();
        $items = $this->cart->items();
        $subtotal = $this->cart->subtotal();

        return view('frontend.cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:99',
            'variant_id' => 'nullable|integer|exists:product_variants,id',
        ]);

        $this->cart->add(
            (int) $request->product_id,
            (int) ($request->quantity ?? 1),
            $request->variant_id ? (int) $request->variant_id : null
        );

        return back()->with('success', __('messages.added_to_cart'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'key' => 'required|string',
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $this->cart->update($request->key, (int) $request->quantity);

        return back()->with('success', __('messages.cart_updated'));
    }

    public function remove(Request $request): RedirectResponse
    {
        $request->validate(['key' => 'required|string']);
        $this->cart->remove($request->key);

        return back()->with('success', __('messages.item_removed'));
    }
}
