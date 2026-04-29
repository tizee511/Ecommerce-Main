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
        return $dataTable->render('admin.flash-sale.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $flashSaleDate = FlashSale::first();
        $products=Product::all();
        return view('admin.flash-sale.create',compact('products','flashSaleDate'));
    }


    public function update(Request $request)
    {
       $request->validate([
        'end_date' => ['required']
       ]);

       FlashSale::updateOrCreate(
            ['id' => 1],
            ['end_date' => $request->end_date]
       );

       toastr('تم تعديل التاريخ بنجاح', 'success');

       return redirect()->back();

    }

    public function store(Request $request)
    {
        $request->validate([
            'product' => ['required', 'unique:flash_sale_items,product_id'],
            'show_at_home' => ['required'],
            'status' => ['required'],
        ],[
            'product.unique' => ' المنتج معروض بالفعل للبيع السريع!'
        ]);


        $flashSaleDate = FlashSale::first();

        $flashSaleItem = new FlashSaleItem();
        $flashSaleItem->product_id = $request->product;
        $flashSaleItem->flash_sale_id = $flashSaleDate->id;
        $flashSaleItem->show_at_home = $request->show_at_home;
        $flashSaleItem->status = $request->status;
        $flashSaleItem->save();

        toastr('تم اضافة المنتج للبيع السريع بنجاح', 'success');
        return redirect()->back();

    }

    public function changeStatus(Request $request)
    {
        $flashSaleItem = FlashSaleItem::findOrFail($request->id);
        $flashSaleItem->status = $request->status == 'true' ? 1 : 0;
        $flashSaleItem->save();
        return response(['status' => 'success', 'message' => 'تم تغيير الحالة بنجاح!']);
    }

    public function chageShowAtHomeStatus(Request $request)
    {
        $flashSaleItem = FlashSaleItem::findOrFail($request->id);
        $flashSaleItem->show_at_home = $request->show_at_home == 'true' ? 0 : 1;
        $flashSaleItem->save();
        return response(['status' => 'success', 'message' => 'تم تغيير الحالة العرض في الصفحة الرئيسية بنجاح!']);
    }

    

    public function destroy(string $id)
    {
        $flashSaleItem = FlashSaleItem::findOrFail($id);
        $flashSaleItem->delete();
        return response(['status' => 'success', 'message' => 'تم حذف البيانات بنجاح!']);
    }



}
