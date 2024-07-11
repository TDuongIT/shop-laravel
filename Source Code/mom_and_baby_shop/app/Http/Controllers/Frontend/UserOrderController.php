<?php

namespace App\Http\Controllers\Frontend;

use App\DataTables\UserOrderDataTable;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;

use Illuminate\Http\Request;

class UserOrderController extends Controller
{
    public function index(UserOrderDataTable $dataTable)
    {
        return $dataTable->render('frontend.dashboard.order.index');
    }

    public function show(string $id)
    {
        $order = Order::findOrFail($id);
        return view('frontend.dashboard.order.show', compact('order'));
    }
    public function cancelOrder(string $id)
    {
        $order = Order::findOrFail($id);
        $orderDetails = OrderProduct::where('order_id', $order->id)->get();
        if ($order->order_status === 'pending') {
            foreach ($orderDetails as $orderDetail) {
                $product = Product::findOrFail($orderDetail->product_id);
                $product->quantity += $orderDetail->qty;
                $product->save();   
            }
            $order->order_status = 'canceled';
            $order->save();
            return response(['status' => 'success', 'message' => 'Hủy đơn hàng thành công!']);
        }elseif ($order->order_status === 'canceled') {
            return response(['status' => 'error', 'message' => 'Đơn hàng đã được hủy trước đó!']);
        }

        return response(['status' => 'error', 'message' => 'Đơn hàng đã được chuẩn bị, không thể hủy']);
        
    }
}
