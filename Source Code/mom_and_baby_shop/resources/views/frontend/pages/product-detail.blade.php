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
                        <h4>Chi tiết sản phẩm</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">Trang chủ</a></li>
                            <li><a href="javascript:;">Chi tiết sản phẩm</a></li>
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
            PRODUCT DETAILS START
        ==============================-->
    <section id="wsus__product_details">
        <div class="container">
            <div class="wsus__details_bg">
                <div class="row">
                    <div class="col-xl-4 col-md-5 col-lg-5" style="z-index: 9999 !important">
                        <div id="sticky_pro_zoom">
                            <div class="exzoom hidden" id="exzoom">
                                <div class="exzoom_img_box">

                                    @if ($product->video_link)
                                        <a class="venobox wsus__pro_det_video" data-autoplay="true" data-vbtype="video"
                                            href="{{ $product->video_link }}">
                                            <i class="fas fa-play"></i>
                                        </a>
                                    @endif
                                    <ul class='exzoom_img_ul'>
                                        <li><img class="zoom ing-fluid w-100" src="{{ asset($product->main_image) }}"
                                                alt="product"></li>
                                        @foreach ($product->productImageGalleries as $productImage)
                                            <li><img class="zoom ing-fluid w-100" src="{{ asset($productImage->image) }}"
                                                    alt="product"></li>
                                        @endforeach

                                    </ul>
                                </div>
                                <div class="exzoom_nav"></div>
                                <p class="exzoom_btn">
                                    <a href="javascript:void(0);" class="exzoom_prev_btn"> <i
                                            class="far fa-chevron-left"></i> </a>
                                    <a href="javascript:void(0);" class="exzoom_next_btn"> <i
                                            class="far fa-chevron-right"></i> </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-md-7 col-lg-7">
                        <div class="wsus__pro_details_text">
                            <a class="title" href="javascript:;">{{ $product->name }}</a>
                            @if ($product->quantity > 0)
                                <p class="wsus__stock_area"><span class="in_stock">Còn Hàng</span> ({{ $product->quantity }}
                                    sản phẩm)</p>
                            @elseif ($product->quantity === 0)
                                <p class="wsus__stock_area"><span class="in_stock">Hết Hàng</span> ({{ $product->quantity }}
                                    sản phẩm)</p>
                            @endif
                            @if (checkDiscount($product))
                                <h4>{{ number_format($product->offer_price, 0, ',', '.') }}VNĐ
                                    <del>{{ number_format($product->price, 0, ',', '.') }}VNĐ</del></h4>
                            @else
                                <h4>{{ number_format($product->price, 0, ',', '.') }}VNĐ</h4>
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
                            <p class="description">{!! $product->short_desc !!}</p>
                            <form class="shopping-cart-form" action="">

                                <div class="wsus__quentity">
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <h5>số lượng :</h5>
                                    <div class="select_number">
                                        <input class="number_area" name="quantity" type="text" min="1"
                                            max="100" value="1"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');" />
                                    </div>
                                </div>
                                @if ($product->quantity > 0)
                                    <ul class="wsus__button_area">
                                        <li><button type="submit" class="add_cart" href="#">Thêm vào giỏ
                                                hàng</button></li>
                                    </ul>
                                @endif
                            </form>
                            <p class="brand_model"><span>Thương hiệu :</span> {{ $product->brand->name }}</p>

                        </div>
                    </div>
                    <div class="col-xl-3 col-md-12 mt-md-5 mt-lg-0">
                        <div class="wsus_pro_det_sidebar" id="sticky_sidebar">
                            <ul>
                                <li>
                                    <span><i class="fal fa-truck"></i></span>
                                    <div class="text">
                                        <h4>Vận chuyển nhanh</h4>
                                    </div>
                                </li>
                                <li>
                                    <span><i class="far fa-shield-check"></i></span>
                                    <div class="text">
                                        <h4>Thanh toán an toàn</h4>
                                    </div>
                                </li>
                                <li>
                                    <span><i class="fal fa-envelope-open-dollar"></i></span>
                                    <div class="text">
                                        <h4>Giá niêm yết</h4>
                                    </div>
                                </li>
                            </ul>
                            <div class="wsus__det_sidebar_banner">
                                <img src="{{ asset('frontend/images/mom_baby.webp') }}" alt="banner"
                                    class="img-fluid w-100">
                                <div class="wsus__det_sidebar_banner_text_overlay">
                                    <div class="wsus__det_sidebar_banner_text">
                                        <p>Sức khỏe của bé</p>
                                        <p>Là niềm vui của mẹ</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="wsus__pro_det_description">
                        <div class="wsus__details_bg">
                            <ul class="nav nav-pills mb-3" id="pills-tab3" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab7" data-bs-toggle="pill"
                                        data-bs-target="#pills-home22" type="button" role="tab"
                                        aria-controls="pills-home" aria-selected="true">Mô tả chi tiết</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-contact-tab2" data-bs-toggle="pill"
                                        data-bs-target="#pills-contact2" type="button" role="tab"
                                        aria-controls="pills-contact2" aria-selected="false">Đánh giá</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent4">
                                <div class="tab-pane fade  show active " id="pills-home22" role="tabpanel"
                                    aria-labelledby="pills-home-tab7">
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="wsus__description_area">
                                                {!! $product->long_desc !!}
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="tab-pane fade" id="pills-contact2" role="tabpanel"
                                    aria-labelledby="pills-contact-tab2">
                                    <div class="wsus__pro_det_review">
                                        <div class="wsus__pro_det_review_single">
                                            <div class="row">
                                                <div class="col-xl-8 col-lg-7">
                                                    <div class="wsus__comment_area">
                                                        <h4>Đánh giá
                                                            <span>{{ $product->reviews()->where('status', 1)->count() }}</span>
                                                        </h4>
                                                        @if ($product->reviews()->where('status', 1)->count() < 1)
                                                        <h6 class="text-center">Sản phẩm chưa có đánh giá nào.</h6>
                                                        @endif
                                                        @foreach ($reviews as $review)
                                                            <div class="wsus__main_comment">
                                                                <div class="wsus__comment_img">
                                                                    @if ($review->user && $review->user->image)
                                                                        <img src="{{ asset($review->user->image) }}" alt="user" class="img-fluid w-100">
                                                                    @else
                                                                        <img src="{{asset('frontend/images/avtuser.png') }}" alt="user" class="img-fluid w-100">
                                                                    @endif
                                                                </div>
                                                                <div class="wsus__comment_text reply">
                                                                    <h6>{{ $review->user->name }}
                                                                        <span>{{ $review->rating }} <i
                                                                                class="fas fa-star"></i></span></h6>
                                                                    <span>{{ date('Y-m-d', strtotime($review->created_at)) }}</span>
                                                                    <p>{{ $review->review }}
                                                                    </p>
                                                                    <ul class="">
                                                                        @if ($review->image != null)
                                                                            <img src="{{ asset($review->image) }}"
                                                                                alt="product" class="img-fluid"
                                                                                style="height: 200px; width:200px">
                                                                        @endif

                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                        <div class="mt-5">
                                                            @if ($reviews->hasPages())
                                                                {{ $reviews->links() }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-lg-5 mt-4 mt-lg-0">
                                                    @auth
                                                        @php
                                                            $isBrought = false;
                                                            $orders = \App\Models\Order::where([
                                                                'user_id' => auth()->user()->id,
                                                                'order_status' => 'delivered',
                                                            ])->get();
                                                            foreach ($orders as $key => $order) {
                                                                $existItem = $order
                                                                    ->orderProducts()
                                                                    ->where('product_id', $product->id)
                                                                    ->first();

                                                                if ($existItem) {
                                                                    $isBrought = true;
                                                                }
                                                            }

                                                        @endphp

                                                        @if ($isBrought === true)
                                                            <div class="wsus__post_comment rev_mar" id="sticky_sidebar3">
                                                                <h4>Viết bình luận</h4>
                                                                <form action="{{ route('user.review.create') }}"
                                                                    enctype="multipart/form-data" method="POST">
                                                                    @csrf
                                                                    <p class="rating">
                                                                        <span>Đánh giá số sao : </span>
                                                                    </p>

                                                                    <div class="row">

                                                                        <div class="col-xl-12 mb-4">
                                                                            <div class="wsus__single_com">
                                                                                <select name="rating" id=""
                                                                                    class="form-control">
                                                                                    <option value="">Chọn số sao</option>
                                                                                    <option value="1">1</option>
                                                                                    <option value="2">2</option>
                                                                                    <option value="3">3</option>
                                                                                    <option value="4">4</option>
                                                                                    <option value="5">5</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-xl-12">
                                                                            <div class="col-xl-12">
                                                                                <div class="wsus__single_com">
                                                                                    <textarea cols="3" rows="3" name="review" placeholder="Write your review"></textarea>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="img_upload">
                                                                        <div class="">
                                                                            <input type="file" name="image">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" name="product_id" id=""
                                                                        value="{{ $product->id }}">
                                                                    <button class="common_btn" type="submit">Đánh
                                                                        giá</button>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    @endauth

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--============================
            PRODUCT DETAILS END
        ==============================-->
@endsection
