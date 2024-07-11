@extends('frontend.layouts.master')

@section('content')
    <!--============================
        BREADCRUMB START
    ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>Chương trình giảm giá</h4>
                        <ul>
                            <li><a href="{{url('/')}}">Trang chủ</a></li>
                            <li><a href="javascript:;">Chương trình giảm giá</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BREADCRUMB END
    ==============================-->


    <!--============================
        DAILY DEALS DETAILS START
    ==============================-->
    <section id="wsus__daily_deals">
        <div class="container">
            <div class="wsus__offer_details_area">
                <div class="row">
                    <div class="col-xl-6 col-md-6">
                        <div class="wsus__offer_details_banner">
                            <img src="{{asset('frontend/images/banner_flash_sale2.png')}}" alt="offrt img" class="img-fluid w-100">
                            <div class="wsus__offer_details_banner_text">
                                <p>Sữa nhập khẩu</p>
                                <span>Giảm giá</span>
                                <p>Lên tới 50%</p>
                                <p><b>trong hôm nay</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6">
                        <div class="wsus__offer_details_banner">
                            <img src="{{asset('frontend/images/banner_flash_sale3.png')}}" alt="offrt img" class="img-fluid w-100">
                            <div class="wsus__offer_details_banner_text">
                                <p>Tã bỉm</p>
                                <span>Giảm giá</span>
                                <p>Lên tới 30%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        <div class="wsus__section_header rounded-0">
                            <h3>Sản phẩm giảm giá</h3>
                            <div class="wsus__offer_countdown">
                                <span class="end_text">Kết thúc sau :</span>
                                <div class="simply-countdown simply-countdown-one"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @foreach ($flashSaleItems as $item)
                    @php
                        $product = \App\Models\Product::find($item->product_id);
                    @endphp
                        <div class="col-xl-3 col-sm-6 col-lg-4">
                            <div class="wsus__product_item">
                                @if (!$product->product_type == null)
                                    <span class="wsus__new">{{ productType($product->product_type) }}</span>
                                @endif
                                @if (checkDiscount($product))
                                    <span class="wsus__minus">-{{ calculateDiscountPercent($product->price, $product->offer_price) }}%</span>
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
                                        <p class="wsus__price">{{ number_format($product->offer_price, 0, ',', '.') }}VNĐ
                                            <del>{{ number_format($product->price, 0, ',', '.') }}VNĐ</del></p>
                                    @else
                                        <p class="wsus__price">{{ number_format($product->price, 0, ',', '.') }}VNĐ</p>
                                    @endif
                                    <form class="shopping-cart-form">
                                        <input type="hidden" name="product_id" value="{{$product->id}}">
                                        <input name="quantity" type="hidden" min="1" max="100" value="1" />
                                        @if ($product->quantity > 0)
                                            <button class="add_cart btn" href="#" type="submit">Thêm vào giỏ</button>
                                        @else
                                            <button class="add_cart btn out_of_stock" href="#" type="submit">Hết hàng</button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="mt-5">
                    @if ($flashSaleItems->hasPages())
                        {{$flashSaleItems->links()}}
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!--============================
        DAILY DEALS DETAILS END
    ==============================-->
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
@endsection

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