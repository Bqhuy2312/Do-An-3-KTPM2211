@extends('admin.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/Reviews/index.css') }}">
@endpush

@section('content')
<div class="container mt-4">
    <h3>Quản lý đánh giá</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="row g-3 align-items-center">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="rating" class="form-select">
                            <option value="">Tất cả điểm</option>
                            <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 sao</option>
                            <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 sao</option>
                            <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 sao</option>
                            <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 sao</option>
                            <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 sao</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="product_id" class="form-select">
                            <option value="">Tất cả sản phẩm</option>
                            @foreach($products as $id => $name)
                                <option value="{{ $id }}" {{ request('product_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" placeholder="Từ ngày">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}" placeholder="Đến ngày">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Lọc</button>
                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Xóa lọc</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-reviews">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Người đánh giá</th>
                <th>Điểm</th>
                <th>Bình luận</th>
                <th>Thời gian</th>
                <th>Phản hồi</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        @foreach($reviews as $review)
            <tr>
                <td>{{ $review->product->name }}</td>
                <td>{{ $review->user->full_name ?? 'Ẩn danh' }}</td>
                <td>
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                    @endfor
                </td>
                <td>{{ $review->comment }}</td>
                <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.reviews.reply', $review->id) }}" method="POST">
                        @csrf
                        <textarea name="reply_text" class="form-control mb-1" rows="2">
                            @if($review->reply){{ $review->reply->reply_text }}@endif
                        </textarea>
                        <button class="btn btn-sm btn-dark">Phản hồi</button>
                    </form>
                </td>
                <td>
                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Xóa đánh giá này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $reviews->links() }}
</div>
@endsection
