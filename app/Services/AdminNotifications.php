<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Review;

class AdminNotifications
{
    public static function get(): array
    {
        $orders = Order::whereNull('seen_at');
        $reviews = Review::whereNull('seen_at');
        $items = collect()
            ->concat((clone $orders)->latest()->take(8)->get()->map(fn ($o) => [
                'title' => __('ui.new_order').' '.$o->order_number,
                'text' => $o->customer_name.' · '.number_format($o->total, 3).' د.ت',
                'url' => route('admin.orders.show', $o), 'at' => $o->created_at->timestamp,
            ]))
            ->concat((clone $reviews)->with('product')->latest()->take(8)->get()->map(fn ($r) => [
                'title' => __('ui.new_review').' '.str_repeat('★', $r->rating),
                'text' => $r->name.' · '.$r->product?->name(),
                'url' => route('admin.reviews.index'), 'at' => $r->created_at->timestamp,
            ]))
            ->sortByDesc('at')->take(8)->values();

        return ['count' => $orders->count() + $reviews->count(), 'items' => $items->all()];
    }
}
