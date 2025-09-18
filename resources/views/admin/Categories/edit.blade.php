@extends('admin.layouts')

@section('content')
<div class="container">
    <h3>Sửa danh mục</h3>
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Tên danh mục</label>
            <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
        </div>
        <div class="mb-3">
            <label>Danh mục cha (nếu có)</label>
            <select name="parent_id" class="form-select">
                <option value="">-- Không --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        @if($cat->id == $category->parent_id) selected @endif
                        @if($cat->id == $category->id) disabled @endif
                    >{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-yellow flex-grow-1">Cập nhật</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary flex-grow-1">Quay lại</a>
        </div>
    </form>
</div>
@endsection