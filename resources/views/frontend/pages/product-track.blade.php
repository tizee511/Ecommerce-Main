




@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || حولنا
@endsection

@push('css')


<style>
    .custom-alert {
        padding: 15px !important;
        margin-bottom: 20px !important;
        border: 1px solid transparent !important;
        border-radius: 4px !important;
        text-align: center !important;
        font-size: 16px !important;
        background-color: #f8d7da !important; /* لون خلفية فاتح */
        border-color:#f5c6cb !important; /* لون حدود */
        color:  #721c24 !important; /* لون النص */
    }

    .custom-alert strong {
        font-weight: bold !important;
    }
</style>
    
@endpush

@section('content')
    <!--============================
        START BREADCRUMB
    ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>تتبع الطلب</h4>
                        <ul>
                            <li><a href="#">الرئيسية</a></li>
                            <li><a href="#">تتبع الطلب</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        END BREADCRUMB
    ==============================-->

    <!--============================
        START TRACKING ORDER
    ==============================-->
    <section id="wsus__login_register">
        <div class="container">
            <div class="wsus__track_area">

                <div class="row">
                    <div class="col-xl-5 col-md-10 col-lg-8 m-auto">

                        <form class="tack_form" action="{{route('product-traking.index')}}" method="GET">

                            <h4 class="text-center">تتبع الطلب</h4>
                            <p class="text-center">تتبع حالة طلبك</p>
                            <div class="wsus__track_input">
                                <label class="d-block mb-2">رقم الفاتورة*</label>
                                <input type="text" placeholder="H25-21578455" name="tracker" value="{{@$order->invoice_id}}">
                            </div>
                            <button type="submit" class="common_btn">تتبع</button>
                        </form>
                    </div>
                </div>
                @if (isset($order) )
                <!-- إذا تم العثور على الطلب -->
                <div class="row">

                    <div class="col-xl-12">
                        <div class="wsus__track_header">
                            <div class="wsus__track_header_text">
                                <div class="row">
                                    <div class="col-xl-3 col-sm-6 col-lg-3">
                                        <div class="wsus__track_header_single">
                                            <h5>تاريخ الطلب</h5>
                                            <p>{{date('d M Y', strtotime(@$order->created_at))}}</p>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-sm-6 col-lg-3">
                                        <div class="wsus__track_header_single">
                                            <h5>الشراء بواسطة:</h5>
                                            <p>{{@$order->user->name}}</p>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-sm-6 col-lg-3">
                                        <div class="wsus__track_header_single">
                                            <h5>الحالة:</h5>
                                            <p>{{@$order->order_status}}</p>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-sm-6 col-lg-3">
                                        <div class="wsus__track_header_single border_none">
                                            <h5>تتبع:</h5>
                                            <p>{{@$order->invoice_id}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-12">
                        <ul class="progtrckr" data-progtrckr-steps="4">
                            <!-- الخطوة 1: قيد الانتظار (دائمًا مكتملة) -->
                            <li class="progtrckr_done icon_one check_mark">قيد الانتظار</li>
                        
                            <!-- التحقق من حالة الطلب -->
                            @if ($order->order_status == 'canceled')
                                <!-- إذا كان الطلب ملغى -->
                                <li class="icon_four red_mark">الطلب ملغي</li>
                            @else
                                <!-- الخطوة 2: جاري المعالجة -->
                                <li class="progtrckr_done icon_two 
                                    @if (in_array($order->order_status, ['جاري المعالجة', 'تم التسليم للناقل', 'تم الشحن', 'في الطريق للتوصيل', 'تم التوصيل']))
                                        check_mark
                                    @endif">
                                    جاري المعالجة
                                </li>
                        
                                <!-- الخطوة 3: في الطريق -->
                                <li class="icon_three 
                                    @if (in_array($order->order_status, ['في الطريق للتوصيل', 'تم التوصيل']))
                                        check_mark
                                    @endif">
                                    في الطريق
                                </li>
                        
                                <!-- الخطوة 4: تم التوصيل -->
                                <li class="icon_four 
                                    @if ($order->order_status == 'تم التوصيل')
                                        check_mark
                                    @endif">
                                    تم التوصيل
                                </li>
                            @endif
                        </ul>

                    </div>

                    <div class="col-xl-12">
                        <a href="{{url('/')}}" class="common_btn"><i class="fas fa-chevron-left"></i> العودة إلى الرئيسية</a>
                    </div>

                </div>

                @elseif(request()->has('tracker'))
                <!-- إذا لم يتم العثور على الطلب -->
                <div class="row">
                    <div class="col-xl-12 text-center mt-4">
                        <div class="custom-alert" role="alert">
                            <strong>تنبيه!</strong> لم يتم العثور على طلب برقم الفاتورة المدخل.
                        </div>
                    </div>
                </div>
                @endif
                
            </div>
        </div>
    </section>
    <!--============================
        END TRACKING ORDER
    ==============================-->
@endsection


