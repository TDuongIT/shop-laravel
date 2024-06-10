<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="index.html">Stisla</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="index.html">St</a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="dropdown">
                <a href="{{route('admin.dashboard')}}" class="nav-link "><i class="fas fa-fire"></i><span>Dashboard</span></a>

            </li>
            <li class="menu-header">Starter</li>
            {{-- <li class="dropdown">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                    <span>Layout</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="layout-default.html">Default Layout</a></li>
                    <li><a class="nav-link" href="layout-transparent.html">Transparent Sidebar</a></li>
                    <li><a class="nav-link" href="layout-top-navigation.html">Top Navigation</a></li>
                </ul>
            </li> --}}
            <li class="dropdown {{setActive([
                'admin.category.*',
                'admin.sub-category.*',
                'admin.child-category.*'
            ])}}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                    <span>Quản lý danh mục</span></a>
                <ul class="dropdown-menu">
                    <li class="{{setActive(['admin.category.*'])}}"><a class="nav-link" href="{{route('admin.category.index')}}">Danh mục</a></li>
                    <li class="{{setActive(['admin.sub-category.*'])}}"><a class="nav-link" href="{{route('admin.sub-category.index')}}">Danh mục phụ</a></li>
                    <li class="{{setActive(['admin.child-category.*'])}}"><a class="nav-link" href="{{route('admin.child-category.index')}}">Danh mục con</a></li>

                </ul>
            </li>

            <li class="dropdown {{setActive([
                'admin.brand.*',
                'admin.products.*',
            ])}}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                    <span>Quản lý sản phẩm</span></a>
                <ul class="dropdown-menu">
                    <li class="{{setActive(['admin.brand.*'])}}"><a class="nav-link" href="{{route('admin.brand.index')}}">Thương hiệu</a></li>
                    <li class="{{setActive(['admin.products.*'])}}"><a class="nav-link" href="{{route('admin.products.index')}}">Sản phẩm</a></li>
                    
                </ul>
            </li>

            <li
            class="dropdown {{ setActive([
                'admin.order.*',
                // 'admin.pending-orders',
                // 'admin.processed-orders',
                // 'admin.dropped-off-orders',
                // 'admin.shipped-orders',
                // 'admin.out-for-delivery-orders',
                // 'admin.delivered-orders',
                // 'admin.canceled-orders',
            ]) }}">

            <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-cart-plus"></i>
                <span>Quản lý đơn hàng</span></a>
            <ul class="dropdown-menu">
                <li class="{{ setActive(['admin.order.*']) }}"><a class="nav-link"
                        href="{{ route('admin.order.index') }}">Tất cả đơn hàng</a></li>
                {{-- <li class="{{ setActive(['admin.pending-orders']) }}"><a class="nav-link"
                        href="{{ route('admin.pending-orders') }}">Đơn hàng đang chờ xử lý</a></li>
                <li class="{{ setActive(['admin.processed-orders']) }}"><a class="nav-link"
                        href="{{ route('admin.processed-orders') }}">Đơn hàng đã được xử lý</a></li>
                <li class="{{ setActive(['admin.dropped-off']) }}"><a class="nav-link"
                        href="{{ route('admin.dropped-off-orders') }}">All Dropped Off Orders</a></li>

                <li class="{{ setActive(['admin.shipped-orders']) }}"><a class="nav-link"
                        href="{{ route('admin.shipped-orders') }}">Đơn hàng đã vận chuyển</a></li> --}}
                {{-- <li class="{{ setActive(['admin.out-for-delivery-orders']) }}"><a class="nav-link"
                        href="{{ route('admin.out-for-delivery-orders') }}">All Out For Delivery Orders</a></li> --}}

{{-- 
                <li class="{{ setActive(['admin.delivered-orders']) }}"><a class="nav-link"
                        href="{{ route('admin.delivered-orders') }}">Đơn hàng đã giao</a></li>

                <li class="{{ setActive(['admin.canceled-orders']) }}"><a class="nav-link"
                        href="{{ route('admin.canceled-orders') }}">Đơn hàng bị hủy</a></li> --}}

            </ul>
        </li>


            <li class="dropdown {{setActive([
                'admin.coupons.*',
                'admin.flash-sale.index',
                'admin.shipping-rule.*',
                'admin.slider.*'
            ])}}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                    <span>Quản lý thương mại</span></a>
                <ul class="dropdown-menu">
                    <li class="{{setActive(['admin.flash-sale.index'])}}"><a class="nav-link" href="{{route('admin.flash-sale.index')}}">Sản phẩm giảm giá</a></li>
                    <li class="{{setActive(['admin.coupons.*'])}}"><a class="nav-link" href="{{route('admin.coupons.index')}}">Mã giảm giá</a></li>
                    <li class="{{setActive(['admin.shipping-rule.*'])}}"><a class="nav-link" href="{{route('admin.shipping-rule.index')}}">Phí vận chuyển</a></li>
                    <li class="{{setActive(['admin.slider.*'])}}"><a class="nav-link" href="{{route('admin.slider.index')}}">Slider</a></li>
                </ul>
            </li>



            <li class="dropdown {{setActive([
                'admin.reviews.*',
                'admin.blog-comments.index'
            ])}}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i>
                    <span>Quản lý đánh giá</span></a>
                <ul class="dropdown-menu">
                    <li class="{{setActive(['admin.reviews.*'])}}"><a class="nav-link" href="{{route('admin.reviews.index')}}">Đánh giá sản phẩm</a></li>
                    <li class="{{ setActive(['admin.blog-comments.index']) }}"><a class="nav-link"
                        href="{{ route('admin.blog-comments.index') }}">Bình luận bài viết</a></li>
                </ul>
            </li>
            <li
                class="dropdown {{ setActive(['admin.blog-category.*','admin.blog.*']) }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i
                        class="fab fa-blogger-b"></i> <span>Quản lý bài viết</span></a>
                <ul class="dropdown-menu">
                    <li class="{{ setActive(['admin.blog-category.*']) }}"><a class="nav-link"
                            href="{{ route('admin.blog-category.index') }}">Danh mục bài viết</a></li>
                    <li class="{{ setActive(['admin.blog.*']) }}"><a class="nav-link"
                        href="{{ route('admin.blog.index') }}">Bài viết</a></li>
                </ul>
            </li>

            <li><a class="nav-link {{ setActive(['admin.revenue.index']) }}"
                href="{{ route('admin.revenue.index') }}"><i class="fas fa-user"></i>
                <span>Thống kê</span></a></li>

            <li
                class="dropdown {{ setActive([
                    'admin.customer.index',
                    'admin.manage-user.index',
                ]) }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-users"></i>
                    <span>Quản lý người dùng</span></a>
                <ul class="dropdown-menu">
                    <li class="{{ setActive(['admin.customer.index']) }}"><a class="nav-link"
                            href="{{ route('admin.customer.index') }}">Khách hàng</a></li>
                    <li class="{{ setActive(['admin.manage-user.index']) }}"><a class="nav-link"
                        href="{{ route('admin.manage-user.index') }}">Tạo tài khoản</a></li>

                </ul>
            </li>
            {{-- <li><a class="nav-link" href="blank.html"><i class="far fa-square"></i> <span>Blank Page</span></a></li> --}}

        </ul>

    </aside>
</div>
