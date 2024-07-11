@php
    $address = isset($order) ? json_decode($order->order_address) : null;
@endphp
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
                        <h4>Đặt hàng thành công</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">home</a></li>
                            <li><a href="javascript:;">Đặt hàng thành công</a></li>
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
        PAYMENT PAGE START
    ==============================-->
    <section id="wsus__cart_view">
        <div class="container">
            <div class="wsus__pay_info_area">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1>Đặt hàng thành công!</h1>
                        <p>Cảm ơn bạn đã mua sắm tại cửa hàng của chúng tôi. Đơn hàng của bạn đã được đặt thành công.</p>
                        @if($order)
                            <p>Mã đơn hàng: <strong>{{ $order->invocie_id }}</strong></p>
                            <p>Ngày đặt hàng: <strong>{{ $order->created_at->format('d/m/Y') }}</strong></p>
                            <p>Tổng giá trị: <strong>{{ number_format($order->amount, 0, ',', '.') }} VND</strong></p>
                            <p>Phương thức thanh toán: <strong>{{ $order->payment_method }}</strong></p>
                            @if($address)
                                <p>Địa chỉ nhận hàng: <strong>{{ $address->note }}, {{$address->ward }},{{ $address->district }}, {{ $address->province }} </strong></p>
                            @endif
                        @endif
                        <a href="{{ route('home') }}" class="add_cart btn">Tiếp tục mua sắm</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        PAYMENT PAGE END
    ==============================-->
@endsection
