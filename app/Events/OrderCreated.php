<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderCreated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $order;

    /**
     * Tạo event với dữ liệu đơn hàng
     */
    public function __construct(Order $order)
    {
        $this->order = [
            'id' => $order->id,
            'customer_name' => $order->user->full_name ?? 'Khách vãng lai',
            'product_name' => $order->items->first()->product->name ?? '',
            'quantity' => $order->items->first()->quantity ?? 0,
            'total' => $order->total,
            'created_at' => $order->created_at->format('H:i d/m/Y'),
        ];
    }

    /**
     * Kênh broadcast
     */
    public function broadcastOn()
    {
        // Kênh public tên "orders"
        return new Channel('orders');
    }

    /**
     * Tên sự kiện khi gửi ra client
     */
    public function broadcastAs()
    {
        return 'order.created';
    }
}