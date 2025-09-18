<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class ReportController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalSold = OrderItem::whereHas('order', function ($query) {
            $query->where('status', 'delivered');
            })->sum('quantity');
                    
        $topSelling = OrderItem::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->whereHas('order', function($query) {
                $query->where('status', 'delivered');
            })
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->product->name ?? null,
                    'sold_count' => $item->total_sold,
                    'price' => $item->product->price ?? 0,
                ];
            })->toArray();

        $dailyRevenue = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Order::where('status', 'delivered')
                ->whereDate('created_at', $date)
                ->sum('total');
            $dailyRevenue['labels'][] = $date->format('d-m');
            $dailyRevenue['data'][] = $revenue;
        }

        return view('admin.reports.index', compact(
            'totalProducts',
            'totalSold',
            'topSelling',
            'dailyRevenue'
        ));
    }
}
