<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Specification;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $parentCategories = Category::whereNull('parent_id')->with('children')->get();

        $query = Product::with('category.parent')
            ->when($request->filled('category_id'), function($q) use ($request) {
                return $q->where('category_id', $request->category_id);
            })
            ->when($request->filled('q'), function($q) use ($request) {
                return $q->where('name', 'like', '%'.$request->q.'%');
            });

        $products = $query->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'parentCategories'));
    }

    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')->with('children')->get();
        return view('admin.products.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable',
        ]);

        if ((int) $validated['stock'] === 0) {
            $validated['status'] = 'inactive';
        }

        $product = Product::create($validated);

        if ($request->specifications) {
            foreach ($request->specifications as $spec) {
                Specification::create([
                    'product_id' => $product->id,
                    'hw' => $spec['hw'],
                    'value' => $spec['value'],
                ]);
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $filename = time() . '_' . $img->getClientOriginalName();

                $img->move(public_path('img/sp'), $filename);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => 'img/sp/' . $filename,
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit($id)
    {
        $product = Product::with('specifications', 'images')->findOrFail($id);
        $parentCategories = Category::whereNull('parent_id')->with('children')->get();
        return view('admin.products.edit', compact('product', 'parentCategories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable',
        ]);

        if ((int) $validated['stock'] === 0) {
            $validated['status'] = 'inactive';
        }
        $product->update($validated);

        $product->specifications()->delete();
        if ($request->specifications) {
            foreach ($request->specifications as $spec) {
                Specification::create([
                    'product_id' => $product->id,
                    'hw' => $spec['hw'],
                    'value' => $spec['value'],
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'inactive']);
        return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công!');
    }
}