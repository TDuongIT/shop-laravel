<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Cart;
class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        if($product->quantity === 0){
            return response(['status' => 'error', 'message' => 'Sản phẩm hiện đang hết hàng']);
        }elseif($product->quantity < $request->quantity){
            return response(['status' => 'error', 'message' => 'Số lượng sản phẩm của cửa hàng không đủ']);
        }
        $productPrice = 0;

        if(checkDiscount($product)){
            $productPrice = $product->price;
        }else {
            $productPrice = $product->offer_price;
        }
        $cartData = [];
        $cartData['id'] = $product->id;
        $cartData['name'] = $product->name;
        $cartData['qty'] = $request->quantity;
        $cartData['weight'] = 10;
        $cartData['options']['image'] = $product->main_image;
        $cartData['price'] = $productPrice;
        Cart::add($cartData);

        return response(['status' => 'success', 'message' => 'Thêm vào giỏ hàng thành công!']);
    }

    public function cartDetails()
    {
        $cartItems = Cart::content();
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

        return response(['status' => 'success', 'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng!']);
    }

}
