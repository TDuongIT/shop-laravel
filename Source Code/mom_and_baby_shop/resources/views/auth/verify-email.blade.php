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
                        <h4>đăng nhập / đăng ký</h4>
                        <ul>
                            <li><a href="#">trang chủ</a></li>
                            <li><a href="#">đăng nhập / đăng ký</a></li>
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
       LOGIN/REGISTER PAGE START
    ==============================-->
    <section id="wsus__login_register">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 m-auto">
                    <div class="wsus__login_reg_area">
                        <div class="tab-content" id="pills-tabContent2">
                            <div class="col-xl-10 m-auto">
                                @if (auth()->user() && !auth()->user()->hasVerifiedEmail())
                                    <div class="alert alert-warning df">
                                        <h5 class="text-center">Vui lòng xác thực địa chỉ email của bạn.</h5>
                                        <form method="POST" class="d-flex justify-content-center" action="{{ route('verification.send') }}">
                                            @csrf
                                            <button class="btn common_btn mt-4" type="submit">Gửi lại email xác thực</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
       LOGIN/REGISTER PAGE END
    ==============================-->

@endsection