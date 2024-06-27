<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\BrandDataTable;
use App\Traits\ImageUploadTrait;
use App\Models\Brand;
use App\Models\Product;

class BrandController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(BrandDataTable $dataTable)
    {
        return $dataTable->render('admin.brand.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'logo' => ['image', 'required', 'max:200'],
            'name' => ['required', 'max:200'],
            'is_featured' => ['required'],
            'status' => ['required']
        ], [
            'logo.image' => 'Logo phải là một hình ảnh.',
            'logo.required' => 'Vui lòng chọn logo.',
            'logo.max' => 'Kích thước tối đa của logo là 200KB.',
            'name.required' => 'Vui lòng nhập tên thuơng hiệu.',
            'name.max' => 'Tên thương hiệu không được vượt quá 200 ký tự.',
        ]);


        $logoPath = $this->uploadImage($request, 'logo', 'uploads');
        $brand = new Brand();
        $brand->logo = $logoPath;
        $brand->name = $request->name;
        $brand->is_featured = $request->is_featured;
        $brand->status = $request->status;
        $brand->save();

        toastr('Thêm mới thương hiệu thành công!', 'success');
        return redirect()->route('admin.brand.index');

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
        $brand = Brand::findOrFail($id);
        return view('admin.brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'logo' => ['image', 'max:2000'],
            'name' => ['required', 'max:200'],
            'is_featured' => ['required'],
            'status' => ['required']
        ],[
            'logo.image' => 'Logo phải là một hình ảnh.',
            'logo.max' => 'Kích thước tối đa của logo là 200KB.',
            'name.required' => 'Vui lòng nhập tên thuơng hiệu.',
            'name.max' => 'Tên thương hiệu không được vượt quá 200 ký tự.',
        ]);

        $brand = Brand::findOrFail($id);

        $logoPath = $this->updateImage($request, 'logo', 'uploads', $brand->logo);

        $brand->logo = empty(!$logoPath) ? $logoPath : $brand->logo;
        $brand->name = $request->name;
        $brand->is_featured = $request->is_featured;
        $brand->status = $request->status;
        $brand->save();

        toastr('Sửa thương hiệu thành công!', 'success');
        return redirect()->route('admin.brand.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::findOrFail($id);
        $productBrand = Product::where('brand_id', $brand->id)->count();
        if($productBrand > 0){
            return response(['status' => 'error', 'message' => 'Vui lòng xóa sản phẩm của thương hiệu này này trước khi xóa thương hiệu!']);
        }

        $this->deleteImage($brand->logo);
        $brand->delete();

        return response(['status' => 'success', 'message' => 'Xóa thương hiệu thành công!']);
    }

    public function changeStatus(Request $request)
    {
        $category = Brand::findOrFail($request->id);
        $category->status = $request->status == 'true' ? 1 : 0;
        $category->save();

        return response(['message' => 'Trạng thái đã được thay đổi!']);
    }
}
