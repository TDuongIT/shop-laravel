<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShippingRule;
use App\Models\UserAddress;
use App\Models\Product;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Cart;



class CheckOutController extends Controller
{
    public function index()
    {
        if(Cart::count() > 0){
            $addressUser = UserAddress::where('user_id', Auth::user()->id)->get();
            $addresses = json_decode(Storage::get('vietnam-provinces.json'), true);
            $shippingMethods = ShippingRule::where('status', 1)->get();
            // foreach (\Cart::content() as $item) {
            //     $product = Product::find($item->id);
            //     if ($product && $product->quantity < $item->qty) {
            //         toastr('Số lượng sản phẩm ' . $product->name . ' vượt quá số lượng còn lại trong kho!', 'error', 'Lỗi');
            //         return redirect()->back();
            //     }
            // }
            return view('frontend.pages.checkout', compact('addressUser','addresses', 'shippingMethods'));
        }
        toastr('Giỏ hàng đang trống, không thể thực thanh toán!', 'error', 'Lỗi');
        return redirect()->back();

    }

    public function createAddress(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:200'],
            'email' => ['required', 'max:200', 'email'],
            'phone' => ['required', 'max:200'],
            'province' => ['required', 'max:200'],
            'district' => ['required', 'max:200'],
            'ward' => ['required', 'max:200'],
            'note' => ['required'],
        ]);

        $address = new UserAddress();
        $address->user_id = Auth::user()->id;
        $address->name = $request->name;
        $address->email = $request->email;
        $address->phone = $request->phone;
        $address->province = $request->province;
        $address->district = $request->district;
        $address->ward = $request->ward;
        $address->note = $request->note;
        $address->save();

        toastr('Thêm địa chỉ thành công!', 'success', 'Success');

        return redirect()->back();

    }

    public function checkOutFormSubmit(Request $request)
    {
       $request->validate([
        'shipping_method_id' => ['required', 'integer'],
        'shipping_address_id' => ['required', 'integer'],
       ]);

       $shippingMethod = ShippingRule::findOrFail($request->shipping_method_id);
       if($shippingMethod){
           Session::put('shipping_method', [
                'id' => $shippingMethod->id,
                'name' => $shippingMethod->name,
                'type' => $shippingMethod->type,
                'cost' => $shippingMethod->cost
           ]);
       }
       $address = UserAddress::findOrFail($request->shipping_address_id)->toArray();
       if($address){
           Session::put('address', $address);
       }

       return response(['status' => 'success', 'redirect_url' => route('user.payment')]);
    }
}
