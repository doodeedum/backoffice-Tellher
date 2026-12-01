<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil akun pengguna aplikasi saja
        $query = DB::table('users')
            ->where('role', 'user');

        // Fitur pencarian nama dan email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Data pengguna ditampilkan 10 per halaman
        $users = $query
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Total pengguna aplikasi
        $totalUsers = DB::table('users')
            ->where('role', 'user')
            ->count();

        // Pengguna yang terdaftar bulan ini
        $newUsersThisMonth = DB::table('users')
            ->where('role', 'user')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'newUsersThisMonth'
        ));
    }

    // Detail riwayat pembelian pengguna
    public function purchases($id)
    {
        // Memastikan pengguna merupakan akun aplikasi
        $user = DB::table('users')
            ->where('id', $id)
            ->where('role', 'user')
            ->first();

        if (!$user) {
            abort(404);
        }

        // Mengambil seluruh pesanan pengguna
        $orders = DB::table('orders')
            ->where('user_id', $id)
            ->orderByDesc('id')
            ->get();

        // Mengambil rincian produk dari setiap pesanan
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')
                ->where('order_id', $order->id)
                ->get();
        }

        // Statistik pembelian
        $totalTransactions = $orders->count();

        $totalSpent = $orders->sum('total_price');

        return view('admin.users.purchases', compact(
            'user',
            'orders',
            'totalTransactions',
            'totalSpent'
        ));
    }
}
