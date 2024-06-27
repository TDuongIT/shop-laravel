<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\FlashSaleItemDataTable;
use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\FlashSaleItem;
use App\Models\Product;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index(FlashSaleItemDataTable $dataTable)
    {
        $flashSaleDate = FlashSale::first();
        $products = Product::where('status', 1)->orderBy('id', 'DESC')->get();
        return $dataTable->render('admin.flash-sale.index', compact('flashSaleDate', 'products'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'end_date' => ['required', 'after_or_equal:today'],
        ],[
            'end_date.required' => 'Vui lòng chọn ngày kết thúc khuyến mãi.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải bằng hoặc sau ngày hôm nay.',
        ]);

       FlashSale::updateOrCreate(
            ['id' => 1],
            ['end_date' => $request->end_date]
       );

       toastr('Cập nhật thành công!', 'success', 'Success');

       return redirect()->back();

    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'product' => ['required', 'unique:flash_sale_items,product_id'],
            'show_at_home' => ['required'],
            'status' => ['required'],
        ],[
            'product.unique' => 'Sản phẩm đã được giảm giá!',
            'show_at_home.required' => 'Vui lòng chọn trạng thái hiển thị.',
            'status.required' => 'Vui lòng chọn trạng thái.',
        ]);


        $flashSaleDate = FlashSale::first();

        $flashSaleItem = new FlashSaleItem();
        $flashSaleItem->product_id = $request->product;
        $flashSaleItem->flash_sale_id = $flashSaleDate->id;
        $flashSaleItem->show_at_home = $request->show_at_home;
        $flashSaleItem->status = $request->status;
        $flashSaleItem->save();

        toastr('Thêm sản phẩm giảm giá thành công!', 'success', 'Success');

        return redirect()->back();

    }

    public function chageShowAtHomeStatus(Request $request)
    {
        $flashSaleItem = FlashSaleItem::findOrFail($request->id);
        $flashSaleItem->show_at_home = $request->status == 'true' ? 1 : 0;
        $flashSaleItem->save();

        return response(['message' => 'Trạng thái đã được cập nhật!']);
    }

    public function changeStatus(Request $request)
    {
        $flashSaleItem = FlashSaleItem::findOrFail($request->id);
        $flashSaleItem->status = $request->status == 'true' ? 1 : 0;
        $flashSaleItem->save();

        return response(['message' => 'Trạng thái đã được cập nhật!']);
    }

    public function destory(string $id)
    {
        $flashSaleItem = FlashSaleItem::findOrFail($id);
        $flashSaleItem->delete();
        return response(['status' => 'success', 'message' => 'Sản phẩm giảm giá đã được xóa!']);
    }
}
