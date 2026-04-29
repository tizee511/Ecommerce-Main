
@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || الدفع
@endsection

@section('content')
    <!--============================
        شريط التنقل (Breadcrumb)
    ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <!-- عنوان الصفحة -->
                        <h4>الدفع</h4>
                        <!-- مسار الصفحة -->
                        <ul>
                            <li><a href="{{route('home')}}">الرئيسية</a></li>
                            <li><a href="javascript:;">الدفع</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--============================
        صفحة الدفع الرئيسية
    ==============================-->
    <section id="wsus__cart_view">
        <div class="container">
            <div class="row">
                <!-- قسم تفاصيل الشحن -->
                <div class="col-xl-8 col-lg-7">
                    <div class="wsus__check_form">
                        <div class="d-flex">
                            <h5>تفاصيل الشحن</h5>
                            <!-- زر فتح نافذة لإضافة عنوان جديد -->
                            <a href="javascript:;" style="margin-left:auto;" class="common_btn" data-bs-toggle="modal" data-bs-target="#exampleModal">إضافة عنوان جديد</a>
                        </div>

                        <div class="row">
                            @foreach ($addresses as $address)
                                <div class="col-xl-6">
                                    <!-- كرت يعرض كل عنوان محفوظ -->
                                    <div class="wsus__checkout_single_address">
                                        <div class="form-check">
                                            <!-- اختيار عنوان الشحن -->
                                            <input class="form-check-input shipping_address" data-id="{{$address->id}}" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                اختيار العنوان
                                            </label>
                                        </div>
                                        <!-- تفاصيل العنوان -->
                                        <ul>
                                            <li><span>الاسم :</span> {{$address->name}}</li>
                                            <li><span>الهاتف :</span> {{$address->phone}}</li>
                                            <li><span>البريد الإلكتروني :</span> {{$address->email}}</li>
                                            <li><span>البلد :</span> {{$address->country}}</li>
                                            <li><span>المدينة :</span> {{$address->city}}</li>
                                            <li><span>الرمز البريدي :</span> {{$address->zip}}</li>
                                            <li><span>العنوان :</span> {{$address->address}}</li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- قسم ملخص الطلب وطرق الشحن -->
                <div class="col-xl-4 col-lg-5">
                    <div class="wsus__order_details" id="sticky_sidebar">
                        <p class="wsus__product">طرق الشحن</p>
                        @foreach ($shippingMethods as $method)
                            @if ($method->type === 'min_cost' && getCartTotal() >= $method->min_cost)
                                <!-- طريقة الشحن إذا كان لها حد أدنى للتكلفة -->
                                <div class="form-check">
                                    <input class="form-check-input shipping_method" type="radio" name="exampleRadios" id="exampleRadios1" value="{{$method->id}}" data-id="{{$method->cost}}">
                                    <label class="form-check-label" for="exampleRadios1">
                                        {{$method->name}}
                                        <span>التكلفة: ({{$settings->currency_icon}}{{$method->cost}})</span>
                                    </label>
                                </div>
                            @elseif ($method->type === 'flat_cost')
                                <!-- طريقة الشحن بتكلفة ثابتة -->
                                <div class="form-check">
                                    <input class="form-check-input shipping_method" type="radio" name="exampleRadios" id="exampleRadios1" value="{{$method->id}}" data-id="{{$method->cost}}">
                                    <label class="form-check-label" for="exampleRadios1">
                                        {{$method->name}}
                                        <span>التكلفة: ({{$settings->currency_icon}}{{$method->cost}})</span>
                                    </label>
                                </div>
                            @endif
                        @endforeach

                        <!-- ملخص الطلب -->
                        <div class="wsus__order_details_summery">
                            <p>المجموع الفرعي: <span>{{$settings->currency_icon}}{{getCartTotal()}}</span></p>
                            <p>رسوم الشحن (+): <span id="shipping_fee">{{$settings->currency_icon}}0</span></p>
                            <p>القسيمة (-): <span>{{$settings->currency_icon}}{{getCartDiscount()}}</span></p>
                            <p><b>الإجمالي:</b> <span><b id="total_amount" data-id="{{getMainCartTotal()}}">{{$settings->currency_icon}}{{getMainCartTotal()}}</b></span></p>
                        </div>

                        <!-- الموافقة على الشروط -->
                        <div class="terms_area">
                            <div class="form-check">
                                <input class="form-check-input agree_term" type="checkbox" value="" id="flexCheckChecked3" checked>
                                <label class="form-check-label" for="flexCheckChecked3">
                                    لقد قرأت ووافقت على <a href="#">الشروط والأحكام *</a>
                                </label>
                            </div>
                        </div>

                        <!-- نموذج إخفائي لجمع بيانات الطلب -->
                        <form action="" id="checkOutForm">
                            <input type="hidden" name="shipping_method_id" value="" id="shipping_method_id">
                            <input type="hidden" name="shipping_address_id" value="" id="shipping_address_id">
                        </form>
                        <!-- زر إتمام الطلب -->
                        <a href="#" id="submitCheckoutForm" class="common_btn">إتمام الطلب</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="wsus__popup_address">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">إضافة عنوان جديد</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="wsus__check_form p-3">
                            <form action="{{route('user.checkout.address.create')}}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="الاسم *" name="name" value="{{old('name')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="الهاتف *" name="phone" value="{{old('phone')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="email" placeholder="البريد الإلكتروني *" name="email" value="{{old('email')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <select class="select_2" name="country">
                                                <option value="">الدولة / المنطقة *</option>
                                                @foreach (config('settings.country_list') as $key => $county)
                                                    <option {{$county === old('country') ? 'selected' : ''}} value="{{$county}}">{{$county}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="الولاية *" name="state" value="{{old('state')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="المدينة / البلدة *" name="city" value="{{old('city')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="الرمز البريدي *" name="zip" value="{{old('zip')}}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="wsus__check_single_form">
                                            <input type="text" placeholder="العنوان *" name="address" value="{{old('address')}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__check_single_form">
                                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        // إعداد Ajax مع رمز الحماية CSRF
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // إعداد النموذج الافتراضي (إلغاء تحديد الخيارات)
        $('input[type="radio"]').prop('checked', false);
        $('#shipping_method_id').val("");
        $('#shipping_address_id').val("");

        // عند اختيار طريقة الشحن
        $('.shipping_method').on('click', function(){
            let shippingFee = $(this).data('id'); // الحصول على قيمة رسوم الشحن
            let currentTotalAmount = $('#total_amount').data('id'); // الحصول على المجموع الحالي
            let totalAmount = currentTotalAmount + shippingFee; // حساب المجموع الجديد

            $('#shipping_method_id').val($(this).val()); // تخزين معرف طريقة الشحن
            $('#shipping_fee').text("{{$settings->currency_icon}}" + shippingFee); // تحديث رسوم الشحن
            $('#total_amount').text("{{$settings->currency_icon}}" + totalAmount); // تحديث المجموع الكلي
        });

        // عند اختيار عنوان الشحن
        $('.shipping_address').on('click', function(){
            $('#shipping_address_id').val($(this).data('id')); // تخزين معرف عنوان الشحن
        });

        // عند الضغط على زر إتمام الطلب
        $('#submitCheckoutForm').on('click', function(e){
            e.preventDefault(); // منع إعادة تحميل الصفحة

            // التحقق من إدخال جميع البيانات المطلوبة
            if ($('#shipping_method_id').val() == "") {
                toastr.error('يرجى اختيار طريقة الشحن');
            } else if ($('#shipping_address_id').val() == "") {
                toastr.error('يرجى اختيار عنوان الشحن');
            } else if (!$('.agree_term').prop('checked')) {
                toastr.error('يجب الموافقة على الشروط والأحكام');
            } else {
                // إرسال البيانات عبر Ajax
                $.ajax({
                    url: "{{route('user.checkout.form-submit')}}",
                    method: 'POST',
                    data: $('#checkOutForm').serialize(),
                    
                    success: function(data){
                        if(data.status === 'success'){
                            $('#submitCheckoutForm').text('إتمام الطلب');
                            window.location.href = data.redirect_url; // إعادة التوجيه إلى صفحة النجاح
                        }
                    },
                    error: function(data){
                        console.log(data); // عرض أي أخطاء في وحدة التحكم
                    }
                });
            }
        });
    });
</script>
@endpush

