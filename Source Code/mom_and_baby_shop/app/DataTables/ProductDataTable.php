<?php

namespace App\DataTables;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\HtmlString;

class ProductDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
        ->editColumn('price', function ($product) {
            return new HtmlString(number_format($product->price, 0, ',', '.') . ' VNĐ');
        })
        ->editColumn('import_price', function ($product) {
            return new HtmlString(number_format($product->import_price, 0, ',', '.') . ' VNĐ');
        })
        ->editColumn('created_at', function ($row) {
            return $row->created_at->format('d/m/Y'); 
        })
        ->addColumn('action', function($query){
            $editBtn = "<a href='".route('admin.products.edit', $query->id)."' class='btn btn-primary'><i class='far fa-edit'></i></a>";
            $deleteBtn = "<a href='".route('admin.products.destroy', $query->id)."' class='btn btn-danger ml-2 delete-item'><i class='far fa-trash-alt'></i></a>";
            $moreBtn = '<div class="dropdown dropleft d-inline">
            <button class="btn btn-primary dropdown-toggle ml-1" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-cog"></i>
            </button>
            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
            <a class="dropdown-item has-icon" href="'.route('admin.products-image-gallery.index', ['product' => $query->id]).'"><i class="far fa-heart"></i> Ảnh chi tiết</a>
            </div>
          </div>';

            return $editBtn.$deleteBtn.$moreBtn;
        })
            ->addColumn('main_image', function($query){
                return "<img width='70px' src='".asset($query->main_image)."' ></img>";
            })
            ->addColumn('product_type', function($query){
                switch ($query->product_type) {
                    case 'new_arrival':
                        return '<i class="badge badge-success">Hàng mới về</i>';
                        break;
                    case 'featured_product':
                        return '<i class="badge badge-warning">Sản phẩm đặc sắc</i>';
                        break;
                    case 'top_product':
                        return '<i class="badge badge-info">Sản phẩm hàng đầu</i>';
                        break;

                    case 'best_product':
                        return '<i class="badge badge-danger">Sản phẩm tốt nhất</i>';
                        break;

                    default:
                        return '<i class="badge badge-dark">Bình thường</i>';
                        break;
                }
            })
            ->addColumn('status', function($query){
                if($query->status == 1){
                    $button = '<label class="custom-switch mt-2">
                        <input type="checkbox" checked name="custom-switch-checkbox" data-id="'.$query->id.'" class="custom-switch-input change-status" >
                        <span class="custom-switch-indicator"></span>
                    </label>';
                }else {
                    $button = '<label class="custom-switch mt-2">
                        <input type="checkbox" name="custom-switch-checkbox" data-id="'.$query->id.'" class="custom-switch-input change-status">
                        <span class="custom-switch-indicator"></span>
                    </label>';
                }
                return $button;
            })
            ->rawColumns(['main_image', 'product_type', 'status', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Product $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('product-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    //->dom('Bfrtip')
                    ->orderBy(0)
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        Button::make('reset'),
                        Button::make('reload')
                    ]);
    }
    

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [

            Column::make('id'),
            Column::make('main_image')->title('Ảnh'),
            Column::make('name')->title('Tên'),
            Column::make('price')->title('Giá bán')->width(100),
            Column::make('import_price')->title('Giá nhập')->width(100),
            Column::make('quantity')->title('Số lượng'),
            Column::make('created_at')->title('Ngày nhập hàng'),
            Column::make('product_type')->title('Loại sản phẩm'),
            Column::make('status')->title('Trạng thái'),
            Column::computed('action')
            ->exportable(false)
            ->printable(false)
            ->width(150)
            ->addClass('text-center')
            ->title('Hành động'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Product_' . date('YmdHis');
    }
}
