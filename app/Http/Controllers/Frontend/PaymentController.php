<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\GeneralSettings;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Cart;

class PaymentController extends Controller
{
    public function index()
    {
        if(!Session::has('address')){
            return redirect()->route('user.checkout');
        }
        return view('frontend.pages.payment');
    }

    public function paymentSuccess()
    {
        return view('frontend.pages.payment-success');
    }



    public function storeOrder($paymentMethod, $paymentStatus, $transactionId, $paidAmount, $paidCurrencyName)
    {
        $setting = GeneralSettings::first();
        
        $order = new Order();
        $order->invoice_id = rand(1, 999999);
        $order->user_id = Auth::user()->id;
        $order->sub_total = getCartTotal();
        $order->amount =  getFinalPayableAmount();
        $order->currency_name = $setting->currency_name;
        $order->currency_icon = $setting->currency_icon;
        $order->product_qty = \Cart::getContent()->count();
        $order->payment_method = $paymentMethod;
        $order->payment_status = $paymentStatus;
        $order->order_address = json_encode(Session::get('address'));
        $order->shpping_method = json_encode(Session::get('shipping_method'));
        $order->coupon = json_encode(Session::get('coupon'));
        $order->order_status = 'pending';
        $order->save();

        // store order products
        foreach(\Cart::getContent() as $item){

            
            $product = Product::find($item->id);
            $orderProduct = new OrderProduct();
            $orderProduct->order_id = $order->id;
            $orderProduct->product_id = $product->id;
            $orderProduct->product_name = $product->name;
            $orderProduct->variants = json_encode($item->attributes->variants);
            $orderProduct->variant_total = $item->attributes->variants_total;
            $orderProduct->unit_price = $item->price;
            $orderProduct->qty = $item->quantity;
            $orderProduct->save();

            // update product quantity
            $updatedQty = ($product->qty - $item->quantity);
            $product->qty = $updatedQty;
            $product->save();
        }


        // store transaction details
        $transaction = new Transaction();
        $transaction->order_id = $order->id;
        $transaction->transaction_id = $transactionId;
        $transaction->payment_method = $paymentMethod;
        $transaction->amount = getFinalPayableAmount();
        $transaction->amount_real_currency = $paidAmount;
        $transaction->amount_real_currency_name = $paidCurrencyName;
        $transaction->save();

    }

    

    public function clearSession()
    {
        \Cart::clear();
        Session::forget('address');
        Session::forget('shipping_method');
        Session::forget('coupon');
    }
    




    public function payWithCod(Request $request)
    {
        // 1. جلب إعدادات الدفع عند الاستلام من ملف الإعدادات
        $codStatus = config('cod.status');
    
        // 2. إذا كان الدفع عند الاستلام معطلًا، نعيد المستخدم إلى الصفحة السابقة
        if ($codStatus == 0) {
            return redirect()->back();
        }
    
        // 3. جلب الإعدادات العامة (إذا كنت تحتاجها)
        $setting = GeneralSettings::first();
    
        // 4. حساب المبلغ المطلوب دفعه (مع إضافة الرسوم إذا لزم الأمر)
        $total = getFinalPayableAmount() + config('cod.fee');
        $payableAmount = round($total, 2);
    
        // 5. تخزين الطلب في قاعدة البيانات
        $this->storeOrder('COD', 0, Str::random(10), $payableAmount, $setting->currency_name);
    
        // 6. تنظيف الجلسة (Session)
        $this->clearSession();
        toastr('تم تنفيذ الطلب بنجاح!', 'success');
    
        // 7. إعادة توجيه المستخدم إلى صفحة نجاح الدفع
        return redirect()->route('home');
    }



}















