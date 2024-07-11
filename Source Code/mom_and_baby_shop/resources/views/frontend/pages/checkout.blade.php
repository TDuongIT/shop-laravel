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
                        <h4>Thông tin đơn hàng</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">Trang chủ</a></li>
                            <li><a href="javascript:;">Thông tin đơn hàng</a></li>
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
                    CHECK OUT PAGE START
                ==============================-->
    <section id="wsus__cart_view">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="wsus__check_form">
                        <div class="d-flex">
                            <h5>Địa chỉ nhận hàng </h5>
                            <a href="javascript:;" style="margin-left:auto;" class="common_btn" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">Thêm địa chỉ mới</a>
                        </div>

                        <div class="row">
                            @foreach ($addressUser as $address)
                                <div class="col-xl-6">
                                    <div class="wsus__checkout_single_address">
                                        <div class="form-check">
                                            <input class="form-check-input shipping_address" data-id="{{ $address->id }}"
                                                type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                Chọn địa chỉ
                                            </label>
                                        </div>
                                        <ul>
                                            <li><span>Tên :</span> {{ $address->name }}</li>
                                            <li><span>Số ĐT :</span> {{ $address->phone }}</li>
                                            <li><span>Email :</span> {{ $address->email }}</li>
                                            <li><span>Địa chỉ :</span> {{ $address->note }}, {{ $address->ward }},
                                                {{ $address->district }}, {{ $address->province }}</li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="wsus__order_details" id="sticky_sidebar">
                        <p class="wsus__product">Phương thức vận chuyển</p>
                        @foreach ($shippingMethods as $method)
                            @if ($method->type === 'Miển phí vận chuyển' && getCartTotal() >= $method->min_cost)
                                <div class="form-check">
                                    <input class="form-check-input shipping_method" type="radio" name="exampleRadios"
                                        id="exampleRadios1" value="{{ $method->id }}" data-id="{{ $method->cost }}">
                                    <label class="form-check-label" for="exampleRadios1">
                                        {{ $method->name }}
                                        <span>Phí: ({{ number_format($method->cost, 0, ',', '.') }} VNĐ)</span>
                                    </label>
                                </div>
                            @elseif ($method->type === 'Vẫn chuyển thường')
                                <div class="form-check">
                                    <input class="form-check-input shipping_method" type="radio" name="exampleRadios"
                                        id="exampleRadios1" value="{{ $method->id }}" data-id="{{ $method->cost }}">
                                    <label class="form-check-label" for="exampleRadios1">
                                        {{ $method->name }}
                                        <span>Phí: ({{ number_format($method->cost, 0, ',', '.') }} VNĐ)</span>
                                    </label>
                                </div>
                            @endif
                        @endforeach

                        <div class="wsus__order_details_summery">
                            <p>Tổng tiền sản phẩm: <span>{{ number_format(getCartTotal(), 0, ',', '.') }} VNĐ</span></p>
                            <p>Phí vận chuyển(+): <span id="shipping_fee">0</span></p>
                            <p>Giảm giá: <span id="discount">{{number_format(getCartDiscount(), 0, ',', '.')}} VNĐ</span></p>

                            <form id="coupon_form" class="d-flex">
                                <input type="text" placeholder="Mã giảm giá" name="coupon_code" value="{{session()->has('coupon') ? session()->get('coupon')['coupon_code'] : ''}}">
                                <button type="submit" class="common_btn btn">Dùng</button>
                            </form>
                            <p class="total"><b>Tổng tiền cần thanh toán:</b> <span><b id="total_amount"
                                        data-id="{{ getMainCartTotal() }}">{{ number_format(getMainCartTotal(), 0, ',', '.') }}
                                        VNĐ</b></span></p>
  
                        </div>
                        <div class="terms_area">
                            <div class="form-check">
                                <input class="form-check-input agree_term" type="checkbox" value=""
                                    id="flexCheckChecked3" checked>
                                <label class="form-check-label" for="flexCheckChecked3">
                                    Tôi đã đọc và đồng ý với <a href="#">điều khoản và dịch vụ *</a>
                                </label>
                            </div>
                        </div>
                        <form action="" id="checkOutForm">
                            <input type="hidden" name="shipping_method_id" value="" id="shipping_method_id">
                            <input type="hidden" name="shipping_address_id" value="" id="shipping_address_id">

                        </form>
                        <a href="" id="submitCheckoutForm" class="common_btn">Đặt hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="wsus__popup_address">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Thêm địa chỉ mới</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="wsus__check_form p-3">
                            <form action="{{ route('user.checkout.address.create') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Tên <b>*</b></label>
                                            <input type="text" placeholder="Tên" name="name">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Email</label>
                                            <input type="email" placeholder="Email" name="email">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Số điện thoại <b>*</b></label>
                                            <input type="text" placeholder="Số điện thoại" name="phone">
                                        </div>
                                    </div>
                                    {{-- @php
                                        dump($addresses);
                                    @endphp --}}
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label for="province">Tỉnh <b>*</b></label>
                                            <div class="wsus__topbar_select">
                                                <select class="select_2 province" id="province" name="province">
                                                    <option>Chọn Tỉnh</option>
                                                    @foreach ($addresses as $index => $province)
                                                        <option value="{{ $province['name'] }}">{{ $province['name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label for="district">Quận/Huyện <b>*</b></label>
                                            <div class="wsus__topbar_select">
                                                <select class="select_2 district" id="district" name="district">
                                                    <option value="">Chọn Quận/Huyện</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label for="ward">Phường/Xã <b>*</b></label>
                                            <div class="wsus__topbar_select">
                                                <select class="select_2 ward" id="ward" name="ward">
                                                    <option>Chọn Phường/Xã</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Ghi chú <b>*</b></label>
                                            <input type="text" placeholder="Số nhà, đường" name="note">
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <button type="submit" class="common_btn">Thêm</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--============================
                    CHECK OUT PAGE END
                ==============================-->
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function formatCurrency(amount) {
                return amount.toLocaleString('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).replace('₫', 'VNĐ');
            }

            $('input[type="radio"]').prop('checked', false);
            $('#shipping_method_id').val("");
            $('#shipping_address_id').val("");

            $('.shipping_method').on('click', function() {
                let shippingFee = $(this).data('id');
                let currentTotalAmount = $('#total_amount').data('id')
                let totalAmount = currentTotalAmount + shippingFee;

                $('#shipping_method_id').val($(this).val());
                $('#shipping_fee').text(formatCurrency(shippingFee));

                $('#total_amount').text(formatCurrency(totalAmount))
            })

            $('.shipping_address').on('click', function() {
                $('#shipping_address_id').val($(this).data('id'));
            })

            $('#submitCheckoutForm').on('click', function(e) {
                e.preventDefault();
                if ($('#shipping_method_id').val() == "") {
                    toastr.error('Vui lòng chọn hình thức vận chuyển');
                } else if ($('#shipping_address_id').val() == "") {
                    toastr.error('Vui lòng nhập địa chỉ nhận hàng');
                } else if (!$('.agree_term').prop('checked')) {
                    toastr.error('Vui lòng đọc và xác nhận điều khoản và dịch vụ');
                } else {
                    $.ajax({
                        url: "{{ route('user.checkout.form-submit') }}",
                        method: 'POST',
                        data: $('#checkOutForm').serialize(),
                        beforeSend: function() {
                            $('#submitCheckoutForm').html(
                                '<i class="fas fa-spinner fa-spin fa-1x"></i>')
                        },
                        success: function(data) {
                            if (data.status === 'success') {
                                $('#submitCheckoutForm').text('Place Order')
                                // redirect user to next page
                                window.location.href = data.redirect_url;
                            }
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    })
                }



            })

            $('.province').on('change', function() {
                var provinceName = $(this).val();

                $('#district').empty().append('<option value="">Chọn Quận/Huyện</option>');
                $('#ward').empty().append('<option value="">Chọn Phường/Xã</option>');

                $.ajax({
                    url: '{{ route('user.get-districts') }}',
                    method: 'GET',
                    data: {
                        province: provinceName
                    },
                    success: function(response) {
                        var districtsDropdown = $('#district');

                        districtsDropdown.empty();
                        districtsDropdown.append('<option value="">Chọn Quận/Huyện</option>');

                        $.each(response, function(index, district) {
                            districtsDropdown.append('<option value="' + district +
                                '">' + district + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.district').on('change', function() {
                var districtName = $(this).val();
                var provinceName = $('#province').val();

                $('#ward').empty().append('<option value="">Chọn Phường/Xã</option>');

                $.ajax({
                    url: '{{ route('user.get-wards') }}',
                    method: 'GET',
                    data: {
                        province: provinceName,
                        district: districtName
                    },
                    success: function(response) {
                        var wardsDropdown = $('#ward');

                        wardsDropdown.empty();
                        wardsDropdown.empty().append(
                            '<option value="">Chọn Phường/Xã</option>');

                        $.each(response, function(index, ward) {
                            wardsDropdown.append('<option value="' + ward + '">' +
                                ward + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('#coupon_form').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();

                $.ajax({
                    method: 'GET',
                    url: "{{ route('apply-coupon') }}",
                    data: formData,
                    success: function(data) {
                        if (data.status === 'error') {
                            toastr.error(data.message);
                        } else if (data.status === 'success') {
                            calculateCouponDiscount();
                            toastr.success(data.message);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                })
            });

            function calculateCouponDiscount() {
            $.ajax({
                method: 'GET',
                url: "{{ route('coupon-calculation') }}",
                success: function(data) {
                    if (data.status === 'success') {
                        $('#discount').text(formatCurrency(data.discount));

                        // Update the total amount
                        let currentTotalAmount = parseFloat($('#total_amount').data('id'));
                        let newTotalAmount = currentTotalAmount - parseFloat(data.discount);
                        $('#total_amount').text(formatCurrency(newTotalAmount)).data('id', newTotalAmount);
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

                
        });
    </script>
@endpush
