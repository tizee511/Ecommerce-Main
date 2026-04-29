



@extends('frontend.layouts.master')

@section('title')
    {{ $settings->site_name }} ||  تواصل معنا 
@endsection

@section('content')
    <!--============================
                بداية شريط التنقل
            ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>اتصل بنا</h4>
                        <ul>
                            <li><a href="#">الرئيسية</a></li>
                            <li><a href="#">اتصل بنا</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
                نهاية شريط التنقل
            ==============================-->


    <!--============================
                بداية صفحة الاتصال
            ==============================-->
    <section id="wsus__contact">
        <div class="container">
            <div class="wsus__contact_area">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="row">
                            @if ($settings->contact_email)
                                <div class="col-xl-12">
                                    <div class="wsus__contact_single">
                                        <i class="fal fa-envelope"></i>
                                        <h5>عنوان البريد الإلكتروني</h5>
                                        <a href="mailto:example@gmail.com">{{ @$settings->contact_email }}</a>
                                        <span><i class="fal fa-envelope"></i></span>
                                    </div>
                                </div>
                            @endif
                            @if ($settings->contact_phone)
                                <div class="col-xl-12">
                                    <div class="wsus__contact_single">
                                        <i class="far fa-phone-alt"></i>
                                        <h5>رقم الهاتف</h5>
                                        <a
                                            href="macallto:{{ @$settings->contact_phone }}">{{ @$settings->contact_phone }}</a>
                                        <span><i class="far fa-phone-alt"></i></span>
                                    </div>
                                </div>
                            @endif
                            @if ($settings->contact_address)
                                <div class="col-xl-12">
                                    <div class="wsus__contact_single">
                                        <i class="fal fa-map-marker-alt"></i>
                                        <h5>عنوان الاتصال</h5>
                                        <a href="javascript:;">{{ @$settings->contact_address }}</a>
                                        <span><i class="fal fa-map-marker-alt"></i></span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <div class="wsus__contact_question">
                            <h5>أرسل لنا رسالة</h5>

                            <form id="contact-form" >
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__con_form_single">
                                            <input type="text" placeholder="اسمك" name="name">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__con_form_single">
                                            <input type="email" placeholder="البريد الإلكتروني" name="email">
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__con_form_single">
                                            <input type="text" placeholder="الموضوع" name="subject">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__con_form_single">
                                            <textarea cols="3" rows="5" placeholder="الرسالة" name="message"></textarea>
                                        </div>
                                        <button type="submit" class="common_btn" id="form-submit">أرسل الآن</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="wsus__con_map">
                            <iframe src="{{ $settings->map }}" width="1600" height="450" style="border:0;"
                                allowfullscreen="100" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
                نهاية صفحة الاتصال
            ==============================-->
@endsection

@push('scripts')

    <script>
        $(document).ready(function() {
            $('#contact-form').on('submit', function(e) {
                e.preventDefault();

                let name = $('input[name="name"]').val();
                let email = $('input[name="email"]').val();
                let subject = $('input[name="subject"]').val();
                let message = $('textarea[name="message"]').val();

                if (!name || !email || !subject || !message) {
                    toastr.error('يرجى ملء جميع الحقول المطلوبة.');
                    return;
                }

                if (!validateEmail(email)) {
                    toastr.error('البريد الإلكتروني غير صالح.');
                    return;
                }

                let data = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: "{{ route('handle-contact-form') }}",

                    // token: '{{ csrf_token() }}' // إضافة التوكن هنا

                    data: data,
                    beforeSend: function() {
                        $('#form-submit').text('يتم الإرسال..');
                        $('#form-submit').attr('disabled', true);
                    },
                    success: function(data) {
                        if (data.status == 'success') {
                            toastr.success(data.message);
                            $('#contact-form')[0].reset();
                            $('#form-submit').text('أرسل الآن');
                            $('#form-submit').attr('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.error(value);
                            });
                        } else {
                            toastr.error('حدث خطأ أثناء الإرسال. يرجى المحاولة مرة أخرى.');
                        }

                        // إعادة تفعيل الزر
                        $('#form-submit').text('أرسل الآن');
                        $('#form-submit').attr('disabled', false);
                    }
                });
            });

            function validateEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(String(email).toLowerCase());
            }
        });
    </script>

@endpush
