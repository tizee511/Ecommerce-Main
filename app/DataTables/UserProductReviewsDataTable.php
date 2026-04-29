<?php

namespace App\DataTables;

use App\Models\ProductReview;
use App\Models\UserProductReview;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class UserProductReviewsDataTable extends DataTable
{



   public function dataTable(QueryBuilder $query): EloquentDataTable
   {
       return (new EloquentDataTable($query))
           ->addColumn('product', function($query){
               return "<a href='".route('product-detail', $query->product->slug)."' > ".$query->product->name."</a>";
           })
           ->addColumn('user', function($query){
               return $query->user->name;
           })
           ->addColumn('status', function($query){
               if($query->status == 1){
                   return "<span class='badge bg-success'>Approved</span>";
               }else {
                   return "<span class='badge bg-warning'>Pending</span>";
               }
           })
           ->rawColumns(['product', 'status'])
           ->setRowId('id');
   }

   /**
    * Get the query source of dataTable.
    */
   public function query(ProductReview $model): QueryBuilder
   {
       return $model::with('product')->where('user_id', Auth::user()->id)->newQuery();
   }

   /**
    * Optional method if you want to use the html builder.
    */
   public function html(): HtmlBuilder
   {
       return $this->builder()
                   ->setTableId('userproductreviews-table')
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

           Column::make('id')->title('#')->addClass('text-center'),
           Column::make('product')->title('المنتج')->addClass('text-center'),
           Column::make('user')->title('المستخدم')->addClass('text-center'),
           Column::make('rating')->title('التقييم')->addClass('text-center'),
           Column::make('review')->title('المراجعة')->addClass('text-center'),
           Column::make('status')->title('الحالة')->addClass('text-center'),


       ];
   }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'UserProductReviews_' . date('YmdHis');
    }
}
