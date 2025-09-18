@extends('admin.layouts')

@section('content')
<div class="container">
    <h3>Thêm danh mục</h3>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tên danh mục</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Danh mục cha (nếu có)</label>
            <select name="parent_id" class="form-select">
                <option value="">-- Không --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        @if(request('parent') == $cat->id) selected @endif
                    >{{ $cat->name }}</option>
                @endforeach
            </select>
            <small class="text-muted">Nếu không chọn, sẽ là danh mục cha.</small>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-yellow flex-grow-1">Lưu</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary flex-grow-1">Quay lại</a>
        </div>
    </form>
</div>
@endsection