<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Order;

use Auth;
use Cart;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $productQuantity = $product->quantity;
        if($productQuantity === 0){
            return response(['status' => 'error', 'message' => 'Sản phẩm hiện đang hết hàng']);
        }elseif($productQuantity < $request->quantity){
            return response(['status' => 'error', 'message' => 'Số lượng sản phẩm của cửa hàng không đủ']);
        }elseif($request->quantity === null){
            return response(['status' => 'error', 'message' => 'Vui lòng nhập số lượng sản phẩm']);
        }
        $productPrice = 0;

        if(checkDiscount($product)){
            $productPrice = $product->offer_price;
        }else {
            $productPrice = $product->price;
        }
        $cartData = [];
        $cartData['id'] = $product->id;
        $cartData['name'] = $product->name;
        $cartData['qty'] = $request->quantity;
        $productQuantity = $productQuantity - $cartData['qty'];
        $cartData['weight'] = 10;
        $cartData['options']['image'] = $product->main_image;
        $cartData['price'] = $productPrice;
        Cart::add($cartData);

        return response(['status' => 'success', 'message' => 'Thêm vào giỏ hàng thành công!']);
    }

    public function cartDetails()
    {   
        if(Cart::count() === 0){
            Session::forget('coupon');
        }

        $cartItems = Cart::content();
        // dd($cartItems);
        return view('frontend.pages.cart-detail', compact('cartItems'));
    }

    public function getProductTotal($rowId)
    {
       $product = Cart::get($rowId);
       $total = $product->price * $product->qty;
       return $total;
    }

    public function cartTotal()
    {
        $total = 0;
        foreach(Cart::content() as $product){
            $total += $this->getProductTotal($product->rowId);
        }

        return $total;
    }
    
    
    public function updateProductQty(Request $request)
    {

        $productId = Cart::get($request->rowId)->id;
        $product = Product::findOrFail($productId);

        // check product quantity
        if($product->quantity === 0){
            return response(['status' => 'error', 'message' => 'Sản phẩm hiện đang hết hàng']);
        }elseif($product->quantity < $request->quantity){
            return response(['status' => 'error', 'message' => 'Số lượng sản phẩm của cửa hàng không đủ']);
        }

        Cart::update($request->rowId, $request->quantity);
        $productTotal = $this->getProductTotal($request->rowId);

        return response(['status' => 'success', 'message' => 'Số lượng sản phẩm đã được cập nhật!', 'product_total' => $productTotal]);
    }

    public function clearCart()
    {
        Cart::destroy();
        return response(['status' => 'success', 'message' => 'Giỏ hàng đã được xóa!']);
    }

    public function removeProduct($rowId)
    {
        Cart::remove($rowId);
        toastr('Sản phẩm đã được xóa khỏi giỏ hàng!', 'success', 'Success');
        return redirect()->back();
    }

    public function getCartCount()
    {
        return Cart::content()->count();
    }

    public function getCartProducts()
    {
        return Cart::content();
    }

    public function removeSidebarProduct(Request $request)
    {
        Cart::remove($request->rowId);
        
        if (Cart::count() === 0) {
            if (Session::has('coupon')) {
                Session::forget('coupon');
            }
        }
    
        return response(['status' => 'success', 'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng!']);
    }

    public function applyCoupon(Request $request)
    {
        if($request->coupon_code === null){
            return response(['status' => 'error', 'message' => 'Yêu cầu nhập mã giảm giá!']);
        }

        $coupon = Coupon::where(['code' => $request->coupon_code, 'status' => 1])->first();
        if($coupon === null){
            return response(['status' => 'error', 'message' => 'Mã giảm giá không tồn tại!']);
        }elseif($coupon->start_date > date('Y-m-d')){
            return response(['status' => 'error', 'message' => 'Mã giảm giá không tồn tại!']);
        }elseif($coupon->end_date < date('Y-m-d')){
            return response(['status' => 'error', 'message' => 'Mã giảm giá đã hết hạn sử dụng!']);
        }elseif($coupon->quantity === 0){
            return response(['status' => 'error', 'message' => 'Mã giảm giá đã hết!']);
        }

        $userOrders = Order::where('user_id', Auth::id())
            ->where('coupon', $request->coupon_code)
            ->count();

        if ($userOrders >= $coupon->max_use) {
            return response(['status' => 'error', 'message' => 'Bạn đã hết lượt sử dụng mã giảm giá!']);
        }

        if($coupon->discount_type === 'Giá tiền'){
            Session::put('coupon', [
                'coupon_id' => $coupon->id,
                'coupon_name' => $coupon->name,
                'coupon_code' => $coupon->code,
                'discount_type' => 'Giá tiền',
                'discount' => $coupon->discount,
            ]);
        }elseif ($coupon->discount_type === 'Tỷ lệ phần trăm') {
            Session::put('coupon', [
                'coupon_id' => $coupon->id,
                'coupon_name' => $coupon->name,
                'coupon_code' => $coupon->code,
                'discount_type' => 'Tỷ lệ phần trăm',
                'discount' => $coupon->discount,
            ]);
        }

        return response(['status' => 'success', 'message' => 'Mã giảm giá được áp dụng!']);
    }

    public function couponCalculation()
    {
        if(Session::has('coupon')){
            $coupon = Session::get('coupon');
            $subTotal = getCartTotal();
            if($coupon['discount_type'] === 'Giá tiền'){
                $discount = $coupon['discount'];
                $total = $subTotal - $discount;
            } else if($coupon['discount_type'] === 'Tỷ lệ phần trăm'){
                $discount = $subTotal * ($coupon['discount'] / 100);
                $total = $subTotal - $discount;
            }
            return response(['status' => 'success', 'cart_total' => $total, 'discount' => $discount]);
        } else {
            $total = getCartTotal();
            return response(['status' => 'success', 'cart_total' => $total, 'discount' => 0]);
        }
    }
    


}
