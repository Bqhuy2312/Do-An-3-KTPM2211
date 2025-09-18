@extends('admin.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/products/index.css') }}">
@endpush

@section('content')
    <div class="product-header flex-column align-items-stretch">
        <form class="search-form d-flex mb-3" style="gap: 1rem;" method="GET" action="{{ route('products.index') }}">
            <div class="input-group flex-grow-1">
                <input type="text" 
                    name="q" 
                    class="form-control" 
                    placeholder="Tìm theo tên sản phẩm..." 
                    value="{{ request('q') }}"
                    aria-label="Tìm kiếm sản phẩm">
                @if(request('q'))
                    <button class="btn btn-outline-secondary" type="button" onclick="window.location.href='{{ route('products.index') }}'">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
                <button type="submit" class="btn btn-yellow">
                    <i class="fa fa-search"></i> Tìm kiếm
                </button>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <form method="GET" action="{{ route('products.index') }}">
                    <select name="category_id" class="form-select filter-select" style="width: 220px;" onchange="this.form.submit()">
                        <option value="">Tất cả danh mục</option>
                        @foreach($parentCategories as $parent)
                            @if($parent->children->count())
                                <optgroup label="{{ $parent->name }}">
                                    @foreach($parent->children as $child)
                                        <option value="{{ $child->id }}" @if(request('category_id') == $child->id) selected @endif>
                                            {{ $child->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @else
                                <option value="{{ $parent->id }}" @if(request('category_id') == $parent->id) selected @endif>
                                    {{ $parent->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </form>
            </div>
            <a href="{{ route('products.create') }}" class="btn btn-yellow">
                <i class="fa fa-plus"></i> Thêm sản phẩm
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-products">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $i => $product)
                <tr>
                    <td>
                        @if($product->images->count())
                            <img src="{{ asset($product->images->first()->image_url) }}" alt="{{ $product->name }}" class="img-thumbnail" style="width: 50px; height: 50px;">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" alt="No Image" class="img-thumbnail" style="width: 50px; height: 50px;">
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>
                        {{ $product->category->parent->name ?? 'Không xác định' }} /
                        {{ $product->category->name }}
                    </td>
                    <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if($product->status == 'active')
                            <span class="badge bg-success">Hiển thị</span>
                        @else
                            <span class="badge bg-secondary">Ẩn</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-dark"><i class="fa fa-edit"></i></a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Bạn chắc chắn muốn xóa?')"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($products->hasPages())
        <div class="mt-3">
            {{ $products->withQueryString()->links() }}
        </div>
        @endif
    </div>
@endsection