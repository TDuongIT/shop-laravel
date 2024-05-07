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
                                    <span class="wsus__new">{{productType($product->product_type)}}</span>
                                @endif
                                @if (checkDiscount($product))
                                    <span class="wsus__minus">-{{calculateDiscountPercent($product->offer_price, $product->price)}}%</span>
                                @endif
                                <a class="wsus__pro_link" href="product_details.html">
                                    <img src="{{asset($product->main_image)}}" alt="product" class="img-fluid w-100 img_1" />
                                    <img src="
                                    @if(isset($product->productImageGalleries[0]->image))
                                        {{asset($product->productImageGalleries[0]->image)}}
                                    @else
                                        {{asset($product->main_image)}}
                                    @endif
                                    " alt="product" class="img-fluid w-100 img_2" />
                                </a>
                                <ul class="wsus__single_pro_icon">
                                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"><i
                                                class="far fa-eye"></i></a></li>
                                    <li><a href="#"><i class="far fa-heart"></i></a></li>
                                    <li><a href="#"><i class="far fa-random"></i></a>
                                </ul>
                                <div class="wsus__product_details">
                                    <a class="wsus__category" href="#">{{$product->category->name}} </a>
                                    <p class="wsus__pro_rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <span>(133 review)</span>
                                    </p>
                                    <a class="wsus__pro_name text-truncate" href="#">{{$product->name}}</a>
                                    @if (checkDiscount($product))
                                        <p class="wsus__price">{{ number_format($product->price, 0, ',', '.') }}VNĐ <del>{{ number_format($product->offer_price, 0, ',', '.') }}VNĐ</del></p>
                                    @else
                                        <p class="wsus__price">{{ number_format($product->price, 0, ',', '.') }}VNĐ</p>
                                    @endif
                                    <a class="add_cart" href="#">Thêm vào giỏ</a>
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