<div class="dashboard_sidebar">
    {{-- <span class="close_icon">
      <i class="far fa-bars dash_bar"></i>
      <i class="far fa-times dash_close"></i>
    </span> --}}
    {{-- <a href="dsahboard.html" class="dash_logo"><img src="images/logo.png" alt="logo" class="img-fluid"></a> --}}
    <ul class="dashboard_link">
      <li><a class="" href="{{route('home')}}"><i class="fas fa-tachometer"></i>Trang chủ</a></li>
      <li><a class="{{setActive(['user.profile'])}}" class="active" href="{{route('user.profile')}}"><i class="far fa-user"></i> Thông tin tài khoản</a></li>
      <li><a class="{{setActive(['user.orders.*'])}}" href="{{route('user.orders.index')}}"><i class="fas fa-list-ul"></i> Đơn hàng của tôi</a></li>
      <li><a class="{{setActive(['user.address.*'])}}" href="{{route('user.address.index')}}"><i class="fal fa-gift-card"></i> Địa chỉ nhận hàng</a></li>
      
      <!-- Authentication -->

    </ul>
  </div>