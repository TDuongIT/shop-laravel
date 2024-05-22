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
    if($product->offer_price > 0 && $currentDate >= $product->offer_start_date && $currentDate <= $product->offer_end_date){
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
        $total += $product->price * $product->qty;
    }
    // Format the total amount in VND
    $formattedTotal = number_format($total, 0, ',', '.') . ' VND';
    return $formattedTotal;
}
