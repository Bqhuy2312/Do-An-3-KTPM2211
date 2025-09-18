@extends('admin.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/Categories/index.css') }}">
@endpush

@section('content')
<div class="category-container">
    <div class="category-list">
        <div class="category-actions d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Danh mục</h5>
            <a href="{{ route('categories.create') }}" class="btn btn-yellow btn-sm"><i class="fa fa-plus"></i></a>
        </div>
        <ul class="list-group">
            @foreach($categories as $cat)
                <li class="list-group-item @if(isset($currentCategory) && $currentCategory->id == $cat->id) active @endif">
                    <a href="{{ route('categories.index', ['parent' => $cat->id]) }}" style="text-decoration:none; color:inherit;">
                        {{ $cat->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">
                Các hãng 
                <span style="color: #cba900">
                    {{ $currentCategory->name ?? '...' }}
                </span>
            </h5>
            @if(isset($currentCategory))
            <a href="{{ route('categories.create', ['parent' => $currentCategory->id]) }}" class="btn btn-yellow btn-sm">
                <i class="fa fa-plus"></i> Thêm danh mục con
            </a>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-categories">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên danh mục con</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subCategories as $i => $sub)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $sub->name }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $sub->id) }}" class="btn btn-sm btn-dark"><i class="fa fa-edit"></i></a>
                            <form action="{{ route('categories.destroy', $sub->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Xóa danh mục này?')"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">Không có danh mục con</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection