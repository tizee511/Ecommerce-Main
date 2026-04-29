



<section id="wsus__monthly_top" class="wsus__monthly_top_2">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="wsus__section_header for_md">
                    <h3>كل المنتجات</h3>
                </div>
            </div>
        </div>
        @php
            // جلب كل المنتجات من قاعدة البيانات
            $products = \App\Models\Product::withAvg('reviews', 'rating')
                        ->with(['variants', 'category', 'productImageGalleries'])
                        ->orderBy('id', 'DESC')
                        ->get();
        @endphp
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="row grid">
                    @foreach ($products as $item)
                        <div class="col-xl-2 col-6 col-sm-6 col-md-4 col-lg-3">
                            <a class="wsus__hot_deals__single" href="{{route('product-detail', $item->slug)}}">
                                <div class="wsus__hot_deals__single_img">
                                    <img src="{{asset($item->thumb_image)}}" alt="{{$item->name}}" class="img-fluid w-100">
                                </div>
                                <div class="wsus__hot_deals__single_text">
                                    <h5>{{ Str::limit($item->name, 20) }}</h5>
                                    <p class="wsus__rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $item->reviews_avg_rating)
                                            <i class="fas fa-star"></i>
                                            @else
                                            <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </p>
                                    @if (checkDiscount($item))
                                        <p class="wsus__tk">{{$settings->currency_icon}}{{$item->offer_price}} <del>{{$settings->currency_icon}}{{$item->price}}</del></p>
                                    @else
                                        <p class="wsus__tk">{{$settings->currency_icon}}{{$item->price}}</p>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
