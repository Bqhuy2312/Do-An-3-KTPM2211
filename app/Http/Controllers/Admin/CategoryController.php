<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::whereNull('parent_id')->get();
        $parentId = $request->get('parent');
        $currentCategory = $parentId ? Category::find($parentId) : null;
        $subCategories = $currentCategory ? $currentCategory->children : collect();
        return view('admin.categories.index', compact('categories', 'currentCategory', 'subCategories'));
    }

    public function create(Request $request)
    {
        $categories = Category::whereNull('parent_id')->get();
        $parentId = $request->get('parent');
        return view('admin.categories.create', compact('categories', 'parentId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'parent_id' => 'nullable|exists:categories,id',
        ]);
        Category::create($request->only('name', 'parent_id'));
        return redirect()->route('categories.index')->with('success', 'Thêm danh mục thành công!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::where('id', '!=', $id)->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'parent_id' => 'nullable|exists:categories,id',
        ]);
        $category = Category::findOrFail($id);
        $category->update($request->only('name', 'parent_id'));
        return redirect()->route('categories.index')->with('success', 'Cập nhật danh mục thành công!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Xóa danh mục thành công!');
    }
}