@extends('frontend.layouts.master')

@section('title')
    {{ $settings->site_name }} || عرض السلة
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
                        <h4>عرض السلة</h4>
                        <ul>
                            <li><a href="#">الرئيسية</a></li>
                            <li><a href="#">المنتجات</a></li>
                            <li><a href="#">عرض السلة</a></li>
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
            CART VIEW PAGE START
    ==============================-->
    <section id="wsus__cart_view">
        <div class="container">
            <div class="row">
                <div class="col-xl-9">
                    <div class="wsus__cart_list">
                        <div class="table-responsive">
                            <table>
                                <tbody>
                                    <tr class="d-flex">
                                        <th class="wsus__pro_img">صورة المنتج</th>
                                        <th class="wsus__pro_name">تفاصيل المنتج</th>
                                        <th class="wsus__pro_tk">سعر الوحدة</th>
                                        <th class="wsus__pro_tk">الإجمالي</th>
                                        <th class="wsus__pro_select">الكمية</th>
                                        <th class="wsus__pro_icon">
                                            <a href="#" class="common_btn clear_cart">إفراغ السلة</a>
                                        </th>
                                    </tr>
                                    @foreach ($cartItems as $item)
                                        <tr class="d-flex">
                                            <td class="wsus__pro_img">
                                                <img src="{{ asset($item->attributes->image) }}" alt="product"
                                                    class="img-fluid w-100">
                                            </td>

                                            <td class="wsus__pro_name">
                                                <p>{!! $item->name !!}</p>
                                                @foreach ($item->attributes->variants as $key => $variant)
                                                    <span>{{ $key }}: {{ $variant['name'] }}
                                                        ({{ $settings->currency_icon . $variant['price'] }})
                                                    </span>
                                                @endforeach
                                            </td>
                                            <td class="wsus__pro_tk">
                                                <h6>{{ $settings->currency_icon . $item->price }}</h6>
                                            </td>
                                            <td class="wsus__pro_tk">
                                                <h6 id="{{ $item->id }}">
                                                    {{ $settings->currency_icon . ($item->price + $item->attributes->variants_total) * $item->quantity }}
                                                </h6>
                                            </td>
                                            <td class="wsus__pro_select">
                                                <div class="product_qty_wrapper">
                                                    <button class="btn btn-danger product-decrement">-</button>
                                                    <input class="product-qty" data-rowid="{{ $item->id }}"
                                                        type="text" min="1" max="100"
                                                        value="{{ $item->quantity }}" readonly />
                                                    <button class="btn btn-success product-increment">+</button>
                                                </div>
                                            </td>
                                            <td class="wsus__pro_icon">

                                                <a href="{{ route('cart.remove-product', $item->id) }}"><i
                                                        class="far fa-times"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if (count($cartItems) === 0)
                                        <tr class="d-flex">
                                            <td class="wsus__pro_icon" rowspan="2" style="width:100%">السلة فارغة!</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3">
                    <div class="wsus__cart_list_footer_button" id="sticky_sidebar">
                        <h6>إجمالي السلة</h6>
                        <p>الإجمالي الفرعي: <span id="sub_total">{{ $settings->currency_icon }}{{ getCartTotal() }}</span>
                        </p>
                        <p>القسيمة(-): <span id="discount">{{ $settings->currency_icon }}{{ getCartDiscount() }}</span>
                        </p>
                        <p class="total"><span>الإجمالي:</span> <span
                                id="cart_total">{{ $settings->currency_icon }}{{ getMainCartTotal() }}</span></p>

                        <form id="coupon_form">
                            <input type="text" placeholder="رمز القسيمة" name="coupon_code"
                                value="{{ session()->has('coupon') ? session()->get('coupon')['coupon_code'] : '' }}">
                            <button type="submit" class="common_btn">تطبيق</button>
                        </form>
                        <a class="common_btn mt-4 w-100 text-center" href="{{ route('user.checkout') }}">إتمام الشراء</a>
                        <a class="common_btn mt-1 w-100 text-center" href="/"><i class="fab fa-shopify"></i> مواصلة
                            التسوق</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
            CART VIEW PAGE END
    ==============================-->


@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // incriment product quantity
            $('.product-increment').on('click', function() {
                let input = $(this).siblings('.product-qty');
                let currentQuantity = parseInt(input.val()); // الكمية الحالية
                let newQuantity = currentQuantity + 1; // الكمية الجديدة
                let id = input.data('rowid');

                $.ajax({
                    url: "{{ route('cart.update-quantity') }}",
                    method: 'POST',
                    data: {
                        id: id,
                        quantity: newQuantity
                    },
                    success: function(data) {
                        if (data.status === 'success') {
                            // تحديث الكمية في الواجهة
                            input.val(newQuantity);

                            // تحديث السعر الإجمالي
                            let productId = '#' + id;
                            let totalAmount = "{{ $settings->currency_icon }}" + data
                                .product_total;
                            $(productId).text(totalAmount);

                            // تحديث القيم الإجمالية
                            renderCartSubTotal();
                            calculateCouponDescount();

                            // عرض رسالة نجاح
                            toastr.success(data.message);
                        } else if (data.status === 'error') {
                            // عرض رسالة خطأ
                            toastr.error(data.message);

                            // إعادة تعيين الكمية إلى القيمة السابقة
                            input.val(currentQuantity);
                        }
                    },
                    error: function(data) {
                        // إعادة تعيين الكمية إلى القيمة السابقة في حالة خطأ الاتصال
                        input.val(currentQuantity);
                        toastr.error('حدث خطأ أثناء تحديث الكمية');
                    }
                });
            });


            // decrement product quantity
            $('.product-decrement').on('click', function() {
                let input = $(this).siblings('.product-qty');
                let currentQuantity = parseInt(input.val()); // الكمية الحالية
                let newQuantity = currentQuantity - 1; // الكمية الجديدة
                let id = input.data('rowid');

                // التأكد من أن الكمية لا تقل عن 1
                if (newQuantity < 1) {
                    newQuantity = 1;
                }

                $.ajax({
                    url: "{{ route('cart.update-quantity') }}",
                    method: 'POST',
                    data: {
                        id: id,
                        quantity: newQuantity
                    },
                    success: function(data) {
                        if (data.status === 'success') {
                            // تحديث الكمية في الواجهة
                            input.val(newQuantity);

                            // تحديث السعر الإجمالي
                            let productId = '#' + id;
                            let totalAmount = "{{ $settings->currency_icon }}" + data
                                .product_total;
                            $(productId).text(totalAmount);

                            // تحديث القيم الإجمالية
                            renderCartSubTotal();
                            calculateCouponDescount();

                            // عرض رسالة نجاح
                            toastr.success(data.message);
                        } else if (data.status === 'error') {
                            // عرض رسالة خطأ
                            toastr.error(data.message);

                            // إعادة تعيين الكمية إلى القيمة السابقة
                            input.val(currentQuantity);
                        }
                    },
                    error: function(data) {
                        // إعادة تعيين الكمية إلى القيمة السابقة في حالة خطأ الاتصال
                        input.val(currentQuantity);
                        toastr.error('حدث خطأ أثناء تحديث الكمية');
                    }
                });
            });




            // clear cart
            $('.clear_cart').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "سيتم إفراغ سلة التسوق بالكامل!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'نعم، إفراغ السلة!',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'get',
                            url: "{{ route('clear.cart') }}",
                            success: function(data) {
                                if (data.status === 'success') {
                                    window.location.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                console.log(error);
                            }
                        })
                    }
                })
            })



            // get subtotal of cart and put it on dom
            function renderCartSubTotal() {
                $.ajax({
                    method: 'GET',
                    url: "{{ route('cart.sidebar-product-total') }}",
                    success: function(data) {
                        $('#sub_total').text("{{ $settings->currency_icon }}" + data);
                    },
                    error: function(data) {
                        console.log(data);
                    }
                })
            }


            // applay coupon on cart
            $('#coupon_form').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'GET',
                    url: "{{ route('apply-coupon') }}",
                    data: formData,
                    success: function(data) {
                        if (data.status === 'error') {
                            toastr.error(data.message)
                        } else if (data.status === 'success') {
                            calculateCouponDescount()
                            toastr.success(data.message)
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                })

            })

            // calculate discount amount
            function calculateCouponDescount() {
                $.ajax({
                    method: 'GET',
                    url: "{{ route('coupon-calculation') }}",
                    success: function(data) {
                        if (data.status === 'success') {
                            $('#discount').text('{{ $settings->currency_icon }}' + data.discount);
                            $('#cart_total').text('{{ $settings->currency_icon }}' + data.cart_total);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                })
            }


        })
    </script>
@endpush
