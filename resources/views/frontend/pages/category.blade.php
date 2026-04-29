
@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || الدفع
@endsection

@section('content')

    <!--============================
        BREADCRUMB START
    ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>الأقسام</h4>
                        <ul>
                            <li><a href="{{url('/')}}">الرئيسية</a></li>
                            <li><a href="javascript:;">الأقسام</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BREADCRUMB END
    ==============================-->


    <!--============================
      الأقسام START
    ==============================-->

    <section id="wsus__product_page" class="wsus__categories">
        <div class="container">
            <div class="row">
                <div class="">
                    <div class="row">
                        @foreach ($categories as $category)
                        <div class="col-xl-6 col-md-6">
                            <div class="wsus__vendor_single"> <!-- نفس الفئة المستخدمة في صفحة البائعين -->
                                <img src="{{ asset($category->image ?? 'uploads/media_67a3bae8d7d7b.jpg') }}" alt="category" class="img-fluid w-100">
                                <div class="wsus__vendor_text"> <!-- نفس الفئة المستخدمة في صفحة البائعين -->
                                    <div class="wsus__vendor_text_center"> <!-- نفس الفئة المستخدمة في صفحة البائعين -->
                                        <h4>{{ $category->name }}</h4>
                                        <!-- يمكنك إضافة تفاصيل إضافية هنا إذا كانت متوفرة في جدول الأقسام -->
                                        <a href="javascript:;"><i class="far fa-phone-alt"></i>{{$settings->contact_phone}}</a>
                                        <a href="javascript:;"><i class="fal fa-envelope"></i>{{ $settings->contact_email }}</a>
                                        <a href="{{ route('category.products', $category->id) }}" class="common_btn">تصفح القسم</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-xl-12">
                    <section id="pagination">
                        <div class="mt-5">
                            @if ($categories->hasPages())
                                {{ $categories->links() }}
                            @endif
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
    <!--============================
       الأقسام END
    ==============================-->
@endsection



{{-- <section id="wsus__product_page" class="wsus__categories">
    <div class="container">
        <div class="row">
            <div class="">
                <div class="row">
                    @foreach ($categories as $category)
                    <div class="col-xl-6 col-md-6">
                        <div class="wsus__vendor_single"> <!-- نفس الفئة المستخدمة في صفحة البائعين -->
                            <img src="{{ asset($category->image) }}" alt="category" class="img-fluid w-100">
                            <div class="wsus__vendor_text"> <!-- نفس الفئة المستخدمة في صفحة البائعين -->
                                <div class="wsus__vendor_text_center"> <!-- نفس الفئة المستخدمة في صفحة البائعين -->
                                    <h4>{{ $category->name }}</h4>
                                    <!-- يمكنك إضافة تفاصيل إضافية هنا إذا كانت متوفرة في جدول الأقسام -->
                                    <a href="javascript:;"><i class="far fa-phone-alt"></i> هاتف القسم (اختياري)</a>
                                    <a href="javascript:;"><i class="fal fa-envelope"></i> بريد القسم (اختياري)</a>
                                    <a href="{{ route('category.products', $category->id) }}" class="common_btn">تصفح القسم</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-xl-12">
                <section id="pagination">
                    <div class="mt-5">
                        @if ($categories->hasPages())
                            {{ $categories->links() }}
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </div>
</section> --}}