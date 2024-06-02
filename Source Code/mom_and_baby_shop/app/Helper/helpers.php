<?php

function setActive(array $route){
    if(is_array($route)){
        foreach($route as $r){
            if(request()->routeIs($r)){
                return 'active';
            }
        }
    }
}

function checkDiscount($product){
    $currentDate = date('Y-m-d');
    if($product->price > 0 && $currentDate >= $product->offer_start_date && $currentDate <= $product->offer_end_date){
        return true;    
    }
    return false;
}

function calculateDiscountPercent($originalPrice, $discountPrice) {
    $discountAmount = $originalPrice - $discountPrice;
    $discountPercent = ($discountAmount / $originalPrice) * 100;

    return round($discountPercent);
}

function productType($type) {
    switch ($type) {
        case 'new_arrival':
            return 'Mới';
            break;
        case 'featured_product':
            return 'Đặc sắc';
            break;
        case 'top_product':
            return 'Hàng đầu';
            break;

        case 'best_product':
            return 'Tốt nhất';
            break;

        default:
            return '';
            break;
    }
}

function getCartTotal(){
    $total = 0;
    foreach(\Cart::content() as $product){
        $total += ($product->price + $product->options->variants_total) * $product->qty;
    }
    return $total;
}

/** get payable total amount */
function getMainCartTotal(){
    if(Session::has('coupon')){
        $coupon = Session::get('coupon');
        $subTotal = getCartTotal();
        if($coupon['discount_type'] === 'Giá tiền'){
            $total = $subTotal - $coupon['discount'];
            return $total;
        }elseif($coupon['discount_type'] === 'Tỷ lệ phần trăm'){
            $discount = $subTotal - ($subTotal * $coupon['discount'] / 100);
            $total = $subTotal - $discount;
            return $total;
        }
    }else {
        return getCartTotal();
    }
}

/** get cart discount */
function getCartDiscount(){
    if(Session::has('coupon')){
        $coupon = Session::get('coupon');
        $subTotal = getCartTotal();
        if($coupon['discount_type'] === 'Giá tiền'){
            return $coupon['discount'];
        }elseif($coupon['discount_type'] === 'Tỷ lệ phần trăm'){
            $discount = $subTotal - ($subTotal * $coupon['discount'] / 100);
            return $discount;
        }
    }else {
        return 0;
    }
}

function getShippingFee(){
    if(Session::has('shipping_method')){
        return Session::get('shipping_method')['cost'];
    }else {
        return 0;
    }
}

function getFinalPayableAmount(){
    return  getMainCartTotal() + getShippingFee();
}

function limitText($text, $limit = 20)
{
    return \Str::limit($text, $limit);
}