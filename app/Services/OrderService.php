<?php

namespace App\Services;

use App\Models\Governorate;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public function __construct(
        private CartService $cart
    ) {}

    /**
     * Create order. All prices are re-fetched from DB.
     */
    public function create(array $data): Order
    {
        $this->cart->refreshPricesFromDatabase();
        $items = $this->cart->items();

        if (empty($items)) {
            throw new \RuntimeException(__('ui.panier_empty'));
        }

        return DB::transaction(function () use ($data, $items) {
            $subtotal = 0;
            $orderItemsData = [];

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                if (!$product || !$product->is_active) {
                    throw new \RuntimeException(__('ui.unavailable', ['name' => $item['name'] ?? '']));
                }

                $variant = null;
                if ($item['variant_id']) {
                    $variant = ProductVariant::lockForUpdate()
                        ->where('product_id', $product->id)
                        ->find($item['variant_id']);
                }

                $unitPrice = $variant ? $variant->effectivePrice() : (float) $product->price;
                $qty = (int) $item['quantity'];

                // Stock check
                if ($product->track_stock) {
                    $available = $variant ? $variant->stock : $product->stock;
                    if ($qty > $available) {
                        throw new \RuntimeException(
                            __('ui.stock_error', ['name' => $product->name()])
                        );
                    }

                    // Decrement stock
                    if ($variant) {
                        $variant->decrement('stock', $qty);
                    } else {
                        $product->decrement('stock', $qty);
                    }
                }

                $lineTotal = round($unitPrice * $qty, 3);
                $subtotal += $lineTotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name(),
                    'variant_name' => $variant?->name(),
                    'sku' => $variant?->sku ?? $product->sku,
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $governorate = Governorate::find($data['governorate_id']);
            $deliveryFee = $governorate ? (float) $governorate->delivery_fee : 0;

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => trim($data['first_name'].' '.$data['last_name']),
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone2' => $data['phone2'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'governorate_id' => $data['governorate_id'] ?? null,
                'city' => $data['city'] ?? null,
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
                'subtotal' => round($subtotal, 3),
                'delivery_fee' => $deliveryFee,
                'total' => round($subtotal + $deliveryFee, 3),
                'payment_method' => 'cod',
                'status' => 'pending',
                'ip_address' => request()->ip(),
            ]);

            foreach ($orderItemsData as $row) {
                $order->items()->create($row);
            }

            $this->cart->clear();

            Log::info('Order created', ['order_number' => $order->order_number]);

            return $order->load('items', 'governorate');
        });
    }
}
