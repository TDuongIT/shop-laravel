@php
    $address = json_decode($order->order_address);
    $shipping = json_decode($order->shpping_method);
    $coupon = json_decode($order->coupon);
@endphp

@extends('frontend.dashboard.layouts.master')


@section('content')
    <!--=============================
            DASHBOARD START
          ==============================-->
    <section id="wsus__dashboard">
        <div class="container-fluid">
            @include('frontend.dashboard.layouts.sidebar')

            <div class="row">
                <div class="col-xl-9 col-xxl-10 col-lg-9 ms-auto">
                    <div class="dashboard_content mt-2 mt-md-0">
                        <h3><i class="far fa-user"></i> Chi tiết đơn hàng</h3>
                        <div class="wsus__dashboard_profile">

                            <!--============================
                                INVOICE PAGE START
                            ==============================-->
                            <section id="" class="invoice-print">
                                <div class="">
                                    <div class="wsus__invoice_area">
                                        <div class="wsus__invoice_header">
                                            <div class="wsus__invoice_content">
                                                <div class="row">
                                                    <div class="col-xl-6 col-md-6 mb-5 mb-md-0">
                                                        <div class="wsus__invoice_single">
                                                            <h5>Thông tin nhận hàng</h5>
                                                            <h6>{{ $address->name }}</h6>
                                                            <p>{{ $address->email }}</p>
                                                            <p>{{ $address->phone }}</p>
                                                            <p>{{ $address->note }}, {{ $address->ward }},
                                                                {{ $address->district }}, {{ $address->province }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6 col-md-6">
                                                        <div class="wsus__invoice_single text-md-end">
                                                            <h5>Mã đơn hàng: #{{ $order->invocie_id }}</h5>
                                                            <h6>Trạng thái đơn hàng:
                                                                {{ config('order_status.order_status_admin')[$order->order_status]['status'] }}
                                                            </h6>
                                                            <p>Phương thức thanh toán: {{ $order->payment_method }}</p>
                                                            <p>Trạng thái thanh toán: 
                                                                {{ $order->payment_status == 1 ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="wsus__invoice_description">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <tr>
                                                            <th class="name">
                                                                Sản phẩm
                                                            </th>


                                                            <th class="amount">
                                                                Đơn giá
                                                            </th>

                                                            <th class="quentity">
                                                                Số lượng
                                                            </th>
                                                            <th class="total">
                                                                Thành tiền
                                                            </th>
                                                            <th></th>
                                                            <th></th>
                                                            <th></th>
                                                        </tr>
                                                        @foreach ($order->orderProducts as $product)
                                                            <tr>
                                                                <td class="name">
                                                                    <p>{{ $product->product_name }}</p>
                                                                </td>
                                                                <td class="amount">
                                                                    <p>{{number_format($product->price, 0, ',', '.')}} VNĐ</p>
                                                                </td>
                                                                <td class="quentity">
                                                                    {{ $product->qty }}
                                                                </td>
                                                                <td class="total">
                                                                    {{number_format(($product->price * $product->qty), 0, ',', '.')}} VNĐ
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="wsus__invoice_footer">
                                            <p><span>Tổng tiền:</span> 
                                                {{number_format($order->sub_total, 0, ',', '.')}} VNĐ</p>
                                            <p><span>Phí vận chuyển(+):</span>
                                                {{@number_format($shipping->cost, 0, ',', '.')}} VNĐ </p>
                                            <p><span>Giảm giá(-):</span>
                                                {{@number_format(($coupon->discount ? @$coupon->discount : 0), 0, ',', '.')}} VNĐ</p>
                                            <p><span>Tổng tiền đơn hàng :</span>
                                                {{number_format($order->amount, 0, ',', '.')}} VNĐ</p>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!--============================
                                INVOICE PAGE END
                            ==============================-->
                            @if ($order->payment_method != "VNPAY")
                                <div class="col">
                                    <div class="mt-5 float-end">
                                        <a href="{{route('user.orders.cancel', $order->id)}}" class="btn btn-warning cancel-order">Huỷ đơn đặt hàng</a>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--=============================
            DASHBOARD START
          ==============================-->
@endsection
{{-- 
@push('scripts')
    <script>

    </script>
@endpush --}}
