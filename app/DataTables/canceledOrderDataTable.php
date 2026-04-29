<?php

namespace App\DataTables;

use App\Models\canceledOrder;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class canceledOrderDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function($query){
                $showBtn = "<a href='".route('admin.order.show', $query->id)."' class='btn btn-primary'><i class='far fa-eye'></i></a>";
                $deleteBtn = "<a href='".route('admin.order.destroy', $query->id)."' class='btn btn-danger ml-2 mr-2 delete-item'><i class='far fa-trash-alt'></i></a>";


                return $showBtn.$deleteBtn;
            })
            ->addColumn('customer', function($query){
                return $query->user->name;
            })
            ->addColumn('amount', function($query){
                return $query->currency_icon.$query->amount;
            })
            ->addColumn('date', function($query){
                return date('d-M-Y', strtotime($query->created_at));
            })
            ->addColumn('payment_status', function($query){
                if($query->payment_status === 1){
                    return "<span class='badge bg-success'>complete</span>";
                }else {
                    return "<span class='badge bg-warning'>pending</span>";
                }
            })
            ->addColumn('order_status', function($query){
                switch ($query->order_status) {
                    case 'pending':
                        return "<span class='badge bg-warning'>pending</span>";
                        break;
                    case 'processed_and_ready_to_ship':
                        return "<span class='badge bg-info'>processed</span>";
                        break;
                    case 'dropped_off':
                        return "<span class='badge bg-info'>dropped off</span>";
                        break;
                    case 'shipped':
                        return "<span class='badge bg-info'>shipped</span>";
                        break;
                    case 'out_for_delivery':
                        return "<span class='badge bg-primary'>out for delivery</span>";
                        break;
                    case 'delivered':
                        return "<span class='badge bg-success'>delivered</span>";
                        break;
                    case 'canceled':
                        return "<span class='badge bg-danger'>canceled</span>";
                        break;
                    default:
                        # code...
                        break;
                }

            })
            ->rawColumns(['order_status', 'action', 'payment_status'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Order $model): QueryBuilder
    {
        return $model->where('order_status', 'canceled')->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */

     public function html(): HtmlBuilder
     {
         return $this->builder()
                     ->setTableId('pendingorder-table')
                     ->columns($this->getColumns())
                     ->minifiedAjax()
                     //->dom('Bfrtip')
                     ->dom('<"d-flex justify-content-between align-items-center mb-3"<"length-container"l><"btn-container"B><"search-container"f>>rtip')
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
             Column::make('id')->addClass('text-center'),
             Column::make('invoice_id')->title('رقم الفاتورة')->addClass('text-center'),
             Column::make('customer')->title('العميل')->addClass('text-center'),
             Column::make('date')->title('تاريخ الطلب')->addClass('text-center'),
             Column::make('product_qty')->title('الكمية')->addClass('text-center'),
             Column::make('amount')->title('المبلغ')->addClass('text-center'),
             Column::make('order_status')->title('حالة الطلب')->addClass('text-center'),
             Column::make('payment_status')->title('حالة الدفع')->addClass('text-center'),
             Column::make('payment_method')->title('طريقة الدفع')->addClass('text-center'),
             Column::computed('action')->title('العمليات')->addClass('text-center')
             ->exportable(false)
             ->printable(false)
             ->width(200)
             ->addClass('text-center'),
         ];
     }
 
    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'canceledOrder_' . date('YmdHis');
    }
}
