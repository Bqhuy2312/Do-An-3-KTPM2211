<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $monthlyRevenue = Order::where('status', 'delivered')
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $lowStockProducts = Product::where('stock', '<=', 5)->get();

        $recentReviews = Review::with('product', 'user')
            ->latest()->take(5)->get();

        $dailyRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Order::where('status', 'delivered')
                ->whereDate('created_at', $date)
                ->sum('total');
            $dailyRevenue['labels'][] = $date->format('d-m');
            $dailyRevenue['data'][] = $revenue;
        }

        $latestOrders = Order::with('user', 'items.product')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'monthlyRevenue',
            'lowStockProducts',
            'recentReviews',
            'dailyRevenue',
            'latestOrders'
        ));
    }
}