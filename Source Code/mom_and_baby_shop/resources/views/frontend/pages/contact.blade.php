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
                        <h4>Liên Hệ</h4>
                        <ul>
                            <li><a href="#">Trang chủ</a></li>
                            <li><a href="#">Liên Hệ</a></li>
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
        BLOGS PAGE START
    ==============================-->
    <section id="wsus__blogs">
        <div class="container text-center">
            <h3>Hệ thống siêu thị mẹ và bé</h3>
            <p class="mt-3">Đường dây nóng: 0866617623</p>
            <h5 class="mt-3">Hãy liên hệ với chúng tôi nếu có bất cứ thắc mắc gì cần giải đáp</h5>
            <div class="d-flex justify-content-center align-items-center mt-3">
                <a href="https://www.facebook.com/messages/e2ee/t/24232874673025516" class="mx-2"><img class="img-fluid" src="{{asset('frontend/images/messenger.png')}}" alt="Messenger" style="width: 40px;"></a>
                <a href="https://zalo.me/0866617623" class="mx-2"><img class="img-fluid" src="{{asset('frontend/images/zalo.png')}}" alt="Zalo" style="width: 50px;"></a>
            </div>
        </div>
    </section>
    <!--============================
        BLOGS PAGE END
    ==============================-->
@endsection
