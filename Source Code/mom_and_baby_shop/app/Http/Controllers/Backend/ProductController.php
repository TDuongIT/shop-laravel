<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\ProductDataTable;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductImageGallery;
use App\Traits\ImageUploadTrait;


class ProductController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(ProductDataTable $dataTable)
    {
        return $dataTable->render('admin.product.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.product.create', compact('categories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'max:3000'],
            'name' => ['required', 'max:200', 'unique:products,name'],
            'category' => ['required'],
            'brand' => ['required'],
            'import_price' => ['required', 'numeric'],
            'price' => ['required', 'numeric'],
            'quantity' => ['required', 'integer'],
            'short_description' => ['required', 'max:600'],
            'long_description' => ['required'],
            'offer_start_date' => ['nullable', 'before_or_equal:offer_end_date'],
            'offer_end_date' => ['nullable', 'after_or_equal:offer_start_date'],
            'status' => ['required', 'in:0,1']
        ], [
            'image.required' => 'Vui lòng chọn hình ảnh sản phẩm.',
            'image.image' => 'Hình ảnh phải là một file ảnh.',
            'image.max' => 'Dung lượng hình ảnh tối đa là 3MB.',
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'name.max' => 'Tên sản phẩm không được vượt quá 200 ký tự.',
            'name.unique' => 'Sản phẩm đã tồn tại.',

            'category.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'brand.required' => 'Vui lòng chọn thương hiệu của sản phẩm.',
            'import_price.required' => 'Vui lòng nhập giá nhập của sản phẩm.',
            'import_price.numeric' => 'Vui lòng nhập đúng định dạng giá nhập của sản phẩm.',
            'price.required' => 'Vui lòng nhập giá bán ra của sản phẩm.',
            'price.numeric' => 'Vui lòng nhập đúng định dạng giá bán ra của sản phẩm.',
            'quantity.required' => 'Vui lòng nhập số lượng sản phẩm.',
            'quantity.integer' => 'Vui lòng nhập đúng định dạng số lượng của sản phẩm.',
            'short_description.required' => 'Vui lòng viết mô tả sản phẩm.',
            'short_description.max' => 'Mô tả không được vượt quá 600 ký tự.',
            'long_description.required' => 'Vui lòng viết mô tả chi tiết sản phẩm.',
            'offer_start_date.before_or_equal' => 'Ngày bắt đầu ưu đãi phải trước hoặc bằng ngày kết thúc ưu đãi.',
            'offer_end_date.after_or_equal' => 'Ngày kết thúc ưu đãi phải sau hoặc bằng ngày bắt đầu ưu đãi.',
        ]);

        /** Handle the image upload */
        $imagePath = $this->uploadImage($request, 'image', 'uploads');

        $product = new Product();
        $product->main_image = $imagePath;
        $product->name = $request->name;
        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category;
        $product->child_category_id = $request->child_category;
        $product->brand_id = $request->brand;
        $product->quantity = $request->quantity;
        $product->short_desc = $request->short_description;
        $product->long_desc = $request->long_description;
        $product->video_link = $request->video_link;
        $product->import_price = $request->import_price;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price;
        $product->offer_start_date = $request->offer_start_date;
        $product->offer_end_date = $request->offer_end_date;
        $product->product_type = $request->product_type;
        $product->status = $request->status;
        $product->save();

        toastr('Thêm sản phâm thành công!', 'success');

        return redirect()->route('admin.products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $subCategories = SubCategory::where('category_id', $product->category_id)->get();
        $childCategories = ChildCategory::where('sub_category_id', $product->sub_category_id)->get();
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.product.edit', compact('product', 'categories', 'brands', 'subCategories', 'childCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'category' => ['required'],
            'brand' => ['required'],
            'import_price' => ['required', 'numeric'],
            'price' => ['required', 'numeric'],
            'quantity' => ['required', 'integer'],
            'short_description' => ['required', 'max:600'],
            'long_description' => ['required'],
            'offer_start_date' => ['nullable', 'before_or_equal:offer_end_date'],
            'offer_end_date' => ['nullable', 'after_or_equal:offer_start_date'],
            'status' => ['required', 'in:0,1']
        ], [
            'image.image' => 'Hình ảnh phải là một file ảnh.',
            'image.max' => 'Dung lượng hình ảnh tối đa là 3MB.',
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'name.max' => 'Tên sản phẩm không được vượt quá 200 ký tự.',
            'category.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'brand.required' => 'Vui lòng chọn thương hiệu của sản phẩm.',
            'import_price.required' => 'Vui lòng nhập giá nhập của sản phẩm.',
            'import_price.numeric' => 'Vui lòng nhập đúng định dạng giá nhập của sản phẩm.',
            'price.required' => 'Vui lòng nhập giá bán ra của sản phẩm.',
            'price.numeric' => 'Vui lòng nhập đúng định dạng giá bán ra của sản phẩm.',
            'quantity.required' => 'Vui lòng nhập số lượng sản phẩm.',
            'quantity.integer' => 'Vui lòng nhập đúng định dạng số lượng của sản phẩm.',
            'short_description.required' => 'Vui lòng viết mô tả sản phẩm.',
            'short_description.max' => 'Mô tả không được vượt quá 600 ký tự.',
            'long_description.required' => 'Vui lòng viết mô tả chi tiết sản phẩm.',
            'offer_start_date.before_or_equal' => 'Ngày bắt đầu ưu đãi phải trước hoặc bằng ngày kết thúc ưu đãi.',
            'offer_end_date.after_or_equal' => 'Ngày kết thúc ưu đãi phải sau hoặc bằng ngày bắt đầu ưu đãi.',
        ]);

        $product = Product::findOrFail($id);

        /** Handle the image upload */
        $imagePath = $this->updateImage($request, 'image', 'uploads', $product->main_image);

        $product->main_image = empty(!$imagePath) ? $imagePath : $product->main_image;
        $product->name = $request->name;
        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category;
        $product->child_category_id = $request->child_category;
        $product->brand_id = $request->brand;
        $product->quantity = $request->quantity;
        $product->short_desc = $request->short_description;
        $product->long_desc = $request->long_description;
        $product->video_link = $request->video_link;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price;
        $product->offer_start_date = $request->offer_start_date;
        $product->offer_end_date = $request->offer_end_date;
        $product->product_type = $request->product_type;
        $product->status = $request->status;
        $product->save();

        toastr('Cập nhật sản phẩm thành công!', 'success');

        return redirect()->route('admin.products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $this->deleteImage($product->main_image);
        $galleryImages = ProductImageGallery::where('product_id', $product->id)->get();
        foreach ($galleryImages as $image) {
            $this->deleteImage($image->image);
            $image->delete();
        }

        $product->delete();

        return response(['status' => 'success', 'message' => 'Xóa sản phẩm thành công!']);
    }

    public function getSubCategories(Request $request)
    {
        $subCategories = SubCategory::where('category_id', $request->id)->get();
        return $subCategories;
    }

        public function getChildCategories(Request $request)
    {
        $childCategories = ChildCategory::where('sub_category_id', $request->id)->get();
        return $childCategories;
    }

    public function changeStatus(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->status = $request->status == 'true' ? 1 : 0;
        $product->save();

        return response(['message' => 'Trạng thái đã được cập nhật!']);
    }
}
