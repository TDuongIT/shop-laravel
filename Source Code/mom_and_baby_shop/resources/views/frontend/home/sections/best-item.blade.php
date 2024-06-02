<section id="wsus__weekly_best" class="home2_wsus__weekly_best_2">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-sm-6">
                <div class="wsus__section_header">
                    <h3>Sản phẩm được đánh giá cao</h3>
                </div>
                <div class="row weekly_best2">
                    @foreach ($topRatedProducts as $product)
                        <div class="col-lg-4 col-md-6 mt-3 mb-4 d-flex align-items-stretch">
                            <div class="card flex-grow-1 pr-3 pb-3">
                                <div class="bg-image hover-zoom ripple ripple-surface ripple-surface-light" data-mdb-ripple-color="light">
                                    <a href="{{ route('product-detail', $product->id) }}">
                                        <img src="{{ asset($product->main_image) }}" class="w-100" />
                                    </a>
                                    <a href="{{ route('product-detail', $product->id) }}">
                                        <div class="mask">
                                            <div class="d-flex justify-content-start align-items-end h-100"></div>
                                        </div>
                                        <div class="hover-overlay">
                                            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                        </div>
                                    </a>
                                </div>
                                <div class="px-2 flex-grow-1 d-flex flex-column">
                                    <div>
                                        <a href="{{ route('product-detail', $product->id) }}" class="text-reset">
                                            <h5 class="card-title mb-3 fs-6">{!! limitText($product->name) !!}</h5>
                                        </a>
                                    </div>
                                    <div class="mt-auto">
                                        <div class="col-12">
                                            <p class="wsus__rating">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= round($product->reviews()->avg('rating')))
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            <span>({{ $product->reviews()->where('status', 1)->count() }} đánh giá)</span>

                                            </p>
                                        </div>
                                        <div class="col-12">
                                            <p class="wsus__tk">
                                                {{ number_format($product->price, 0, ',', '.') }}VNĐ
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-xl-6 col-sm-6">
                <div class="wsus__section_header">
                    <h3>Sản phẩm bán chạy</h3>
                </div>
                <div class="row weekly_best2">
                    @foreach ($bestSaleProducts as $product)
                    @if ($product->order_products_count > 0)
                    <div class="col-lg-4 col-md-6 mt-3 mb-4 d-flex align-items-stretch">
                        <div class="card flex-grow-1 pr-3 pb-3">
                            <div class="bg-image hover-zoom ripple ripple-surface ripple-surface-light" data-mdb-ripple-color="light">
                                <a href="{{ route('product-detail', $product->id) }}">
                                    <img src="{{ asset($product->main_image) }}" class="w-100" />
                                </a>
                                <a href="{{ route('product-detail', $product->id) }}">
                                    <div class="mask">
                                        <div class="d-flex justify-content-start align-items-end h-100"></div>
                                    </div>
                                    <div class="hover-overlay">
                                        <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                    </div>
                                </a>
                            </div>
                            <div class="px-2 flex-grow-1 d-flex flex-column">
                                <div>
                                    <a href="{{ route('product-detail', $product->id) }}" class="text-reset">
                                        <h5 class="card-title mb-3 fs-6">{!! limitText($product->name) !!}</h5>
                                    </a>
                                </div>
                                <div class="mt-auto">
                                    <div class="col-12">
                                        <p class="wsus__rating">
                                            {{$product->order_products_count}} đã bán
                                        </p>
                                    </div>
                                    <div class="col-12">
                                        <p class="wsus__tk">
                                            {{ number_format($product->price, 0, ',', '.') }}VNĐ
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
