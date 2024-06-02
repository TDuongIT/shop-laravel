<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // add product into cart
        $(document).on('submit', '.shopping-cart-form', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                method: 'POST',
                data: formData,
                url: "{{ route('add-to-cart') }}",
                success: function(data) {
                    if(data.status === 'success'){
                        getCartCount()
                        fetchSidebarCartProducts()
                        $('.mini_cart_actions').removeClass('d-none');
                        toastr.success(data.message);
                    }else if (data.status === 'error'){
                        toastr.error(data.message);
                    }
                },
                error: function(data) {

                }
            })
        });

        function getCartCount() {
            $.ajax({
                method: 'GET',
                url: "{{ route('cart-count') }}",
                success: function(data) {
                    $('#cart-count').text(data);
                },
                error: function(data) {

                }
            })
        }

        

        function fetchSidebarCartProducts() {
            $.ajax({
                method: 'GET',
                url: "{{ route('cart-products') }}",
                success: function(data) {
                    console.log(data);
                    $('.mini_cart_wrapper').html("");
                    var html = '';

                    for (let item in data) {
                        let product = data[item];
                        let formattedPrice = Number(product.price).toLocaleString('vi-VN', {
                            style: 'currency',
                            currency: 'VND'
                        }).replace('₫', 'VNĐ');
                        html += `
                        <li id="mini_cart_${product.rowId}">
                            <div class="wsus__cart_img">
                                <a href="{{ url('product-detail') }}/${product.id}"><img src="{{ asset('/') }}${product.options.image}" alt="product" class="img-fluid w-100"></a>
                                <a class="wsis__del_icon remove_sidebar_product" data-id="${product.rowId}" href=""><i class="fas fa-minus-circle"></i></a>
                            </div>
                            <div class="wsus__cart_text">
                                <a class="wsus__cart_title" href="{{ url('product-detail') }}/${product.id}">${product.name}</a>
                                <p>${formattedPrice}</p>
                                <small>Số lượng: ${product.qty}</small>
                            </div>
                        </li>`
                    }
                    $('.mini_cart_wrapper').html(html);
                    getSidebarCartSubtoal();

                },
                error: function(data) {

                }
            })
        }

        

        $('body').on('click', '.remove_sidebar_product', function(e) {
            e.preventDefault()
            let rowId = $(this).data('id');
            $.ajax({
                method: 'POST',
                url: "{{ route('cart.remove-sidebar-product') }}",
                data: {
                    rowId: rowId
                },
                success: function(data) {

                    let productId = '#mini_cart_' + rowId;
                    $(productId).remove()
                    getSidebarCartSubtoal();

                    if ($('.mini_cart_wrapper').find('li').length === 0) {
                        console.log('hello');
                        $('.mini_cart_actions').addClass('d-none');
                        $('.mini_cart_wrapper').html(
                            '<li class="text-center">Giỏ hàng trống!</li>');
                    }
                    getCartCount()

                    toastr.success(data.message)
                },
                error: function(data) {
                    console.log(data);
                }
            })
        })

        function getSidebarCartSubtoal() {
            $.ajax({
                method: 'GET',
                url: "{{ route('cart.sidebar-product-total') }}",
                success: function(data) {
                    dataFormat = Number(data).toLocaleString('vi-VN', {
                        style: 'currency',
                        currency: 'VND'
                    }).replace('₫', 'VNĐ');
                    $('#mini_cart_subtotal').text(dataFormat);
                },
                error: function(data) {

                }
            })
        }
        $(document).ready(function() {
    $('.filter-btn').click(function() {
        var filter = $(this).data('filter');
        $.ajax({
            url: '/products/type/' + filter,
            method: 'GET',
            success: function(response) {
                var productList = '';
                
                $.each(response, function(index, product) {
                    let formattedPrice = Number(product.price).toLocaleString('vi-VN', {
                        style: 'currency',
                        currency: 'VND'
                    }).replace('₫', 'VNĐ');
                    
                    let productDetailUrl = '/product-detail/' + product.id;
                    
                    productList += `
                        <div class="col-xl-2 col-6 col-sm-6 col-md-4 col-lg-3 ${product.product_type}">
                            <a class="wsus__hot_deals__single" href="${productDetailUrl}">
                                <div class="wsus__hot_deals__single_img">
                                    <img src="${product.main_image}" alt="${product.name}" class="img-fluid w-100">
                                </div>
                                <div class="wsus__hot_deals__single_text">
                                    <h5 class="d-inline-block text-truncate text-ellipsis" style="max-width: 150px;" data-toggle="tooltip" data-placement="top" title="${product.name}">${product.name}</h5>
                                    <p class="wsus__rating">
                                        ${renderRating(product.reviews_avg)}
                                    </p>
                                    <p class="wsus__tk">${formattedPrice}</p>
                                </div>
                            </a>
                        </div>`;
                });
                $('#product-list').html(productList);
                $('.filter-btn').removeClass('active');
                $('[data-filter="' + filter + '"]').addClass('active');
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });

    function renderRating(rating) {
        var stars = '';
        for (var i = 1; i <= 5; i++) {
            if (i <= Math.round(rating)) {
                stars += '<i class="fas fa-star"></i>';
            } else {
                stars += '<i class="far fa-star"></i>';
            }
        }
        return stars;
    }
});



    })
</script>
