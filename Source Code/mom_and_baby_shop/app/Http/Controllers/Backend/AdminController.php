<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Blog;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $productQty = Product::count();
        $blogQty = Blog::count();
        $orderQty = Order::count();
        $userQty = User::where('role', 'user')->count();

        return view('admin.dashboard', compact('productQty', 'blogQty', 'orderQty', 'userQty'));
    }

    public function login()
    {
        return view('admin.auth.login');
    }
}
