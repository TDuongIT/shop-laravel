<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\FlashSale;
use App\Models\FlashSaleItem;
use App\Models\ProductReview;
use App\Models\Order;
use App\Models\Blog;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use DB;
class HomeController extends Controller
{
    public function index()
    {
        $productsNew = Product::where('product_type', 'new_arrival')->get();
        $sliders = Slider::where('status', 1)->orderBy('serial', 'asc')->get();
        $flashSaleDate = FlashSale::first();
        $flashSaleItems = FlashSaleItem::where('show_at_home', 1)->where('status', 1)->get();
        $brands = Brand::where('status', 1)->where('is_featured', 1)->get();
        $milkProducts = Product::with('category', 'productImageGalleries')->whereHas('category', function($query) {
            $query->where('name', 'Sữa');
        })->get();
        $diaperProducts = Product::with('category', 'productImageGalleries')->whereHas('category', function($query) {
            $query->where('name', 'Bỉm tã - Vệ sinh');
        })->get();
        // $productsTopRate = ProductReview::whereIn('rating', [4, 5])->where('status', 1)->get();
        $topRatedProducts =  Product::withCount(['reviews as total_reviews' => function ($query) {
            $query->where('rating', '=', 5)->where('status', '=', 1);
        }])
        ->orderByDesc('total_reviews')
        ->take(5)
        ->get();
        $bestSaleProducts =  Product::withCount('orderProducts')
        ->orderByDesc('order_products_count')
        ->take(5)
        ->get();
        $recentBlogs = Blog::where('status',1)->orderBy('id', 'DESC')->take(8)->get();

        return view('frontend.home.home', compact(
            'productsNew',
            'sliders',
            'flashSaleDate',
            'flashSaleItems',
            'brands',
            'milkProducts',
            'diaperProducts',
            'topRatedProducts',
            'bestSaleProducts',
            'recentBlogs'
        ));
    }
    public function filterByType($type)
    {

            $products = Product::where('product_type', $type)->get();
    
        return response()->json($products);
    }
}
