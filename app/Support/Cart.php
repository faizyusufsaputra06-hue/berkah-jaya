<?php

namespace App\Support;

use App\Models\Product;

/**
 * Pengelola keranjang belanja berbasis Session Laravel.
 */
class Cart
{
    private const SESSION_KEY = 'cart';

    /** @return array<int, int> */
    public static function raw(): array
    {
        $cart = session(self::SESSION_KEY, []);

        return is_array($cart) ? $cart : [];
    }

    public static function totalQty(): int
    {
        return array_sum(array_map('intval', self::raw()));
    }

    public static function put(int $productId, int $qty): void
    {
        $cart = self::raw();

        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
        }

        session([self::SESSION_KEY => $cart]);
    }

    public static function remove(int $productId): void
    {
        $cart = self::raw();
        unset($cart[$productId]);
        session([self::SESSION_KEY => $cart]);
    }

    public static function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Resolusi item keranjang terhadap data produk dan stok terbaru.
     *
     * @return array{items: array<int, array{product: Product, qty: int, subtotal: float}>, total: float, adjusted: bool}
     */
    public static function resolve(): array
    {
        $raw = self::raw();

        if ($raw === []) {
            return ['items' => [], 'total' => 0.0, 'adjusted' => false];
        }

        $products = Product::whereIn('id', array_keys($raw))->get()->keyBy('id');
        $items = [];
        $total = 0.0;
        $cleaned = [];
        $adjusted = false;

        foreach ($raw as $productId => $qty) {
            $product = $products->get((int) $productId);
            $qty = (int) $qty;

            if (! $product || $product->stok <= 0 || $qty <= 0) {
                $adjusted = true;
                continue;
            }

            if ($qty > $product->stok) {
                $qty = $product->stok;
                $adjusted = true;
            }

            $subtotal = (float) $product->harga * $qty;
            $items[] = [
                'product'  => $product,
                'qty'      => $qty,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
            $cleaned[$product->id] = $qty;
        }

        if ($adjusted) {
            session([self::SESSION_KEY => $cleaned]);
        }

        return [
            'items'    => $items,
            'total'    => $total,
            'adjusted' => $adjusted,
        ];
    }
}
