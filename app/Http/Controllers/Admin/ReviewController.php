<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Models\Product;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(['user', 'product', 'reply'])
            ->when($request->filled('rating'), function($query) use ($request) {
                return $query->where('rating', $request->rating);
            })
            ->when($request->filled('product_id'), function($query) use ($request) {
                return $query->where('product_id', $request->product_id);
            })
            ->when($request->filled('from_date'), function($query) use ($request) {
                return $query->whereDate('created_at', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function($query) use ($request) {
                return $query->whereDate('created_at', '<=', $request->to_date);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $products = Product::pluck('name', 'id'); // Lấy danh sách sản phẩm cho select box

        return view('admin.reviews.index', compact('reviews', 'products'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply_text' => 'required|string|max:1000'
        ]);

        $review = Review::findOrFail($id);
        
        $review->reply()->updateOrCreate(
            ['review_id' => $id],
            [
                'reply_text' => $request->reply_text,
                'admin_id' => auth()->id()
            ]
        );

        return back()->with('success', 'Đã phản hồi đánh giá.');
    }

    public function destroy($id)
    {
        Review::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa đánh giá.');
    }
}
