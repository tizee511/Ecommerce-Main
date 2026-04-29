
@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || قائمة الرغبات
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
                        <h4>قائمة الرغبات</h4>
                        <ul>
                            <li><a href="#">الرئيسية</a></li>
                            <li><a href="#">المنتجات</a></li>
                            <li><a href="#">قائمة الرغبات</a></li>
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
        بداية صفحة عرض السلة
    ==============================-->
    <section id="wsus__cart_view">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="wsus__cart_list wishlist">
                        <div class="table-responsive">
                            <table>
                                <tbody>
                                    <tr class="d-flex">
                                        <th class="wsus__pro_img">
                                            صورة المنتج
                                        </th>

                                        <th class="wsus__pro_name" style="width:500px">
                                            تفاصيل المنتج
                                        </th>

                                        <th class="wsus__pro_status">
                                            الكمية
                                        </th>

                                        <th class="wsus__pro_tk" style="width:238px" >
                                            السعر
                                        </th>

                                        <th class="wsus__pro_icon">
                                            الإجراء
                                        </th>
                                    </tr>
                                    @foreach ($wishlistProducts as $item)

                                    <tr class="d-flex">
                                        <td class="wsus__pro_img"><img src="{{asset($item->product->thumb_image)}}" alt="product"
                                                class="img-fluid w-100">
                                            <a href="{{route('user.wishlist.destory', $item->id)}}"><i class="far fa-times"></i></a>
                                        </td>

                                        <td class="wsus__pro_name" style="width:500px">
                                            <p>{{$item->product->name}}</p>
                                        </td>

                                        <td class="wsus__pro_status">
                                            <p>{{$item->product->qty}}</p>
                                        </td>

                                        <td class="wsus__pro_tk" style="width:238px">
                                            <h6>
                                                {{$settings->currency_icon}}{{$item->product->price}}
                                            </h6>
                                        </td>

                                        <td class="">
                                            <a class="common_btn" href="{{route('product-detail', $item->product->slug)}}">عرض المنتج</a>
                                        </td>
                                    </tr>

                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        نهاية صفحة عرض السلة
    ==============================-->
@endsection

@push('scripts')

@endpush
