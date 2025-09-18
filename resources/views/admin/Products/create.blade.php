@extends('admin.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/products/create.css') }}">
@endpush

@section('content')
<div class="container">
    <h3>Thêm sản phẩm mới</h3>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Giá</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Danh mục</label>
            <select name="category_id" class="form-select" required>
                <option disabled selected>-- Chọn hãng theo danh mục --</option>
                @foreach($parentCategories as $parent)
                    @if ($parent->children->count())
                        <optgroup label="{{ $parent->name }}">
                            @foreach($parent->children as $child)
                                <option value="{{ $child->id }}">{{ $child->name }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Trạng thái</label>
            <select name="status" class="form-select">
                <option value="active">Hiển thị</option>
                <option value="inactive">Ẩn</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Thông số kỹ thuật</label>
            <div id="spec-list">
                <div class="row mb-2">
                    <div class="col"><input type="text" name="specifications[0][hw]" class="form-control" placeholder="Tên thông số (VD: CPU)"></div>
                    <div class="col"><input type="text" name="specifications[0][value]" class="form-control" placeholder="Giá trị (VD: Intel i7)"></div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-secondary" onclick="addSpec()">+ Thêm thông số</button>
        </div>
        <div class="mb-3">
            <label>Ảnh sản phẩm</label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-yellow flex-grow-1">Lưu</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary flex-grow-1">Quay lại</a>
        </div>
    </form>
</div>
<script>
let specIndex = 1;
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