<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('customer.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255'
        ]);

        $user->update($validated);

        return redirect()->route('customer.profile.index')
               ->with('success', 'Cập nhật thông tin thành công!');
    }

    public function orderHistory()
    {
        $orders = Order::with(['items.product.images' => function($q) {
            // $q->where('is_thumbnail', true);
        }])
        ->where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

        return view('customer.profile.history', compact('orders'));
    }
    public function cancelOrder(Request $request, $orderId)
    {
        $order = Order::where('user_id', auth()->id())
                    ->where('id', $orderId)
                    ->firstOrFail();

        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with('error', 'Không thể hủy đơn hàng ở trạng thái hiện tại.');
        }

        $order->update(['status' => 'cancelled']);

        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->stock += $item->quantity;
                if ($product->status === 'inactive' && $product->stock > 0) {
                    $product->status = 'active';
                }
                $product->save();
            }
        }

        return back()->with('success', 'Đã hủy đơn hàng thành công.');
    }
}