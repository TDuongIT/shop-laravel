<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FrontendProductController extends Controller
{
    public function productsIndex(Request $request)
    {
        // $selectedFilter = null; // Variable to store the selected filter entity?
        

        if ($request->has('category')) {
            $category = Category::where('id', $request->category)->firstOrFail();
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')->with(['category', 'productImageGalleries'])
                ->where([
                    'category_id' => $category->id,
                    'status' => 1,
                ])
                ->paginate(12);
        } elseif ($request->has('subcategory')) {
            $category = SubCategory::where('id', $request->subcategory)->firstOrFail();
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['category', 'productImageGalleries'])
                ->where([
                    'sub_category_id' => $category->id,
                    'status' => 1,
                ])
                ->paginate(12);
        } elseif ($request->has('childcategory')) {
            $category = ChildCategory::where('id', $request->childcategory)->firstOrFail();
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['category', 'productImageGalleries'])
                ->where([
                    'child_category_id' => $category->id,
                    'status' => 1,
                ])
                ->paginate(12);
        } elseif ($request->has('brand')) {
            $brand = Brand::where('id', $request->brand)->firstOrFail();
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['category', 'productImageGalleries'])
                ->where([
                    'brand_id' => $brand->id,
                    'status' => 1,
                ])
                ->paginate(12);
        } elseif ($request->has('search')) {
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['category', 'productImageGalleries'])
                ->where(['status' => 1])
                ->where(function ($query) use ($request) {
                    $query
                        ->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('long_desc', 'like', '%' . $request->search . '%')
                        ->orWhereHas('category', function ($query) use ($request) {
                            $query->where('name', 'like', '%' . $request->search . '%')->orWhere('long_desc', 'like', '%' . $request->search . '%');
                        });
                })
                ->paginate(12);
        } else {
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['category', 'productImageGalleries'])
                ->where(['status' => 1])
                ->orderBy('id', 'DESC')
                ->paginate(12);
        }

        $categories = Category::where(['status' => 1])->get();
        $brands = Brand::where(['status' => 1])->get();

        return view('frontend.pages.product', compact('products', 'categories', 'brands'));
    }

    public function showProduct(string $id)
    {
        $product = Product::withAvg('reviews', 'rating')->withCount('reviews')
        ->where('id', $id)->where('status', 1)->first();
        $reviews = ProductReview::where('product_id', $product->id)->where('status', 1)->paginate(10);

        return view('frontend.pages.product-detail', compact('product', 'reviews'));
    }
}
