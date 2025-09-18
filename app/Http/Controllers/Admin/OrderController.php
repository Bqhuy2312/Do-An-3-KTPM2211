<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request) 
    {
        $orders = Order::with('user')
            ->when($request->filled('payment_method'), function($query) use ($request) {
                return $query->where('payment_method', $request->payment_method);
            })
            ->when($request->filled('status'), function($query) use ($request) {
                return $query->where('status', $request->status);
            })
            ->when($request->filled('phone_number'), function($query) use ($request) {
                return $query->whereHas('user', function($q) use ($request) {
                    $q->where('phone', 'like', '%' . $request->phone_number . '%');
                });
            })
            ->when($request->filled('from_date'), function($query) use ($request) {
                return $query->whereDate('created_at', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function($query) use ($request) {
                return $query->whereDate('created_at', '<=', $request->to_date);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id) {
        $order = Order::with('items.product', 'user')->findOrFail($id);

        auth()->user()->unreadNotifications()
            ->where('data->order_id', $id)
            ->update(['read_at' => now()]);
            
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id) {
        $order = Order::findOrFail($id);

        if ($order->status === 'delivered') {
            $order->update(['payment_status' => 'paid']);
            return redirect()->back()->with('error', 'Không thể cập nhật vì đơn hàng đã hoàn thành.');
        }

        if ($request->has('cancel')) {
            $order->update(['status' => 'cancelled', 'payment_status' => 'failed']);
            return back()->with('success', 'Đơn hàng đã bị hủy.');
        }

        $statuses = ['pending', 'processing', 'shipped', 'delivered'];
        $currentIndex = array_search($order->status, $statuses);

        if ($currentIndex !== false && $currentIndex < count($statuses) - 1) {
            $nextStatus = $statuses[$currentIndex + 1];
            $order->update(['status' => $nextStatus]);
            return back()->with('success', 'Đã cập nhật trạng thái đơn hàng.');
        }

        return back()->with('info', 'Không thể cập nhật trạng thái đơn hàng.');
    }

    public function destroy($id) {
        Order::destroy($id);
        return redirect()->route('admin.orders.index')->with('success', 'Đã xoá đơn hàng');
    }
}
