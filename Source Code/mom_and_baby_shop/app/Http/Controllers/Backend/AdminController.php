<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $orders = Order::all();
        //Doanh thu tuần này
        $currentWeek = date('M');
        $weeklyOrders = $orders->filter(function ($order) use ($currentWeek) {
            return date('M', strtotime($order->created_at)) === $currentWeek;
        });
        $weeklyRevenue = $weeklyOrders->where('payment_status', 1)->sum('amount');

        //Doanh thu tuần trước
        // Tính toán ngày bắt đầu và ngày kết thúc của tuần trước
        $startOfLastWeek = date('Y-m-d', strtotime('last week monday'));
        $endOfLastWeek = date('Y-m-d', strtotime('last week sunday'));
        
        // Lọc các đơn hàng thuộc tuần trước
        $lastWeekOrders = $orders->filter(function ($order) use ($startOfLastWeek, $endOfLastWeek) {
            $orderDate = date('Y-m-d', strtotime($order->created_at));
            return $orderDate >= $startOfLastWeek && $orderDate <= $endOfLastWeek;
        });
        
        // Tính doanh thu của các đơn hàng có trạng thái thanh toán là 1
        $lastWeekRevenue = $lastWeekOrders->where('payment_status', 1)->sum('amount');
        
        // dd($lastWeekRevenue);
        return view('admin.dashboard');
    }

    public function login()
    {
        return view('admin.auth.login');
    }
}
