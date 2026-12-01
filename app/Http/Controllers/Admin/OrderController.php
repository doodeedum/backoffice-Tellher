<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orderStatusCounts = DB::table('orders')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $totalOrders = DB::table('orders')->count();

        $totalOrderValue = DB::table('orders')
            ->sum('total_price');

        $orders = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'orders.id',
                'users.name as customer_name',
                'orders.total_price',
                'orders.status',
                'orders.created_at'
            )
            ->orderByDesc('orders.id')
            ->get();

        return view('admin.orders.index', compact(
            'orderStatusCounts',
            'totalOrders',
            'totalOrderValue',
            'orders'
        ));
    }

    // Form tambah pesanan manual
    public function create()
    {
        $users = DB::table('users')
            ->orderBy('name')
            ->get();

        $products = DB::table('products')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('admin.orders.create', compact(
            'users',
            'products'
        ));
    }

    // Simpan pesanan manual
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'recipient' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'payment_method' => 'nullable|string|max:255',
            'shipping' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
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
                    throw new \Exception('Produk tidak ditemukan.');
                }

                if ($product->stock < $item['quantity']) {
                    throw new \Exception(
                        'Stok ' . $product->name . ' tidak mencukupi.'
                    );
                }

                $quantity = (int) $item['quantity'];
                $price = (float) $product->price;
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
                throw new \Exception('Diskon tidak valid.');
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

            return redirect()
                ->route('admin.orders.index')
                ->with('success', 'Pesanan berhasil dibuat dan stok telah diperbarui.');
        });
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order = DB::table('orders')
            ->where('id', $id)
            ->first();

        if (!$order) {
            abort(404);
        }

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
