<?php

namespace App\Http\Controllers\Backend\Product;

use App\DataTables\Product\ProductImageGalleryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImageGallery;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

class ProductImageGalleryController extends Controller
{

    use ImageUploadTrait;

    public function index(Request $request,ProductImageGalleryDataTable $dataTable)
    {
        $product= Product::findorfail($request->product);
        return $dataTable->render('admin.product.image-gallery.index',compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }





    public function store(Request $request)
    {
  
        $request->validate([
            'image*' => ['required', 'image', 'max:2000'],
        ]);
    

        try {
            // تحميل الصور وحفظها
            foreach ($request->file('image') as $image) {
                $imagePath = $image->store('uploads', 'public');
                ProductImageGallery::create([
                    'image' => $imagePath,
                    'product_id' => $request->product,
                ]);
            }
    
            // إظهار رسالة نجاح
            toastr('تم إضافة صور المنتج بنجاح', 'success');
            return redirect()->back();
        } catch (\Exception $e) {
            
            return redirect()->back()->withErrors(['error' => 'الرجاء ادخال صور المنتج بشكل صحيح']);
        }
    }


    public function destroy(string $id)
    {
        $productImage = ProductImageGallery::findOrFail($id);
        $this->deleteImage($productImage->image);
        $productImage->delete();
        return response()->json(['status' => 'success', 'message' => 'تم حذف الصورة بنجاح!']);


    }
}
