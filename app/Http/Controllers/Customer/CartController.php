<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('customer.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($request->product_id);
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->images->first()->image_url ?? null,
                'quantity' => $request->quantity,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Đã thêm vào giỏ hàng');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        foreach ($request->quantities as $id => $qty) {
            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = max(1, (int)$qty);
            }
        }
        session(['cart' => $cart]);
        return back()->with('success', 'Cập nhật giỏ hàng');
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $productId = (int) $request->product_id; // Đảm bảo kiểu số nguyên
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);
            return back()->with('success', 'Đã xóa sản phẩm');
        }
        return back()->with('error', 'Không tìm thấy sản phẩm trong giỏ hàng');
    }

    // public function remove(Request $request)
    // {
    //     $cart = session()->get('cart', []);
    //     unset($cart[$request->product_id]);
    //     session(['cart' => $cart]);
    //     return back()->with('success', 'Đã xóa sản phẩm');
    // }
}
