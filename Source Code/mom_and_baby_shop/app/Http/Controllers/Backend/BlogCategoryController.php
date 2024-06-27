<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\BlogCategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Str;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(BlogCategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.blog.blog-category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog.blog-category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:200', 'unique:blog_categories'],
        ],[
            'name.required' => 'Vui lòng nhập tên danh mục bài viết.',
            'name.max' => 'Tên danh mục không được vượt quá 200 ký tự.',
            'name.unique' => 'Danh mục bài viết đã tồn tại!',
        ]);

        $category = new BlogCategory();
        $category->name = $request->name;
        $category->status = $request->status;
        $category->save();

        toastr('Thêm danh mục bài viết thành công!', 'success', 'success');

        return redirect()->route('admin.blog-category.index');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = BlogCategory::findOrFail($id);
        return view('admin.blog.blog-category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => ['required', 'max:200', 'unique:blog_categories,name,'.$id],
        ],[
            'name.required' => 'Vui lòng nhập tên danh mục bài viết.',
            'name.max' => 'Tên danh mục không được vượt quá 200 ký tự.',
            'name.unique' => 'Danh mục bài viết đã tồn tại!',
        ]);

        $category = BlogCategory::findOrFail($id);
        $category->name = $request->name;
        $category->status = $request->status;
        $category->save();

        toastr('Cập nhật thành công!', 'success', 'success');

        return redirect()->route('admin.blog-category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->delete();

        return response(['status' => 'success', 'message' => 'Xóa thành công!']);
    }

    public function changeStatus(Request $request)
    {
        $category = BlogCategory::findOrFail($request->id);
        $category->status = $request->status == 'true' ? 1 : 0;
        $category->save();

        return response(['message' => 'Trạng thái đã được thay đổi!']);
    }
}
