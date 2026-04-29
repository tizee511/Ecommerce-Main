@extends('frontend.layouts.master')

@section('title')
    {{ $settings->site_name }} || الدفع
@endsection

@section('css')
    <style>
        .payment_unavailable {
            padding: 50px;
            background: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .payment_unavailable i {
            font-size: 50px;
            color: #dc3545;
            margin-bottom: 20px;
        }

        .payment_unavailable h3 {
            font-size: 24px;
            color: #343a40;
            margin-bottom: 10px;
        }

        .payment_unavailable p {
            font-size: 16px;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .payment_unavailable .btn {
            font-size: 16px;
            padding: 10px 30px;
        }
    </style>
@endsection


@section('content')
    <!--============================
            بداية مسار الصفحة
        ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>الدفع</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">الرئيسية</a></li>
                            <li><a href="javascript:;">الدفع</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
            نهاية مسار الصفحة
        ==============================-->


    <!--============================
            بداية صفحة الدفع
        ==============================-->
    <section id="wsus__cart_view">
        <div class="container">
            <div class="wsus__pay_info_area">
                <div class="row">
                    <div class="col-xl-3 col-lg-3">
                        <div class="wsus__payment_menu" id="sticky_sidebar">
                            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                                aria-orientation="vertical">

                                <button class="nav-link common_btn active" id="v-pills-home-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-paypal" type="button" role="tab"
                                    aria-controls="v-pills-paypal" aria-selected="false">Paypal</button>

                                <button class="nav-link common_btn" id="v-pills-profile-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-stripe" type="button" role="tab"
                                    aria-controls="v-pills-stripe" aria-selected="false">Stripe</button>

                                <button class="nav-link common_btn" id="v-pills-profile-tab" data-bs-toggle="pill"
                                    data-bs-target="#v-pills-cod" type="button" role="tab"
                                    aria-controls="v-pills-stripe" aria-selected="false">الدفع عند الاستلام</button>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-5">
                        <div class="tab-content" id="v-pills-tabContent" id="sticky_sidebar">

                            @include('frontend.pages.payment-gateway.stripe')

                            @include('frontend.pages.payment-gateway.paypal')

                            @include('frontend.pages.payment-gateway.cod')

                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4">
                        <div class="wsus__pay_booking_summary" id="sticky_sidebar2">
                            <h5>ملخص الطلب</h5>
                            <p>المجموع الفرعي : <span>{{ $settings->currency_icon }}{{ getCartTotal() }}</span></p>
                            <p>رسوم الشحن(+) : <span>{{ $settings->currency_icon }}{{ getShppingFee() }}</span></p>
                            <p>الخصم(-) : <span>{{ $settings->currency_icon }}{{ getCartDiscount() }}</span></p>
                            <h6>الإجمالي <span>{{ $settings->currency_icon }}{{ getFinalPayableAmount() }}</span></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
            نهاية صفحة الدفع
        ==============================-->
@endsection
