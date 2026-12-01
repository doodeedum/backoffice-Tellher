<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = DB::table('users')->count();
        $totalProducts = DB::table('products')->count();
        $totalOrders = DB::table('orders')->count();

        $totalArticles = Schema::hasTable('education_articles')
            ? DB::table('education_articles')->count()
            : 0;

        $totalOrderValue = DB::table('orders')->sum('total_price') ?? 0;

        $orderStatusCounts = DB::table('orders')
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->get();

        $latestOrders = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'orders.id',
                'users.name as customer_name',
                'orders.total_price',
                'orders.status',
                'orders.created_at'
            )
            ->orderByDesc('orders.created_at')
            ->limit(5)
            ->get();

        // Diagram penjualan bulanan tahun ini
        $monthlySales = DB::table('orders')
            ->select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('SUM(total_price) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('bulan')
            ->get();

        // Data stok produk
        $stockProducts = DB::table('products')
            ->select('name', 'stock')
            ->orderBy('stock')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'totalArticles',
            'totalOrderValue',
            'orderStatusCounts',
            'latestOrders',
            'monthlySales',
            'stockProducts'
        ));
    }
}
