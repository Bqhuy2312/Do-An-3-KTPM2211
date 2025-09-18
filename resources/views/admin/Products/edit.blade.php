@extends('admin.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/products/edit.css') }}">
@endpush

@section('content')
<div class="container">
    <h3>Sửa sản phẩm</h3>
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>
        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="description" class="form-control">{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Giá</label>
            <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
        </div>
        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
        </div>
        <div class="mb-3">
            <label>Danh mục</label>
            <select name="category_id" class="form-select" required>
                @foreach($parentCategories as $parent)
                    @if ($parent->children->count())
                        <optgroup label="{{ $parent->name }}">
                            @foreach($parent->children as $child)
                                <option value="{{ $child->id }}" {{ $product->category_id == $child->id ? 'selected' : '' }}>
                                    {{ $child->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Trạng thái</label>
            <select name="status" class="form-select">
                <option value="active" @if($product->status=='active') selected @endif>Hiển thị</option>
                <option value="inactive" @if($product->status=='inactive') selected @endif>Ẩn</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Thông số kỹ thuật</label>
            <div id="spec-list">
                @foreach($product->specifications as $i => $spec)
                <div class="row mb-2">
                    <div class="col"><input type="text" name="specifications[{{ $i }}][hw]" class="form-control" value="{{ $spec->hw }}"></div>
                    <div class="col"><input type="text" name="specifications[{{ $i }}][value]" class="form-control" value="{{ $spec->value }}"></div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-secondary" onclick="addSpec()">+ Thêm thông số</button>
        </div>
        <div class="mb-3">
            <label>Ảnh sản phẩm (chọn để thêm mới)</label>
            <input type="file" name="images[]" class="form-control" multiple>
            <div class="mt-2">
                @foreach($product->images as $img)
                    <img src="{{ asset($img->image_url) }}" width="80" class="me-2 mb-2">
                @endforeach
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-yellow flex-grow-1">Cập nhật</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary flex-grow-1">Quay lại</a>
        </div>
    </form>
</div>
<script>
let specIndex = {{ count($product->specifications) }};
function addSpec() {
    let html = `<div class="row mb-2">
        <div class="col"><input type="text" name="specifications[${specIndex}][hw]" class="form-control" placeholder="Tên thông số"></div>
        <div class="col"><input type="text" name="specifications[${specIndex}][value]" class="form-control" placeholder="Giá trị"></div>
    </div>`;
    document.getElementById('spec-list').insertAdjacentHTML('beforeend', html);
    specIndex++;
}
</script>
@endsection