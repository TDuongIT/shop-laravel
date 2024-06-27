<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\CouponDataTable;
use App\Models\Coupon;
class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(CouponDataTable $dataTable)
    {
        return $dataTable->render('admin.coupon.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.coupon.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:200'],
            'code' => ['required', 'max:200'],
            'quantity' => ['required', 'integer'],
            'max_use' => ['required', 'integer'],
            'start_date' => ['required', 'date', 'before_or_equal:end_date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'discount_type' => ['required', 'max:200'],
            'discount' => ['required', 'integer'],
            'status' => ['required', 'integer']
        ], [
            'name.required' => 'Vui lòng nhập tên mã giảm giá.',
            'name.max' => 'Tên mã giảm giá không được vượt quá 200 ký tự.',
            'code.required' => 'Vui lòng nhập mã giảm giá.',
            'code.max' => 'Mã giảm giá không được vượt quá 200 ký tự.',
            'quantity.required' => 'Vui lòng nhập số lượng mã giảm giá.',
            'quantity.integer' => 'Số lượng mã giảm giá phải là một số nguyên.',
            'max_use.required' => 'Vui lòng nhập số lần sử dụng tối đa.',
            'max_use.integer' => 'Số lần sử dụng tối đa phải là một số nguyên.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu hiệu lực.',
            'start_date.date' => 'Ngày bắt đầu phải là một ngày hợp lệ.',
            'start_date.before_or_equal' => 'Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.',
            'end_date.required' => 'Vui lòng nhập ngày kết thúc hiệu lực.',
            'end_date.date' => 'Ngày kết thúc phải là một ngày hợp lệ.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
            'discount_type.required' => 'Vui lòng chọn loại giảm giá.',
            'discount_type.max' => 'Loại giảm giá không được vượt quá 200 ký tự.',
            'discount.required' => 'Vui lòng nhập giá trị giảm giá.',
            'discount.integer' => 'Giá trị giảm giá phải là một số nguyên.',
        ]);

        $coupon = new Coupon();
        $coupon->name = $request->name;
        $coupon->code = $request->code;
        $coupon->quantity = $request->quantity;
        $coupon->max_use = $request->max_use;
        $coupon->start_date = $request->start_date;
        $coupon->end_date = $request->end_date;
        $coupon->discount_type = $request->discount_type;
        $coupon->discount = $request->discount;
        $coupon->total_used = 0;
        $coupon->status = $request->status;
        $coupon->save();

        toastr('Thêm mới thành công', 'success', 'Success');

        return redirect()->route('admin.coupons.index');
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
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupon.edit', compact('coupon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => ['required', 'max:200'],
            'code' => ['required', 'max:200'],
            'quantity' => ['required', 'integer'],
            'max_use' => ['required', 'integer'],
            'start_date' => ['required', 'date', 'before_or_equal:end_date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'discount_type' => ['required', 'max:200'],
            'discount' => ['required', 'integer'],
            'status' => ['required', 'integer']
        ], [
            'name.required' => 'Vui lòng nhập tên mã giảm giá.',
            'name.max' => 'Tên mã giảm giá không được vượt quá 200 ký tự.',
            'code.required' => 'Vui lòng nhập mã giảm giá.',
            'code.max' => 'Mã giảm giá không được vượt quá 200 ký tự.',
            'quantity.required' => 'Vui lòng nhập số lượng mã giảm giá.',
            'quantity.integer' => 'Số lượng mã giảm giá phải là một số nguyên.',
            'max_use.required' => 'Vui lòng nhập số lần sử dụng tối đa.',
            'max_use.integer' => 'Số lần sử dụng tối đa phải là một số nguyên.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu hiệu lực.',
            'start_date.date' => 'Ngày bắt đầu phải là một ngày hợp lệ.',
            'start_date.before_or_equal' => 'Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.',
            'end_date.required' => 'Vui lòng nhập ngày kết thúc hiệu lực.',
            'end_date.date' => 'Ngày kết thúc phải là một ngày hợp lệ.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
            'discount_type.required' => 'Vui lòng chọn loại giảm giá.',
            'discount_type.max' => 'Loại giảm giá không được vượt quá 200 ký tự.',
            'discount.required' => 'Vui lòng nhập giá trị giảm giá.',
            'discount.integer' => 'Giá trị giảm giá phải là một số nguyên.',
        ]);

        $coupon = Coupon::findOrFail($id);
        $coupon->name = $request->name;
        $coupon->code = $request->code;
        $coupon->quantity = $request->quantity;
        $coupon->max_use = $request->max_use;
        $coupon->start_date = $request->start_date;
        $coupon->end_date = $request->end_date;
        $coupon->discount_type = $request->discount_type;
        $coupon->discount = $request->discount;
        $coupon->status = $request->status;
        $coupon->save();

        toastr('Sửa thành công', 'success', 'Success');

        return redirect()->route('admin.coupons.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return response(['status' => 'success', 'message' => 'Xóa mã giảm giá thành công!']);
    }

    public function changeStatus(Request $request)
    {
        $coupon = Coupon::findOrFail($request->id);
        $coupon->status = $request->status == 'true' ? 1 : 0;
        $coupon->save();

        return response(['message' => 'Trạng thái đã được thay đổi!']);
    }
}
