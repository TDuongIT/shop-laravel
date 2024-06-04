
<div class="tab-pane fade" id="v-pills-vnpay" role="tabpanel" aria-labelledby="v-pills-home-tab">
    <div class="row">
        <div class="col-xl-12 m-auto">
            <div class="wsus__payment_area">
                <form action="{{ route('user.vnpay.payment') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link common_btn text-center">Đặt hàng</button>
                </form>
            </div>
        </div>
    </div>
</div>
