<section id="wsus__monthly_top" class="wsus__monthly_top_2">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="wsus__monthly_top_banner">
                    <div class="wsus__monthly_top_banner_img">
                        <img src="images/monthly_top_img3.jpg" alt="img" class="img-fluid w-100">
                        <span></span>
                    </div>
                    <div class="wsus__monthly_top_banner_text">
                        <h4>Black Friday Sale</h4>
                        <h3>Up To <span>70% Off</span></h3>
                        <H6>Everything</H6>
                        <a class="shop_btn" href="#">shop now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="wsus__section_header for_md">
                    <div class="monthly_top_filter">
                        <button class="filter-btn active" data-filter="new_arrival">Hàng mới về</button>
                        <button class="filter-btn" data-filter="featured_product">Đặc sắc</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" id="product-list">
            @foreach ($productsNew as $product)
            <div class="col-xl-2 col-6 col-sm-6 col-md-4 col-lg-3  {{ $product->product_type }}">
                <a class="wsus__hot_deals__single" href="{{ route('product-detail', $product->id) }}">
                    <div class="wsus__hot_deals__single_img">
                        <img src="{{ asset($product->main_image) }}" alt="bag" class="img-fluid w-100">
                    </div>
                    <div class="wsus__hot_deals__single_text">
                        <h5 class="d-inline-block text-truncate text-ellipsis" style="max-width: 150px;" data-toggle="tooltip" data-placement="top" title="{{ $product->name }}">{{ $product->name }}</h5>
                        <p class="wsus__rating">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= round($product->reviews()->avg('rating')))
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </p>
        
                        <p class="wsus__tk">{{ number_format($product->price, 0, ',', '.') }}VNĐ </p>
                    </div>
                </a>
            </div>
        @endforeach
        
        </div>
    </div>
</section>

