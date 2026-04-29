<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ProductTrackController extends Controller
{
    public function index(Request $request)
    {
        if($request->has('tracker')){
        $order = Order::where('invoice_id', $request->tracker)->first();               
        // مصفوفة الترجمة
        $statusTranslations = [
            'pending' => 'قيد الانتظار',
            'processed_and_ready_to_ship' => 'جاري المعالجة',
            'dropped_off' => 'تم التسليم للناقل',
            'shipped' => 'تم الشحن',
            'out_for_delivery' => 'في الطريق للتوصيل',
            'delivered' => 'تم التوصيل',
            'canceled' => 'الطلب ملغي',
        ];
    
        // ترجمة حالة الطلب
        if ($order) {
            $order->order_status = $statusTranslations[$order->order_status] ?? $order->order_status;
        }

            return view('frontend.pages.product-track', compact('order'));

        }else {
            return view('frontend.pages.product-track');
        }
    }


    // public function trackOrder(Request $request) {
    //     $order = Order::where('invoice_id', $request->tracker)->first();
    
    //     // مصفوفة الترجمة
    //     $statusTranslations = [
    //         'pending' => 'قيد الانتظار',
    //         'processed_and_ready_to_ship' => 'جاري المعالجة',
    //         'dropped_off' => 'تم التسليم للناقل',
    //         'shipped' => 'تم الشحن',
    //         'out_for_delivery' => 'في الطريق للتوصيل',
    //         'delivered' => 'تم التوصيل',
    //         'canceled' => 'الطلب ملغي',
    //     ];
    
    //     // ترجمة حالة الطلب
    //     if ($order) {
    //         $order->order_status = $statusTranslations[$order->order_status] ?? $order->order_status;
    //     }
    
    //     return view('frontend.track-order', compact('order'));
    // }
}
