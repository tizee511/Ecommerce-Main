


<div class="modal-body">
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"><i class="far fa-times"></i></button>
    <!-- زر لإغلاق النافذة المنبثقة عند النقر عليه -->
    
    <div class="row">
        <div class="col-xl-6 col-12 col-sm-10 col-md-8 col-lg-6 m-auto display">
            <div class="wsus__quick_view_img">
                <div class="row modal_slider">
                    <div class="col-xl-12">
                        <div class="modal_slider_img">
                            <img src="{{asset($product->thumb_image)}}" alt="المنتج" class="img-fluid w-100">
                            <!-- عرض صورة المنتج الرئيسية -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-6 col-12 col-sm-12 col-md-12 col-lg-6">
            <div class="wsus__pro_details_text">
                <a class="title" href="#">{{limitText($product->name, 150)}}</a>
                <!-- عرض اسم المنتج باستخدام دالة limitText لتحديد عدد الحروف -->

                <p class="wsus__stock_area"><span class="in_stock">متوفر في المخزون</span> (167 عنصر)</p>
                <!-- عرض حالة توفر المنتج في المخزون وعدد الوحدات المتاحة -->

                @if (checkDiscount($product))
                    <h4>{{$settings->currency_icon}}{{$product->offer_price}} <del>{{$settings->currency_icon}}{{$product->price}}</del></h4>
                    <!-- عرض السعر مع الخصم إذا كان المنتج يحتوي على خصم -->
                @else
                    <h4>{{$settings->currency_icon}}{{$product->price}}</h4>
                    <!-- عرض السعر بدون خصم إذا لم يكن هناك خصم -->
                @endif

                <p class="review">
                @php
                    $avgRating = $product->reviews()->avg('rating');
                    $fullRating = round($avgRating);
                @endphp

                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $fullRating)
                    <i class="fas fa-star"></i>
                    @else
                    <i class="far fa-star"></i>
                    @endif
                @endfor
                <span>({{count($product->reviews)}} مراجعة)</span>
                <!-- عرض التقييم بالنجوم وعدد المراجعات -->
                </p>

                <p class="description">{!! limitText($product->short_description, 200) !!}</p>
                <!-- عرض الوصف القصير للمنتج باستخدام دالة limitText -->

                <form class="shopping-cart-form">
                    <div class="wsus__selectbox">
                        <div class="row">
                            <input type="hidden" name="product_id" value="{{$product->id}}">
                            <!-- حقل مخفي يحتوي على معرف المنتج -->

                            @foreach ($product->variants as $variant)
                            @if ($variant->status != 0)
                            <div class="col-xl-6 col-sm-6">
                                <h5 class="mb-2">{{$variant->name}}: </h5>
                                <!-- عرض اسم المتغير -->

                                <select class="select_2" name="variants_items[]">
                                    @foreach ($variant->productVariantItems as $variantItem)
                                    @if ($variantItem->status != 0)
                                        <option value="{{$variantItem->id}}" {{$variantItem->is_default == 1 ? 'selected' : ''}}>{{$variantItem->name}} (${{$variantItem->price}})</option>
                                        <!-- عرض المتغيرات كخيارات للمستخدم -->
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            @endforeach

                        </div>
                    </div>

                    <div class="wsus__quentity">
                        <h5>الكمية :</h5>
                        <div class="select_number">
                            <input class="number_area" name="qty" type="text" min="1" max="100" value="1" />
                            <!-- حقل إدخال للكمية -->
                        </div>
                    </div>

                    <ul class="wsus__button_area">
                        <li><button type="submit" class="add_cart" href="#">أضف إلى السلة</button></li>
                        <!-- زر إضافة المنتج إلى السلة -->

                        <li><a href="" class="add_to_wishlist" data-id="{{$product->id}}"><i class="fal fa-heart"></i></a></li>
                        <!-- رابط لإضافة المنتج إلى قائمة الأمنيات -->
                        {{-- <li><a href="#"><i class="far fa-random"></i></a> --}}
                    </ul>
                </form>

                <p class="brand_model"><span>العلامة التجارية :</span> {{$product->brand->name}}</p>
                <!-- عرض اسم العلامة التجارية للمنتج -->
            </div>
        </div>
    </div>
</div>








