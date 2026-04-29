<?php

namespace App\DataTables;

use App\Models\FlashSaleItem;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class FlashSaleItemDataTable extends DataTable
{
    
    
/**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function($query) {
                return "<a href='".route('admin.flash-sale.destroy', $query->id)."' class='btn btn-danger delete-item'><i class='far fa-trash-alt'></i> حذف</a>";
            })
            ->addColumn('product_name', function($query) {
                return "<a href='".route('admin.products.edit', $query->product->id)."'>".$query->product->name."</a>";
            })
            ->addColumn('status', function($query) {
                $status = $query->status == 1 ? 'checked' : '';
                return "<label class='custom-switch mt-2'>
                            <input type='checkbox' $status name='custom-switch-checkbox' data-id='$query->id' class='custom-switch-input change-status'>
                            <span class='custom-switch-indicator'></span>
                        </label>";
            })
            ->addColumn('show_at_home', function($query) {
                $showAtHome = $query->show_at_home == 1 ? 'checked' : '';
                return "<label class='custom-switch mt-2'>
                            <input type='checkbox' $showAtHome name='custom-switch-checkbox' data-id='$query->id' class='custom-switch-input change-at-home-status'>
                            <span class='custom-switch-indicator'></span>
                        </label>";
            })
            ->rawColumns(['action', 'product_name', 'status', 'show_at_home'])
            ->setRowId('id');
    }




    public function query(FlashSaleItem $model)
    {
        return $model->newQuery()->with('product');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('flashsaleitem-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
                    ->dom('<"d-flex justify-content-between align-items-center mb-3"<"length-container"l><"btn-container"B><"search-container"f>>rtip')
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
    public function getColumns()
    {
        return [
            Column::make('id')->title('ID')->addClass('text-center'),
            Column::make('product_name')->title('اسم المنتج')->addClass('text-center'),
            Column::make('show_at_home')->title('عرض في الصفحة الرئيسية')->addClass('text-center'),
            Column::make('status')->title('الحالة')->addClass('text-center'),
            Column::computed('action')->title('الإجراءات')->addClass('text-center')
                ->exportable(false)
                ->printable(false)
                ->width(100),
        ];
    }


    protected function filename(): string
    {
        return 'FlashSaleItem_' . date('YmdHis');
    }


    
}






    // /**
    //  * Build the DataTable class.
    //  *
    //  * @param QueryBuilder $query Results from query() method.
    //  */
    // public function dataTable(QueryBuilder $query): EloquentDataTable
    // {
    //     return (new EloquentDataTable($query))
    //         ->addColumn('action', function($query){
    //             $deleteBtn = "<a href='".route('admin.flash-sale.destory', $query->id)."' class='btn btn-danger ml-2 delete-item'><i class='far fa-trash-alt'></i></a>";

    //             return $deleteBtn;
    //         })
    //         ->addColumn('product_name', function($query){
    //             return "<a href='".route('admin.products.edit', $query->product->id)."'>".$query->product->name."</a>";
    //         })
    //         ->addColumn('status', function($query){
    //             if($query->status == 1){
    //                 $button = '<label class="custom-switch mt-2">
    //                     <input type="checkbox" checked name="custom-switch-checkbox" data-id="'.$query->id.'" class="custom-switch-input change-status" >
    //                     <span class="custom-switch-indicator"></span>
    //                 </label>';
    //             }else {
    //                 $button = '<label class="custom-switch mt-2">
    //                     <input type="checkbox" name="custom-switch-checkbox" data-id="'.$query->id.'" class="custom-switch-input change-status">
    //                     <span class="custom-switch-indicator"></span>
    //                 </label>';
    //             }
    //             return $button;
    //         })
    //         ->addColumn('show_at_home', function($query){
    //             if($query->show_at_home == 1){
    //                 $button = '<label class="custom-switch mt-2">
    //                     <input type="checkbox" checked name="custom-switch-checkbox" data-id="'.$query->id.'" class="custom-switch-input change-at-home-status" >
    //                     <span class="custom-switch-indicator"></span>
    //                 </label>';
    //             }else {
    //                 $button = '<label class="custom-switch mt-2">
    //                     <input type="checkbox" name="custom-switch-checkbox" data-id="'.$query->id.'" class="custom-switch-input change-at-home-status">
    //                     <span class="custom-switch-indicator"></span>
    //                 </label>';
    //             }
    //             return $button;
    //         })
    //         ->rawColumns(['status', 'show_at_home', 'action', 'product_name'])
    //         ->setRowId('id');
    // }

    // /**
    //  * Get the query source of dataTable.
    //  */
    // public function query(FlashSaleItem $model): QueryBuilder
    // {
    //     return $model->newQuery();
    // }

    // /**
    //  * Optional method if you want to use the html builder.
    //  */
    // public function html(): HtmlBuilder
    // {
    //     return $this->builder()
    //                 ->setTableId('flashsaleitem-table')
    //                 ->columns($this->getColumns())
    //                 ->minifiedAjax()
    //                 //->dom('Bfrtip')
    //                 ->orderBy(1)
    //                 ->selectStyleSingle()
    //                 ->buttons([
    //                     Button::make('excel'),
    //                     Button::make('csv'),
    //                     Button::make('pdf'),
    //                     Button::make('print'),
    //                     Button::make('reset'),
    //                     Button::make('reload')
    //                 ]);
    // }

    // /**
    //  * Get the dataTable columns definition.
    //  */
    // public function getColumns(): array
    // {
    //     return [

    //         Column::make('id'),
    //         Column::make('product_name'),
    //         Column::make('show_at_home'),
    //         Column::make('status'),
    //         Column::computed('action')
    //         ->exportable(false)
    //         ->printable(false)
    //         ->width(60)
    //         ->addClass('text-center'),
    //     ];
    // }

    // /**
    //  * Get the filename for export.
    //  */
    // protected function filename(): string
    // {
    //     return 'FlashSaleItem_' . date('YmdHis');
    // }