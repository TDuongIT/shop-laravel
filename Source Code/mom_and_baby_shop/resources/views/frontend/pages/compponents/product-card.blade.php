<div class="col-xl-4 col-sm-6">
    <div class="wsus__product_item">
        @if (!$product->product_type == null)
            <span class="wsus__new">{{ productType($product->product_type) }}</span>
        @endif
        @if (checkDiscount($product))
            <span class="wsus__minus">-{{ calculateDiscountPercent($product->offer_price, $product->price) }}%</span>
        @endif
        <a class="wsus__pro_link" href="{{ route('product-detail', $product->id) }}">
            <img src="{{ asset($product->main_image) }}" alt="product" class="img-fluid w-100 img_1" />
            <img src="
            @if (isset($product->productImageGalleries[0]->image)) {{ asset($product->productImageGalleries[0]->image) }}
            @else
                {{ asset($product->main_image) }} @endif
            "
                alt="product" class="img-fluid w-100 img_2" />
        </a>
        <ul class="wsus__single_pro_icon">
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal-{{$product->id}}"><i
                        class="far fa-eye"></i></a></li>
            <li><a href="#"><i class="far fa-heart"></i></a></li>
            <li><a href="#"><i class="far fa-random"></i></a>
        </ul>
        <div class="wsus__product_details">
            <a class="wsus__category" href="#">{{ $product->category->name }} </a>
            <p class="wsus__pro_rating">
                @php
                    $avgRating = $product->reviews()->where('status', 1)->avg('rating');
                    $fullRating = round($avgRating);
                @endphp
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $fullRating)
                    <i class="fas fa-star"></i>
                    @else
                    <i class="far fa-star"></i>
                    @endif
                @endfor
                <span>({{ $product->reviews()->where('status', 1)->count() }} đánh giá)</span>
            </p>
            <a class="wsus__pro_name text-truncate" href="{{ route('product-detail', $product->id) }}">{{ $product->name }}</a>
            @if (checkDiscount($product))
                <p class="wsus__price">{{ number_format($product->price, 0, ',', '.') }}VNĐ
                    <del>{{ number_format($product->offer_price, 0, ',', '.') }}VNĐ</del></p>
            @else
                <p class="wsus__price">{{ number_format($product->offer_price, 0, ',', '.') }}VNĐ</p>
            @endif
            <form class="shopping-cart-form">
                <input type="hidden" name="product_id" value="{{$product->id}}">
                <input name="quantity" type="hidden" min="1" max="100" value="1" />
                <button class="add_cart btn" href="#" type="submit">Thêm vào giỏ</button>
            </form>
        </div>
    </div>
</div>
