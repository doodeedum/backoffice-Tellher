<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderApiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'payment_method' => 'nullable|string|max:255',

            'recipient' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',

            'discount' => 'nullable|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'privacy_packaging' => 'nullable|boolean',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {

            $subtotal = 0;
            $orderItems = [];

            foreach ($validated['items'] as $item) {

                $product = DB::table('products')
                    ->where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    return response()->json([
                        'message' => 'Produk tidak ditemukan.'
                    ], 404);
                }

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'message' => 'Stok produk ' . $product->name
                            . ' tidak mencukupi.'
                    ], 422);
                }

                $price = (float) $product->price;
                $quantity = (int) $item['quantity'];
                $itemSubtotal = $price * $quantity;

                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $discount = (float) ($validated['discount'] ?? 0);
            $shipping = (float) ($validated['shipping'] ?? 0);

            if ($discount > $subtotal) {
                return response()->json([
                    'message' => 'Diskon tidak valid.'
                ], 422);
            }

            $totalPrice = $subtotal - $discount + $shipping;

            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $validated['user_id'],
                'total_price' => $totalPrice,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'] ?? null,

                'recipient' => $validated['recipient'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'discount' => $discount,
                'shipping' => $shipping,
                'privacy_packaging' => $validated['privacy_packaging'] ?? true,

                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($orderItems as $item) {

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('products')
                    ->where('id', $item['product_id'])
                    ->decrement('stock', $item['quantity']);
            }

            $order = DB::table('orders')
                ->where('id', $orderId)
                ->first();

            $details = DB::table('order_items')
                ->where('order_id', $orderId)
                ->get();

            return response()->json([
                'message' => 'Pesanan berhasil dibuat.',
                'data' => [
                    'order' => $order,
                    'items' => $details,
                ]
            ], 201);
        });
    }

    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $orders = DB::table('orders')
            ->where('user_id', $request->user_id)
            ->orderByDesc('created_at')
            ->get();

        foreach ($orders as $order) {
            $order->items = DB::table('order_items')
                ->where('order_id', $order->id)
                ->get();
        }

        return response()->json([
            'message' => 'Data pesanan berhasil diambil.',
            'data' => $orders,
        ]);
    }
}
