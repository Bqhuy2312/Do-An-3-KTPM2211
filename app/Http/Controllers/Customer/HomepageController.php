<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $newProducts = Product::with(['images' => function($query) {
                // $query->where('is_thumbnail', true);
            }])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        $bestSellingProducts = Product::with(['images' => function($query) {
                // $query->where('is_thumbnail', true);
            }])
            ->where('status', 'active')
            ->whereHas('orderItems')
            ->withCount(['orderItems as total_sold' => function($query) {
                $query->select(\DB::raw('sum(quantity)'));
            }])
            ->orderBy('total_sold', 'desc')
            ->take(4)
            ->get();

        return view('customer.homepage', [
            'newProducts' => $newProducts,
            'bestSellingProducts' => $bestSellingProducts
        ]);
    }
}