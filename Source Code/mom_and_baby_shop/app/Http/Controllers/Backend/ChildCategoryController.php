<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\ChildCategoryDatatable;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Models\Product;



class ChildCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ChildCategoryDatatable $dataTable)
    {
        return $dataTable->render('admin.child-category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.child-category.create', compact('categories'));
    }

    public function getSubCategories(Request $request)
    {
        $subCategories = SubCategory::where('category_id', $request->id)->where('status', 1)->get();
        return $subCategories;
        
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category' => ['required'],
            'sub_category' => ['required'],
            'name' => ['required', 'max:200', 'unique:child_categories,name'],
            'status' => ['required']
        ], [
            'category.required' => 'Vui lòng chọn danh mục chính.',
            'sub_category.required' => 'Vui lòng chọn danh mục phụ.',
            'name.required' => 'Vui lòng nhập tên danh mục con.',
            'name.max' => 'Tên danh mục con không được vượt quá 200 ký tự.',
            'name.unique' => 'Danh mục con đã tồn tại.',
        ]);

        $childCategory = new ChildCategory();
        $childCategory->category_id = $request->category;
        $childCategory->sub_category_id = $request->sub_category;
        $childCategory->name = $request->name;
        $childCategory->status = $request->status;
        $childCategory->save();
        toastr('Thêm mới danh mục con thành công!', 'success');
        return redirect()->route('admin.child-category.index');
        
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
        $categories = Category::all();
        $childCategory = ChildCategory::findOrFail($id);
        $subCategories = SubCategory::where('category_id', $childCategory->category_id)->get();

        return view('admin.child-category.edit', compact('categories', 'childCategory', 'subCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'category' => ['required'],
            'sub_category' => ['required'],
            'name' => ['required', 'max:200', 'unique:child_categories,name,'.$id],
            'status' => ['required']
        ], [
            'category.required' => 'Vui lòng chọn danh mục chính.',
            'sub_category.required' => 'Vui lòng chọn danh mục phụ.',
            'name.required' => 'Vui lòng nhập tên danh mục con.',
            'name.max' => 'Tên danh mục con không được vượt quá 200 ký tự.',
            'name.unique' => 'TDanh mục con đã tồn tại.',
        ]);

        $childCategory = ChildCategory::findOrFail($id);

        $childCategory->category_id = $request->category;
        $childCategory->sub_category_id = $request->sub_category;
        $childCategory->name = $request->name;
        $childCategory->status = $request->status;
        $childCategory->save();

        toastr('Sửa danh mục con thành công!', 'success');

        return redirect()->route('admin.child-category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $childCategory = ChildCategory::findOrFail($id);
        $productChildCategory = Product::where('child_category_id', $childCategory->id)->count();
        // dd($productChildCategory);
        if($productChildCategory > 0){
            return response(['status' => 'error', 'message' => 'Vui lòng xóa sản phẩm chứa danh mục con này trước khi xóa danh mục con!']);
        }
        $childCategory->delete();
        return response(['status' => 'success', 'message' => 'Xóa danh mục thành công!']);

    }

    public function changeStatus(Request $request)
    {
        $childCategory = ChildCategory::findOrFail($request->id);
        $childCategory->status = $request->status == 'true' ? 1 : 0;
        $childCategory->save();

        return response(['message' => 'Trạng thái đã được thay đổi!']);
    }
}
