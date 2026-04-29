<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\CategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    use ImageUploadTrait;

    public function index(CategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => ['required', 'string', 'max:255'],
    //         'icon' => ['required', 'string', 'max:255'],
    //         'status' => ['required', 'string', 'max:255'],
            
    //     ]);

    //         // حفظ الصورة باستخدام Storage
    //     $$imagePath = $this->uploadImage($request, 'image', 'uploads');
    //     Category::create([
    //         'name' => $request->name,
    //         'slug' => $request->name,
    //         'icon' => $request->icon,
    //         'status' => $request->status,
    //         'image' => $imageName,
         
    //     ]);

    //     toastr('تم اضافة القسم بنجاح', 'success');
    //     return redirect()->route('admin.category.index');
    // }
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'icon'   => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'image'  => 'required|image|max:2048',
        ]);

        // حفظ الصورة في public/uploads/ عبر الـ Trait
        $imagePath = $this->uploadImage($request, 'image', 'uploads');

        Category::create([
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'icon'   => $request->icon,
            'status' => $request->status,
            'image'  => $imagePath,  // e.g. uploads/media_xxx.jpg
        ]);

        toastr('تم اضافة القسم بنجاح', 'success');
        return redirect()->route('admin.category.index');
    }
    



    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'icon'   => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'image'  => 'nullable|image|max:2048',
        ]);

        $category = Category::findOrFail($id);

        if ($request->hasFile('image')) {
            // حفظ الصورة الجديدة وحذف القديمة
            $category->image = $this->updateImage($request, 'image', 'uploads', $category->image);
        }

        $category->name   = $request->name;
        $category->slug   = Str::slug($request->name);
        $category->icon   = $request->icon;
        $category->status = $request->status;
        $category->save();

        toastr('تم تعديل القسم بنجاح', 'success');
        return redirect()->route('admin.category.index');
    }
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);    
        // التحقق من وجود منتجات مرتبطة
        if (Product::where('category_id', $category->id)->exists()) {
            return response(['status' => 'error', 'message' => 'لا يمكن حذف القسم لانه يحتوي على منتجات مرتبطة']);
        }
        // حذف القسم إذا لم توجد أقسام فرعية أو منتجات مرتبطة
        $category->delete();
        return response(['status' => 'success', 'message' => 'تم حذف بيانات القسم بنجاح !']);


        
        // $category = Category::findOrFail($id);
        // $subCategories = SubCategory::where('category_id', $category->id)->count();
        // if ($subCategories > 0) {
        //     return response(['status' => 'error', 'message' => 'لا يمكن حذف القسم لانه يحتوي على اقسام فرعية']);
        // }
        // $category->delete();
        // return response(['status' => 'success', 'message' =>'تم حذف  بيانات القسم بنجاح !']);

    }




    public function changeStatus(Request $request)
    {
        $category = Category::findOrFail($request->id);
        $category->status = $request->status == 'true' ? 1 : 0;
        $category->save();
        return response(['message' => 'تم تغيير حالة القسم بنجاح!']);
    }
}

