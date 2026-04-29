<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ShippingRuleDataTable;
use App\Http\Controllers\Controller;
use App\Models\ShippingRule;
use Illuminate\Http\Request;

class ShippingRuleController extends Controller
{


    public function index(ShippingRuleDataTable $dataTable)
    {
        return $dataTable->render('admin.shipping-rule.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.shipping-rule.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'type'   => ['required', 'string', 'max:255'],
            'cost'   => ['required',],
            'min_cost'=> ['required', 'integer'],
            'status' => ['required', 'integer'],
        ]);

        $shippingRule = new \App\Models\ShippingRule();
        $shippingRule->name = $request->name;
        $shippingRule->type = $request->type;
        $shippingRule->cost = $request->cost;
        $shippingRule->min_cost = $request->min_cost;
        $shippingRule->status = $request->status;
        $shippingRule->save();
        toastr('تم اضافة الشحن بنجاح', 'success');
        return redirect()->route('admin.shipping-rule.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $shipping = ShippingRule::findOrFail($id);
        return view('admin.shipping-rule.edit', compact('shipping'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'type'   => ['required', 'string', 'max:255'],
            'cost'   => ['required','integer'],
            'min_cost'=> ['required', 'integer'],
            'status' => ['required',],
        ]);

        $shippingRule = ShippingRule::findOrFail($id);
        $shippingRule->name = $request->name;
        $shippingRule->type = $request->type;
        $shippingRule->cost = $request->cost;
        $shippingRule->min_cost = $request->min_cost;
        $shippingRule->status = $request->status;
        $shippingRule->save();
        toastr('تم تعديل الشحن بنجاح', 'success');
        return redirect()->route('admin.shipping-rule.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $shippingRule = \App\Models\ShippingRule::findOrFail($id);
        $shippingRule->delete();
        return response(['status' => 'success', 'message' => 'تم حذف الشحن بنجاح!']);
    }


    // public function changeStatus(Request $request)
    // {
    //     $shipping = ShippingRule::findOrFail($request->id);
    //     $shipping->status = $request->status == 'true' ? 1 : 0;
    //     $shipping->save();

    //     return response(['message' => 'Status has been updated!']);
    // }

    public function changeStatus(Request $request)
    {
        // dd($request->all());
        $shippingRule = ShippingRule::findOrFail($request->id);
        $shippingRule->status = $request->status == 'true' ? 1 : 0;
        $shippingRule->save();
        return response([ 'message' => 'تم تغيير الحالة بنجاح!']);
    }
}
