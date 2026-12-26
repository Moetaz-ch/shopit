<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Governorate;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private OrderService $orderService
    ) {}

    public function index(): View|RedirectResponse
    {
        $this->cart->refreshPricesFromDatabase();
        $items = $this->cart->items();

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', __('messages.cart_empty'));
        }

        $subtotal = $this->cart->subtotal();
        $governorates = Governorate::where('is_active', true)->orderBy('name_fr')->get();

        return view('frontend.checkout.index', compact('items', 'subtotal', 'governorates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'customer_phone' => preg_replace('/[\s.\-]/', '', (string) $request->customer_phone),
            'phone2' => preg_replace('/[\s.\-]/', '', (string) $request->phone2) ?: null,
        ]);

        $phone = ['regex:/^\+?\d{8,15}$/'];
        $request->validate([
            'first_name' => 'required|string|max:60',
            'last_name' => 'required|string|max:60',
            'customer_phone' => ['required', ...$phone],
            'phone2' => ['nullable', ...$phone],
            'customer_email' => 'nullable|email|max:120',
            'governorate_id' => 'required|exists:governorates,id',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'address' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ], [], [
            'first_name' => __('ui.first_name'),
            'last_name' => __('ui.last_name'),
            'customer_phone' => __('checkout.phone'),
            'phone2' => __('ui.phone2'),
            'governorate_id' => __('checkout.governorate'),
            'city' => __('checkout.city'),
            'address' => __('checkout.address'),
        ]);

        // Rate limiting is applied via route middleware

        try {
            $order = $this->orderService->create($request->only([
                'first_name', 'last_name', 'customer_phone', 'phone2', 'customer_email',
                'governorate_id', 'city', 'postal_code', 'address', 'notes',
            ]));

            $request->session()->push('my_orders', $order->order_number);

            return redirect()
                ->route('order.success', $order->order_number)
                ->with('success', __('messages.order_placed'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success(string $orderNumber): View
    {
        // Only the browser that placed the order may see it (numbers are sequential).
        abort_unless(in_array($orderNumber, session('my_orders', [])), 404);

        $order = \App\Models\Order::where('order_number', $orderNumber)
            ->with('items', 'governorate')
            ->firstOrFail();

        return view('frontend.checkout.success', compact('order'));
    }
}
