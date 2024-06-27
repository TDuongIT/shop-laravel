<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;


class RevenueController extends Controller
{
    public function index()
    {
        return view('admin.revenue.index');
    }

    public function revenueByDate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|before_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.before_or_equal' => 'Ngày bắt đầu phải trước hoặc bằng ngày hôm nay.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ]);
    
        

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $revenue = Order::whereBetween('created_at', [$startDate, $endDate])
                        ->where('payment_status', 1)
                        ->sum('sub_total');

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])->where('payment_status', 1)->get();
        $profit = 0;
        $totalProductsSold = 0;

        $productSales = [];

        foreach ($orders as $order) {
            $orderProducts = OrderProduct::where('order_id', $order->id)->get();
            foreach ($orderProducts as $orderProduct) {
                $product = Product::find($orderProduct->product_id);
                if ($product) {
                    $profit += ($orderProduct->price - $product->import_price) * $orderProduct->qty;
                    $totalProductsSold += $orderProduct->qty;

                    if (isset($productSales[$orderProduct->product_id])) {
                        $productSales[$orderProduct->product_id]['qty'] += $orderProduct->qty;
                    } else {
                        $productSales[$orderProduct->product_id] = [
                            'id' => $orderProduct->product_id,
                            'name' => $product->name,
                            'qty' => $orderProduct->qty
                        ];
                    }
                }
            }
        }

        // Find the best-selling product
        $bestSellingProduct = null;
        if (!empty($productSales)) {
            $bestSellingProduct = collect($productSales)->sortByDesc('qty')->first();
        }

        return view('admin.revenue.index', compact('revenue', 'profit', 'totalProductsSold', 'bestSellingProduct', 'startDate', 'endDate'));
    }
}
