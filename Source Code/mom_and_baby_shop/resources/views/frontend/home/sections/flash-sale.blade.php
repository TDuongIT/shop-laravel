<section id="wsus__flash_sell" class="wsus__flash_sell_2">
    <div class=" container">
        <div class="row">
            <div class="col-xl-12">
                <div class="offer_time" style="background: url({{ asset('frontend/images/banner_flash_sale1.png') }})">
                    <div class="wsus__flash_coundown">
                        <span class=" end_text">Giảm giá cực sốc</span>
                        <div class="simply-countdown simply-countdown-one"></div>
                        <a class="common_btn" href="{{ route('flash-sale') }}">Xem thêm <i
                                class="fas fa-caret-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row flash_sell_slider">
            @foreach ($flashSaleItems as $item)
                @php
                    $product = \App\Models\Product::find($item->product_id);
                @endphp
            @include('frontend.pages.compponents.product-card', ['product' => $product])

            @endforeach
        </div>
    </div>
</section>

<!--==========================
          PRODUCT MODAL VIEW START
        ===========================-->
@foreach ($flashSaleItems as $item)
    @php
        $product = \App\Models\Product::find($item->product_id);
    @endphp
<section class="product_popup_modal">
    <div class="modal fade" id="exampleModal-{{$product->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="far fa-times"></i></button>
                    <div class="row">
                        <div class="col-xl-6 col-12 col-sm-10 col-md-8 col-lg-6 m-auto display">
                            <div class="wsus__quick_view_img">

                                <div class="row modal_slider">
                                    <div class="col-xl-12">
                                        <div class="modal_slider_img">
                                            <img src="{{asset($product->main_image)}}" alt="product" class="img-fluid w-100">
                                        </div>
                                    </div>
                                    @if (count($product->productImageGalleries) === 0)
                                        <div class="col-xl-12">
                                            <div class="modal_slider_img">
                                                <img src="{{asset($product->main_image)}}" alt="product" class="img-fluid w-100">
                                            </div>
                                        </div>
                                    @endif
                                    @foreach ($product->productImageGalleries as $productImage)
                                        <div class="col-xl-12">
                                            <div class="modal_slider_img">
                                                <img src="{{asset($productImage->image)}}" alt="{{$product->name}}" class="img-fluid w-100">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-12 col-sm-12 col-md-12 col-lg-6">
                            <div class="wsus__pro_details_text">
                                <a class="title" href="#">{{$product->name}}</a>
                                <p class="wsus__stock_area"><span class="in_stock">in stock</span> (167 item)</p>
                                @if (checkDiscount($product))
                                    <h4>{{ number_format($product->price, 0, ',', '.') }}VNĐ <del>{{ number_format($product->offer_price, 0, ',', '.') }}VNĐ</del></h4>
                                @else
                                    <h4>{{ number_format($product->offer_price, 0, ',', '.') }}VNĐ</h4>   
                                @endif
                                <p class="review">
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
                                <p class="description">{{$product->short_desc}}</p>

                                <form class="shopping-cart-form" action="">

                                    <div class="wsus__quentity">
                                        <input type="hidden" name="product_id" value="{{$product->id}}">
                                        <h5>số lượng :</h5>
                                        <div class="select_number">
                                            <input class="number_area" name="quantity" type="text" min="1" max="100" value="1" />
                                        </div>
                                    </div>
                                    
                                    <ul class="wsus__button_area">
                                        <li><button type="submit" class="add_cart" href="#">Thêm vào giỏ hàng</button></li>
                                        <li><a class="buy_now" href="#">Mua ngay</a></li>
                                        <li><a href="#"><i class="fal fa-heart"></i></a></li>
                                        <li><a href="#"><i class="far fa-random"></i></a></li>
                                    </ul>
                                </form>
                                <p class="brand_model"><span>Thương hiệu :</span>{{$product->brand->name}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach
<!--==========================
              PRODUCT MODAL VIEW END
            ===========================-->

            
@push('scripts')
    <script>
        $(document).ready(function() {
            simplyCountdown('.simply-countdown-one', {
                year: {{ date('Y', strtotime($flashSaleDate->end_date)) }},
                month: {{ date('m', strtotime($flashSaleDate->end_date)) }},
                day: {{ date('d', strtotime($flashSaleDate->end_date)) }},
                enableUtc: true,
                words: {
                    days: {
                        singular: 'ngày',
                        plural: 'ngày'
                    },
                    hours: {
                        singular: 'giờ',
                        plural: 'giờ'
                    },
                    minutes: {
                        singular: 'phút',
                        plural: 'phút'
                    },
                    seconds: {
                        singular: 'giây',
                        plural: 'giây'
                    }
                },
            });
        })
    </script>
@endpush
