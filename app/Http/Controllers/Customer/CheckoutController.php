<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Events\OrderCreated;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        $user = auth()->user();

        return view('customer.checkout', compact('cart', 'user'));
    }

    public function process(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Giỏ hàng trống.');
        }

        $request->validate([
            'payment_method' => 'required|in:cod,banking,momo'
        ]);

        DB::beginTransaction();
        try {
            $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'paid',
                'shipping_address' => $request->filled('shipping_address') ? $request->shipping_address : (Auth::user()->address ?? 'Chưa cung cấp'),
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            $product = Product::find($item['id']);
            if ($product && $product->stock >= $item['quantity']) {
                $product->stock -= $item['quantity'];
                if ($product->stock == 0) {
                    $product->status = 'inactive';
                }
                $product->save();
            }

            session()->forget('cart');
            session()->put('last_order_id', $order->id);
            session()->put('last_order_total', $total);

            DB::commit();

            event(new OrderCreated($order));

            if ($request->payment_method === 'momo') {
                return redirect()->route('checkout.momo');
            } elseif ($request->payment_method === 'banking') {
               return redirect()->route('checkout.banking');
            }

            return redirect()->route('customer.profile.history')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            dd('Lỗi phát sinh: ' . $e->getMessage());
        }
    }

    // public function momoPayment(Request $request)
    // {
    //     $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
    //     $partnerCode = 'MOMOBKUN20180529';
    //     $accessKey = 'klm05TvNBzhg7h7j';
    //     $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
    //     $orderInfo = "Thanh toán qua ATM MoMo";
    //     $amount = $request->input('total_amount'); // lấy tổng tiền từ request
    //     $orderId = time() . "";
    //     $redirectUrl = route('customer.profile.history');
    //     $ipnUrl = route('customer.profile.history');
    //     $extraData = "";

    //     $requestId = time() . "";
    //     $requestType = "payWithATM";

    //     $rawHash = "accessKey=" . $accessKey .
    //         "&amount=" . $amount .
    //         "&extraData=" . $extraData .
    //         "&ipnUrl=" . $ipnUrl .
    //         "&orderId=" . $orderId .
    //         "&orderInfo=" . $orderInfo .
    //         "&partnerCode=" . $partnerCode .
    //         "&redirectUrl=" . $redirectUrl .
    //         "&requestId=" . $requestId .
    //         "&requestType=" . $requestType;

    //     $signature = hash_hmac("sha256", $rawHash, $secretKey);

    //     $data = [
    //         'partnerCode' => $partnerCode,
    //         'partnerName' => "Test",
    //         "storeId" => "MomoTestStore",
    //         'requestId' => $requestId,
    //         'amount' => $amount,
    //         'orderId' => $orderId,
    //         'orderInfo' => $orderInfo,
    //         'redirectUrl' => $redirectUrl,
    //         'ipnUrl' => $ipnUrl,
    //         'lang' => 'vi',
    //         'extraData' => $extraData,
    //         'requestType' => $requestType,
    //         'signature' => $signature
    //     ];

    //     $result = $this->execPostRequest($endpoint, json_encode($data));
    //     $jsonResult = json_decode($result, true);

    //     if (!isset($jsonResult['payUrl'])) {
    //         dd($jsonResult, $result);
    //     }

    //     return redirect()->to($jsonResult['payUrl']);
    // }

    // // Hàm gửi POST request
    // private function execPostRequest($url, $data)
    // {
    //     $ch = curl_init($url);
    //     curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, [
    //         'Content-Type: application/json',
    //         'Content-Length: ' . strlen($data)
    //     ]);
    //     $result = curl_exec($ch);
    //     curl_close($ch);
    //     return $result;
    // }

}
