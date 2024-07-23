<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CodSetting;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    public function index()
    {
        if(!Session::has('address')){
            return redirect()->route('user.checkout');
        }
        return view('frontend.pages.payment');
    }

    public function paymentSuccess()
    {
        $order = Order::where('user_id', Auth::id())->latest()->first();
        return view('frontend.pages.payment-success', compact('order'));
    }

    public function storeOrder($paymentMethod, $paymentStatus, $paidAmount)
    {

        $order = new Order();
        $order->invocie_id = rand(1, 999999);
        $order->user_id = Auth::user()->id;
        $order->sub_total = getCartTotal();
        $order->amount =  getFinalPayableAmount();
        $order->product_qty = \Cart::content()->count();
        $order->payment_method = $paymentMethod;
        $order->payment_status = $paymentStatus;
        $order->order_address = json_encode(Session::get('address'));
        $order->shpping_method = json_encode(Session::get('shipping_method'));
        $couponOrder = Session::get('coupon');
        $order->coupon = $couponOrder ? $couponOrder['coupon_code'] : ''; 
        if ($couponOrder && isset($couponOrder['coupon_id'])) {
            $coupon = Coupon::findOrFail($couponOrder['coupon_id']);
            $coupon->quantity = $coupon->quantity - 1;
            $coupon->total_used = $coupon->total_used + 1;
            $coupon->save();
        }
    
        $order->order_status = 'pending';
        $order->save();

        foreach(\Cart::content() as $item){
            $product = Product::find($item->id);
            $orderProduct = new OrderProduct();
            $orderProduct->order_id = $order->id;
            $orderProduct->product_id = $product->id;
            $orderProduct->product_name = $product->name;
            $orderProduct->price = $item->price;
            $orderProduct->qty = $item->qty;
            $orderProduct->save();

            $updatedQty = ($product->quantity - $item->qty);
            $product->quantity = $updatedQty;
            $product->save();
        }

    }

    public function clearSession()
    {
        \Cart::destroy();
        Session::forget('address');
        Session::forget('shipping_method');
        Session::forget('coupon');
    }

    public function payWithVnPay(Request $request)
    {
        $vnp_TmnCode = "XQD7HETC"; 
        $vnp_HashSecret = "986GSPEQ0VW3ZU76TOVRVQ3XG5E48IOL"; 
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = route('user.vnpay-payment.success'); 
        $vnp_TxnRef = time(); 
        $vnp_OrderInfo = "Thanh toán hóa đơn";
        $vnp_OrderType = "billpayment";
        $vnp_Amount = getFinalPayableAmount() * 100; 
        $vnp_Locale = "vn";
        $vnp_BankCode = "";
        $vnp_IpAddr = request()->ip();
    
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );
    
        if (isset($vnp_BankCode) && $vnp_BankCode != "") {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }
    
        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }
    
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url = $vnp_Url . "?" . $query . 'vnp_SecureHash=' . $vnpSecureHash;

    
        return redirect($vnp_Url);
    }

    public function paymentVnPaySuccess(Request $request)
    {
        $vnp_HashSecret = "986GSPEQ0VW3ZU76TOVRVQ3XG5E48IOL"; 
        $inputData = $request->all();
    
        $vnp_SecureHash = $inputData['vnp_SecureHash'];
        unset($inputData['vnp_SecureHashType']);
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $hashData = "";
        foreach ($inputData as $key => $value) {
            $hashData .= urlencode($key) . "=" . urlencode($value) . '&';
        }
        $secureHash = hash_hmac('sha512', rtrim($hashData, '&'), $vnp_HashSecret);
    
        if ($secureHash == $vnp_SecureHash) {
            if ($inputData['vnp_ResponseCode'] == '00') {
                $this->storeOrder('VNPAY', 1, $inputData['vnp_Amount'] / 100);
                $order = Order::where('user_id', Auth::id())->latest()->first(); 
                $this->clearSession();
                return view('frontend.pages.payment-success', compact('order'));
            } else {
                return view('frontend.pages.payment-failure');
            }
        } else {
            return view('frontend.pages.payment-failure');
        }
    }
    

    public function payWithCod(Request $request)
    {
        $total = getFinalPayableAmount();
        $payableAmount = round($total, 2);
        $this->storeOrder('COD', 0, $payableAmount);
        $this->clearSession();

        return redirect()->route('user.payment.success');
            

    }

    

}
