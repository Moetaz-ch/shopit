<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function index(): View
    {
        return view('frontend.order.track');
    }

    public function search(Request $request): View
    {
        $request->validate([
            'order_number' => 'required|string|max:30',
            'phone' => 'required|string|max:30',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->whereRaw("REPLACE(customer_phone, ' ', '') = ?", [preg_replace('/[\s.\-]/', '', $request->phone)])
            ->with('items', 'governorate')
            ->first();

        return view('frontend.order.track', [
            'order' => $order,
            'searched' => true,
        ]);
    }
}
