@php
    use App\Models\FooterSetting;
    $footerSetting = FooterSetting::first(); // جلب أول سجل من الجدول
@endphp

<footer class="footer_2">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xl-3 col-sm-7 col-md-6 col-lg-3">
                <div class="wsus__footer_content">
                    <a class="wsus__footer_2_logo" href="/">
                        <img src="{{ asset('uploads/media_645627dd34272.png') }}" alt="الشعار">
                    </a>

                    <a class="action" href="callto:{{ $footerSetting->phone }}"><i class="fa fa-phone-alt"></i>{{ $footerSetting->phone }}</a>
                    <a class="action" href="mailto:{{ $footerSetting->email }}"><i class="far fa-envelope"></i>{{ $footerSetting->email }}</a>
                    <p><i class="fal fa-map-marker-alt"></i>{{ $footerSetting->address }}</p>
                    <ul class="wsus__footer_social">
                        @foreach(json_decode($footerSetting->social_links, true) as $platform => $link)
                            <li><a class="{{ $platform }}" href="{{ $link }}"><i class="fab fa-{{ $platform }}"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-xl-2 col-sm-5 col-md-4 col-lg-2">
                <div class="wsus__footer_content">
                    <h5>{{ $footerSetting->useful_links_title }}</h5>
                    <ul class="wsus__footer_menu">
                        @foreach(json_decode($footerSetting->useful_links, true) as $title => $url)
                            <li><a href="{{ $url }}"><i class="fa fa-caret-right"></i>{{ $title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-xl-4 col-sm-7 col-md-8 col-lg-5">
                <div class="wsus__footer_content wsus__footer_content_2">
                    <h3>اشترك في نشرتنا الإخبارية</h3>
                    <p>احصل على أحدث المعلومات حول الأحداث، العروض والخصومات. احصل على أحدث المعلومات حول الأحداث.</p>
                    <form action="" method="POST" id="newsletter">
                        <input type="text" placeholder="البريد الإلكتروني" name="email" class="newsletter_email">
                        <button type="submit" class="common_btn subscribe_btn">اشترك</button>
                    </form>
                    <div class="footer_payment">
                        <p>نحن نستخدم الدفع الآمن لـ :</p>
                        <img src="{{ asset('frontend/images/credit2.png') }}" alt="بطاقة الدفع" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="wsus__footer_bottom">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="wsus__copyright d-flex justify-content-center">
                        <p>{{ $footerSetting->copyright }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>