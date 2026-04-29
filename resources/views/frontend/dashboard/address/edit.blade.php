


@extends('frontend.dashboard.layouts.master')

@section('content')
<section id="wsus__dashboard">
    <div class="container-fluid">
        @include('frontend.dashboard.layouts.sidebar')

        <div class="row">
            <div class="col-xl-9 col-xxl-10 col-lg-9 ms-auto">
                <div class="dashboard_content mt-2 mt-md-0">
                    <h3><i class="fal fa-gift-card"></i>تعديل العنوان</h3>
                    <div class="wsus__dashboard_add wsus__add_address">
                        <form action="{{route('user.address.update', $address->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>الاسم <b>*</b></label>
                                        <input type="text" placeholder="الاسم" name="name" value="{{$address->name}}">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>البريد الإلكتروني</label>
                                        <input type="email" placeholder="البريد الإلكتروني" name="email" value="{{$address->email}}">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>الهاتف <b>*</b></label>
                                        <input type="text" placeholder="الهاتف" name="phone" value="{{$address->phone}}">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>الدولة <b>*</b></label>
                                        <div class="wsus__topbar_select">
                                            <select class="select_2" name="country">
                                                <option>اختر الدولة</option>
                                                @foreach (config('settings.country_list') as $country)
                                                    <option {{$country === $address->country ? 'selected' : ''}} value="{{$country}}">{{$country}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>المنطقة <b>*</b></label>
                                        <input type="text" placeholder="المنطقة" name="state" value="{{$address->state}}">
                                    </div>
                                </div>

                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>المدينة <b>*</b></label>
                                        <input type="text" placeholder="المدينة" name="city" value="{{$address->city}}">
                                    </div>
                                </div>

                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>الرمز البريدي <b>*</b></label>
                                        <input type="text" placeholder="الرمز البريدي" name="zip" value="{{$address->zip}}">
                                    </div>
                                </div>

                                <div class="col-xl-6 col-md-6">
                                    <div class="wsus__add_address_single">
                                        <label>العنوان <b>*</b></label>
                                        <input type="text" placeholder="العنوان" name="address" value="{{$address->address}}">
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <button type="submit" class="common_btn">تحديث</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection