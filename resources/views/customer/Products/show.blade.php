@extends('customer.layouts')

@section('title', $product->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/customer/products_show.css') }}">
@endpush

@section('content')
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        </div>
    @endif
<div class="container mt-4">
    <div class="row">
        <div class="col-md-5">
            <div class="product-image">
                <img src="{{ asset($product->images->first()->image_url ?? 'images/no-image.png') }}" 
                     class="img-fluid rounded" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-md-7">
            <h2>{{ $product->name }}</h2>
            <p class="text-warning h5">{{ number_format($product->price, 0, ',', '.') }}đ</p>
            
            <div class="mb-3">
                <span class="text-success">
                    @if($product->stock > 0)
                        Còn hàng ({{ $product->stock }} sản phẩm)
                    @else
                        Hết hàng
                    @endif
                </span>
            </div>

            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="mb-3">
                    <label>Số lượng:</label>
                    <input type="number" name="quantity" value="1" min="1" 
                           max="{{ $product->stock }}" class="form-control w-25">
                </div>
                <button type="submit" class="btn btn-yellow" @if($product->stock < 1) disabled @endif>
                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                </button>
            </form>
            
            <div class="mt-5">
                <button class="btn btn-outline-dark" type="button" data-bs-toggle="collapse" data-bs-target="#specs">
                    <i class="fas fa-cogs"></i> Thông số kỹ thuật
                </button>
                <div class="collapse mt-3" id="specs">
                    <ul class="list-group">
                        @foreach($product->specifications as $spec)
                            <li class="list-group-item"><strong>{{ $spec->hw }}:</strong> {{ $spec->value }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <h4>Mô tả sản phẩm</h4>
            <div class="p-3 bg-light rounded">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <h4>Đánh giá sản phẩm</h4>
            
            @if($hasPurchased && !$userReview)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Viết đánh giá của bạn</h5>
                        <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="mb-3">
                                <label>Đánh giá:</label>
                                <div class="rating">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" 
                                               {{ old('rating') == $i ? 'checked' : '' }}>
                                        <label for="star{{ $i }}"><i class="fas fa-star"></i></label>
                                    @endfor
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="comment" class="form-control" rows="3" 
                                          placeholder="Nhận xét của bạn về sản phẩm...">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                        </form>
                    </div>
                </div>
            @elseif($userReview)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Đánh giá của bạn</h5>
                        <div class="d-flex justify-content-between">
                            <div>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $userReview->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                @endfor
                            </div>
                            <small>{{ $userReview->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <p class="mt-2">{{ $userReview->comment }}</p>
                    </div>
                </div>
            @elseif(!$hasPurchased)
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Chỉ khách hàng đã mua sản phẩm mới có thể đánh giá.
                </div>
            @endif
            
            @if($reviews->count() > 0)
                <div class="reviews-list">
                    @foreach($reviews as $review)
                        @if(!$userReview || $review->id != $userReview->id)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>{{ $review->user->full_name ?? 'Khách hàng' }}</strong>
                                            <div class="rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <small>{{ $review->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <p class="mt-2">{{ $review->comment }}</p>
                                    
                                    @if($review->reply)
                                        <div class="reply bg-light p-3 mt-2 rounded">
                                            <strong>Phản hồi từ cửa hàng:</strong>
                                            <p>{{ $review->reply->reply_text }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Sản phẩm chưa có đánh giá nào.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection