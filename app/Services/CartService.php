<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart';

    public function items(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function add(int $productId, int $quantity = 1, ?int $variantId = null): void
    {
        $product = Product::active()->findOrFail($productId);
        $variant = $variantId ? ProductVariant::where('product_id', $productId)->where('is_active', true)->find($variantId) : null;
        if (! $variant && $product->variants()->where('is_active', true)->exists()) {
            return;
        }

        // Price ALWAYS from database
        $unitPrice = $variant ? $variant->effectivePrice() : (float) $product->price;

        $key = $productId . '_' . ($variantId ?? 0);
        $cart = $this->items();

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'name' => $product->name(),
                'variant_name' => $variant?->name(),
                'sku' => $variant?->sku ?? $product->sku,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'image' => $product->primaryImage()?->path,
            ];
        }

        // Stock check
        $available = $variant ? $variant->stock : $product->stock;
        if ($product->track_stock && $cart[$key]['quantity'] > $available) {
            $cart[$key]['quantity'] = max(0, $available);
        }

        if ($cart[$key]['quantity'] <= 0) {
            unset($cart[$key]);
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(string $key, int $quantity): void
    {
        $cart = $this->items();
        if (!isset($cart[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $item = $cart[$key];
            $product = Product::active()->find($item['product_id']);
            if ($product?->track_stock) {
                $stock = $item['variant_id']
                    ? (int) ProductVariant::whereKey($item['variant_id'])->value('stock')
                    : $product->stock;
                $quantity = min($quantity, $stock);
            }
            $cart[$key]['quantity'] = $quantity;
            if ($quantity <= 0) {
                unset($cart[$key]);
            }
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(string $key): void
    {
        $cart = $this->items();
        unset($cart[$key]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum(array_column($this->items(), 'quantity'));
    }

    public function subtotal(): float
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += $item['unit_price'] * $item['quantity'];
        }
        return round($total, 3);
    }

    /**
     * Rebuild cart prices from current DB values (security).
     */
    public function refreshPricesFromDatabase(): void
    {
        $cart = $this->items();
        $updated = [];

        foreach ($cart as $key => $item) {
            $product = Product::active()->find($item['product_id']);
            if (!$product) {
                continue; // product no longer available
            }

            $variant = $item['variant_id']
                ? ProductVariant::where('product_id', $product->id)->find($item['variant_id'])
                : null;

            $unitPrice = $variant ? $variant->effectivePrice() : (float) $product->price;

            $updated[$key] = array_merge($item, [
                'unit_price' => $unitPrice,
                'name' => $product->name(),
                'variant_name' => $variant?->name(),
            ]);
        }

        Session::put(self::SESSION_KEY, $updated);
    }
}
