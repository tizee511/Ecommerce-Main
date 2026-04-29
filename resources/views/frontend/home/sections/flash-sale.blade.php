

<section id="wsus__flash_sell" class="wsus__flash_sell_2">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="offer_time" style="background: url({{asset('frontend/images/flash_sell_bg.jpg')}})">
                    <div class="wsus__flash_coundown">
                        <!-- عنوان قسم التخفيضات -->
                        <span class="end_text">عروض الخصومة</span>
                        <!-- عداد تنازلي -->
                        <div class="simply-countdown simply-countdown-one"></div>
                        <!-- زر "شاهد المزيد" -->
                        <a class="common_btn" href="{{ route('flash-sale') }}">شاهد المزيد <i class="fas fa-caret-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row flash_sell_slider">
            @php
                // جلب المنتجات المعروضة في العروض الخاصة
                $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
               ->with(['category', 'subcategory', 'productImageGalleries', 'variants', 'brand'])
                    ->whereIn('id', $flashSaleItems) // تصفية المنتجات بناءً على القائمة المحددة
                    ->get(); // جلب النتائج
            @endphp

            <!-- عرض كل منتج باستخدام مكون "product-card" -->
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
    $(document).ready(function(){
        // تهيئة العداد التنازلي
        simplyCountdown('.simply-countdown-one', {
            year: {{date('Y', strtotime($flashSaleDate->end_date))}}, // سنة انتهاء العرض
            month: {{date('m', strtotime($flashSaleDate->end_date))}}, // شهر انتهاء العرض
            day: {{date('d', strtotime($flashSaleDate->end_date))}}, // يوم انتهاء العرض
        });
    });
</script>
@endpush