<?php

namespace App\Http\Controllers\Backend;

use App\Datatables\SliderDatatable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Traits\ImageUploadTrait;
class SliderController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(SliderDatatable $dataTable)
    {
        return $dataTable->render('admin.slider.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'banner' => ['required', 'image', 'max:2000'],
            'type' => ['string', 'max:200'],
            'title' => ['required', 'max:200'],
            'starting_price' => ['max:200'],
            'btn_url' => ['url'],
            'serial' => ['required', 'integer'],
            'status' => ['required']
        ], [
            'banner.required' => 'Vui lòng chọn banner.',
            'banner.image' => 'Banner phải là một hình ảnh.',
            'banner.max' => 'Banner không được vượt quá 2000 KB.',
            'type.string' => 'Vui lòng nhập đúng định dạng cho loại sản phẩm.',
            'type.max' => 'Loại sản phẩm không được vượt quá 200 ký tự.',
            'title.required' => 'Vui lòng nhập tiêu đề.',
            'title.max' => 'Tiêu đề không được vượt quá 200 ký tự.',
            'starting_price.max' => 'Giá khởi điểm không được vượt quá 200 ký tự.',
            'btn_url.url' => 'URL phải là một đường dẫn hợp lệ.',
            'serial.required' => 'Vui lòng nhập thứ tự hiển thị.',
            'serial.integer' => 'Số thứ tự phải là một số nguyên.',
        ]);
        $slider = new Slider();

        $imagePath = $this->uploadImage($request, 'banner', 'uploads');
        $slider->banner = $imagePath;
        $slider->type = $request->type;
        $slider->title = $request->title;
        $slider->starting_price = $request->starting_price;
        $slider->btn_url = $request->btn_url;
        $slider->serial = $request->serial;
        $slider->status = $request->status;
        $slider->save();

        toastr('Thêm mới slider thành công!', 'success');
        return redirect()->back();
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
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'banner' => ['required', 'image', 'max:2000'],
            'type' => ['string', 'max:200'],
            'title' => ['required', 'max:200'],
            'starting_price' => ['max:200'],
            'btn_url' => ['url'],
            'serial' => ['required', 'integer'],
            'status' => ['required']
        ], [
            'banner.image' => 'Banner phải là một hình ảnh.',
            'banner.max' => 'Banner không được vượt quá 2000 KB.',
            'type.string' => 'Vui lòng nhập đúng định dạng cho loại sản phẩm.',
            'type.max' => 'Loại sản phẩm không được vượt quá 200 ký tự.',
            'title.required' => 'Vui lòng nhập tiêu đề.',
            'title.max' => 'Tiêu đề không được vượt quá 200 ký tự.',
            'starting_price.max' => 'Giá khởi điểm không được vượt quá 200 ký tự.',
            'btn_url.url' => 'URL phải là một đường dẫn hợp lệ.',
            'serial.required' => 'Vui lòng nhập thứ tự hiển thị.',
            'serial.integer' => 'Số thứ tự phải là một số nguyên.',
        ]);
        $slider = Slider::findOrFail($id);

        $imagePath = $this->updateImage($request, 'banner', 'uploads', $slider->banner);
        $slider->banner =  empty(!$imagePath) ? $imagePath : $slider->banner;;
        $slider->type = $request->type;
        $slider->title = $request->title;
        $slider->starting_price = $request->starting_price;
        $slider->btn_url = $request->btn_url;
        $slider->serial = $request->serial;
        $slider->status = $request->status;
        $slider->save();

        toastr('Sửa slider thành công!', 'success');
        return redirect()->route('admin.slider.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slider = Slider::findOrFail($id);
        $this->deleteImage($slider->banner);
        $slider->delete();

        return response(['status' => 'success', 'message' => 'Xóa slider thành công!']);
    }
}
