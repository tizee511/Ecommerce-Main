<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SubCategoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{


    public function index(SubCategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.sub-category.index');
    }


    
    public function create()
    {
        $categories = Category::all();
        return view('admin.sub-category.create', compact('categories'));
    }

  

    public function store(Request $request)
    {
        $this->validateRequest($request);
        SubCategory::create([
            'name' => $request->name,
            'slug' => $request->name,
            'status' => $request->status,
            'category_id' => $request->category_id,
        ]);

        toastr('تم اضافة الفئة الفرعية بنجاح', 'success');
        return redirect()->route('admin.sub-category.index');
    }


    public function edit(string $id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $categories = Category::all();
        return view('admin.sub-category.edit', compact('subCategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $this->validateRequest($request);
        $category = SubCategory::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'slug' => $request->name,
            'status' => $request->status,
            'category_id' => $request->category_id,
        ]);

        toastr('تم تعديل الفئة الفرعية بنجاح', 'success');
        return redirect()->route('admin.sub-category.index');
    }


    public function destroy(string $id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $subCategory->delete();
        return response(['status' => 'success', 'message' =>'تم حذف  بيانات الفئة الفرعية بنجاح !']);
    }


    public function changeStatus(Request $request)
    {
        $category = SubCategory::findOrFail($request->id);
        $category->status = $request->status == 'true' ? 1 : 0;
        $category->save();

        return response(['message' => 'تم تحديث حالة القسم بنجاح!']);
    }


    private function validateRequest(Request $request)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'status'=>['required'],
            'category_id'  => ['required'],
        ]);
    }
}
