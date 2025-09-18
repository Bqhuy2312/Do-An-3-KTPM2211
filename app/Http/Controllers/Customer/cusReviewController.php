<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class cusReviewController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);

        $user = Auth::user();

        $hasPurchased = $user->orders()
            ->whereHas('items', function ($query) use ($id) {
                $query->where('product_id', $id);
            })
            ->whereIn('status', ['delivered', 'processing', 'shipped'])
            ->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'Bạn cần mua sản phẩm trước khi đánh giá.');
        }

        $existingReview = Review::where('user_id', $user->id)
            ->where('product_id', $id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi.');
        }

        Review::create([
            'product_id' => $id,
            'user_id' => $user->id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }
}