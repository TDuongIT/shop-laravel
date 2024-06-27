<?php

namespace App\Http\Controllers\Backend;
use App\Datatables\SubCategoryDatatable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Models\Product;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SubCategoryDatatable $dataTable)
    {
        return $dataTable->render('admin.sub-category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.sub-category.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category' => ['required'],
            'name' => ['required', 'max:200', 'unique:sub_categories,name'],
            'status' => ['required']
        ], [
            'category.required' => 'Vui lòng chọn danh mục chính.',
            'name.required' => 'Vui lòng nhập tên danh mục phụ.',
            'name.max' => 'Tên danh mục phụ không được vượt quá 200 ký tự.',
            'name.unique' => 'Danh mục phụ đã tồn tại.',
        ]);

        $subcategory = new SubCategory();
        $subcategory->category_id = $request->category;
        $subcategory->name = $request->name;
        $subcategory->status = $request->status;
        $subcategory->save();
        toastr('Thêm mới danh mục phụ thành công!', 'success');
        return redirect()->route('admin.sub-category.index');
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
        $subCategory = SubCategory::findOrFail($id);
        return view('admin.sub-category.edit', compact('subCategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'category' => ['required'],
            'name' => ['required', 'max:200', 'unique:sub_categories,name'],
            'status' => ['required']
        ], [
            'category.required' => 'Vui lòng chọn danh mục chính.',
            'name.required' => 'Vui lòng nhập tên danh mục phụ.',
            'name.max' => 'Tên danh mục phụ không được vượt quá 200 ký tự.',
            'name.unique' => 'Danh mục phụ đã tồn tại.',
        ]);

        $subCategory = SubCategory::findOrFail($id);

        $subCategory->category_id = $request->category;
        $subCategory->name = $request->name;
        $subCategory->status = $request->status;
        $subCategory->save();

        toastr('Sửa danh mục phụ thành công!', 'success');
        return redirect()->route('admin.sub-category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $childCategory = ChildCategory::where('sub_category_id', $subCategory->id)->count();
        $productSubCategory = Product::where('sub_category_id', $subCategory->id)->count();
        
        if($childCategory > 0){
            return response(['status' => 'error', 'message' => 'Danh mục phụ chứa các danh mục con, để xóa danh mục phụ này, bạn phải xóa các danh mục con trước!']);
        }elseif($productSubCategory > 0){
            return response(['status' => 'error', 'message' => 'Vui lòng xóa sản phẩm chứa danh mục phụ này trước khi xóa danh mục phụ!']);
        }
        $subCategory->delete();
        return response(['status' => 'success', 'message' => 'Xóa danh mục thành công!']);

    }

    public function changeStatus(Request $request)
    {
        $subcCtegory = SubCategory::findOrFail($request->id);
        $subcCtegory->status = $request->status == 'true' ? 1 : 0;
        $subcCtegory->save();

        return response(['message' => 'Trạng thái đã được thay đổi!']);
    }
}
