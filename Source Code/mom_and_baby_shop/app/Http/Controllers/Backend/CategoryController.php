<?php

namespace App\Http\Controllers\Backend;
use App\Datatables\CategoryDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(CategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:200', 'unique:categories,name'],
            'status' => ['required']
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.max' => 'Tên danh mục không được vượt quá 200 ký tự.',
            'name.unique' => 'Tên danh mục đã tồn tại.',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->status = $request->status;
        $category->save();

        toastr('Thêm mới danh mục thành công!', 'success');
        return redirect()->route('admin.category.index');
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
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => ['required', 'max:200', 'unique:categories,name,'.$id],
            'status' => ['required']
        ], [
            'name.required' => 'Tên danh mục là bắt buộc.',
            'name.max' => 'Tên danh mục không được vượt quá 200 ký tự.',
            'name.unique' => 'Tên danh mục đã tồn tại.',
        ]);

        $category = Category::findOrFail($id);

        $category->name = $request->name;
        $category->status = $request->status;
        $category->save();

        toastr('Sửa danh mục thành công!', 'success');
        return redirect()->route('admin.category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $subCategory = SubCategory::where('category_id', $category->id)->count();
        $productCategory = Product::where('category_id', $category->id)->count();

        if($subCategory > 0){
            return response(['status' => 'error', 'message' => 'Danh mục này chứa các danh mục phụ, để xóa danh mục này, bạn phải xóa các danh mục phụ trước!']);
        }elseif($productCategory > 0){
            return response(['status' => 'error', 'message' => 'Vui lòng xóa sản phẩm chứa danh mục này trước khi xóa danh mục!']);
        }
        $category->delete();
        return response(['status' => 'success', 'Xóa danh mục thành công!']);

    }

    public function changeStatus(Request $request)
    {
        $category = Category::findOrFail($request->id);
        $category->status = $request->status == 'true' ? 1 : 0;
        $category->save();

        return response(['message' => 'Trạng thái đã được thay đổi!']);
    }
}
