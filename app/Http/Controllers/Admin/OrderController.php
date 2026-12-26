<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('items', 'governorate');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = '%' . $request->q . '%';
            $query->where(function ($b) use ($q) {
                $b->where('order_number', 'like', $q)
                  ->orWhere('customer_name', 'like', $q)
                  ->orWhere('customer_phone', 'like', $q)
                  ->orWhere('phone2', 'like', $q);
            });
        }

        $orders = $query->latest()->paginate(25)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load('items.product', 'governorate');
        if (! $order->seen_at) {
            $order->forceFill(['seen_at' => now()])->save();
        }

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,returned',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        // Cancelled/returned goods go back to stock; reopening takes them again.
        $wasClosed = in_array($order->status, Order::CLOSED);
        $willClose = in_array($request->status, Order::CLOSED);
        if ($wasClosed !== $willClose) {
            foreach ($order->items()->with('product', 'variant')->get() as $item) {
                $target = $item->variant ?? $item->product;
                if (! $target || ! $item->product?->track_stock) {
                    continue;
                }
                $willClose
                    ? $target->increment('stock', $item->quantity)
                    : $target->decrement('stock', min($item->quantity, $target->stock));
            }
        }

        $order->status = $request->status;
        if ($request->filled('admin_notes')) {
            $order->admin_notes = $request->admin_notes;
        }

        match ($request->status) {
            'confirmed' => $order->confirmed_at = $order->confirmed_at ?? now(),
            'shipped' => $order->shipped_at = $order->shipped_at ?? now(),
            'delivered' => $order->delivered_at = $order->delivered_at ?? now(),
            'cancelled' => $order->cancelled_at = $order->cancelled_at ?? now(),
            default => null,
        };

        $order->save();

        return back()->with('success', __('ui.saved'));
    }
}
