<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled', 'returned'])
            ->sum('total');

        $pendingOrders = Order::where('status', 'pending')->count();
        $lowStock = Product::where('track_stock', true)
            ->where('stock', '<=', 5)
            ->where('is_active', true)
            ->count();

        $recentOrders = Order::with('items', 'governorate')->latest()->take(8)->get();
        $monthRevenue = Order::where('created_at', '>=', now()->startOfMonth())
            ->whereNotIn('status', Order::CLOSED)->sum('total');
        $lowStockProducts = Product::with('images')->where('track_stock', true)
            ->where('is_active', true)->where('stock', '<=', 5)->orderBy('stock')->take(8)->get();

        $salesByDay = Order::where('created_at', '>=', now()->subDays(14))
            ->whereNotIn('status', ['cancelled', 'returned'])
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('admin.dashboard.index', compact(
            'todayOrders', 'todayRevenue', 'pendingOrders', 'lowStock',
            'recentOrders', 'salesByDay', 'monthRevenue', 'lowStockProducts'
        ));
    }
}
