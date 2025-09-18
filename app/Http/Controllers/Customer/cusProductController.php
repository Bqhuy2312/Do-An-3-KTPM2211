<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class cusProductController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = $request->category;
        $selectedSort = $request->sort;
        $keyword = $request->input('keyword');

        $subCategories = collect();

        $query = Product::with(['category', 'images' => function($q) {
            // $q->where('is_thumbnail', true);
        }])->where('status', 'active');

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%")
                ->orWhereHas('category', function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            });
        }

        if ($selectedCategory) {
            $category = Category::find($selectedCategory);

            if ($category) {
                if ($category->parent_id === null) {
                    $subCategories = $category->children;
                    $query->whereIn('category_id', $subCategories->pluck('id'));
                } else {
                    $query->where('category_id', $category->id);
                    $subCategories = Category::where('parent_id', $category->parent_id)->get();
                }
            }
        } else {
            $subCategories = Category::whereNotNull('parent_id')->get();
        }

        switch ($selectedSort) {
            case 'price_high': $query->orderBy('price', 'desc'); break;
            case 'price_low': $query->orderBy('price', 'asc'); break;
            case 'name_asc': $query->orderBy('name', 'asc'); break;
            case 'name_desc': $query->orderBy('name', 'desc'); break;
            case 'oldest': $query->orderBy('created_at', 'asc'); break;
            case 'newest':
            default: $query->orderBy('created_at', 'desc'); break;
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('customer.products.index', compact(
            'products', 'subCategories', 'selectedCategory', 'selectedSort', 'keyword'
        ));
    }

    public function show($id)
    {
        $product = Product::with(['images', 'specifications', 'category'])->findOrFail($id);

        $reviews = Review::with('user', 'reply')
            ->where('product_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        $hasPurchased = false;
        $userReview = null;

        if (auth()->check()) {
            $userId = auth()->id();
            $hasPurchased = OrderItem::whereHas('order', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                ->whereIn('status', ['delivered', 'processing', 'shipped']);
            })->where('product_id', $id)->exists();

            $userReview = Review::where('user_id', $userId)
            ->where('product_id', $id)
            ->first();
        }

        return view('customer.products.show', compact('product', 'reviews', 'hasPurchased', 'userReview'));
    }
}