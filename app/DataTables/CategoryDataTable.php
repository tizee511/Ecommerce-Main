<?php

namespace App\DataTables;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CategoryDataTable extends DataTable
{


    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function($query){
                $editBtn = "<a href='".route('admin.category.edit', $query->id)."' class='btn btn-primary'><i class='far fa-edit'></i></a>";
                $deleteBtn = "<a href='".route('admin.category.destroy', $query->id)."' class='btn btn-danger ml-2 delete-item'><i class='far fa-trash-alt'></i></a>";

                return $editBtn.$deleteBtn;
            })
            ->addColumn('icon', function($query){
                return '<i style="font-size:40px" class="'.$query->icon.'"></i>';
            })
            ->addColumn('image', function($query){
                // الصور المحفوظة عبر الـ Trait: uploads/media_xxx.jpg -> public/uploads/
                // الصور المحفوظة عبر Storage: uploads/media_xxx.jpg -> storage/app/public/uploads/
                $path = $query->image;
                if (!$path) {
                    return '<img width="70px" src="https://via.placeholder.com/70x50?text=No+Image" style="border-radius:6px;">';
                }
                // تحقق من وجود الملف في public/ أولاً
                if (file_exists(public_path($path))) {
                    $url = asset($path);
                } else {
                    // جرب storage/
                    $url = asset('storage/' . $path);
                }
                return "<img width='70px' style='border-radius:6px;object-fit:cover;height:50px;' src='$url' onerror=\"this.src='https://via.placeholder.com/70x50?text=No+Image'\" >";
            })
            ->addColumn('status', function($query){
                $active = '<i class="badge badge-success">مفعل</i>';
                $inActive = '<i class="badge badge-danger">غير مفعل</i>';
                if($query->status == 1){
                    return $active;
                }else {
                    return $inActive;
                }
            })
            ->rawColumns(['icon', 'action', 'status','image'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Category $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('category-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    //->dom('Bfrtip')
                    ->orderBy(0)
                    ->dom('<"d-flex justify-content-between align-items-center mb-3"<"length-container"l><"btn-container"B><"search-container"f>>rtip')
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



    public function getColumns(): array
    {
        return [
            Column::make('id')->width(100)->addClass('text-center'),
            Column::make('icon')->title('الايقونة')->width(300)->addClass('text-center'),
            Column::make('name')->title('الاسم')->addClass('text-center'),
            Column::make('image')->title('الصورة')->addClass('text-center'),
            Column::make('status')->title('الحالة')->width(200)->addClass('text-center'),
            Column::computed('action')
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
        return 'Category_' . date('YmdHis');
    }
}











// public function dataTable(QueryBuilder $query): EloquentDataTable
// {
//     return (new EloquentDataTable($query))
//         ->addColumn('action', function($query){
//             $editBtn = "<a href='".route('admin.category.edit', $query->id)."' class='btn btn-primary'><i class='far fa-edit'></i></a>";
//             $deleteBtn = "<a href='".route('admin.category.destroy', $query->id)."' class='btn btn-danger ml-2 delete-item'><i class='far fa-trash-alt'></i></a>";

//             return $editBtn.$deleteBtn;
//         })
//         ->addColumn('icon', function($query){
//             return '<i style="font-size:40px" class="'.$query->icon.'"></i>';
//         })
//         ->addColumn('image', function($query){
//             $imageUrl = asset('storage/' . $query->image);
//             return "<img src='$imageUrl' alt='Image' style='width: 50px; height: 50px;'>";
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
//         ->rawColumns(['icon', 'image', 'action', 'status'])
//         ->setRowId('id');
// }
