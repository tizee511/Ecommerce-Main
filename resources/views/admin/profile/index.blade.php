@extends('admin.layouts.master')

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>الملف الشخصي</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></div>
                <div class="breadcrumb-item">الملف الشخصي </div>
            </div>
        </div>
        <div class="section-body">


            <form action="{{ route('admin.profile.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group wsus__input">
                    <label>معاينة</label>
                    <br>
                    <img width="200px" src="{{ asset($profile->image ) ?? 'null' }}" alt="">
                </div>
                <div class="form-group wsus__input">
                    <label>الصورة</label>
                    <input type="file" class="form-control" name="image">
                </div>

                <div class="row">
                    <div class="col-md-6 form-group wsus__input">
                        <label>الاسم</label>
                        <input type="text" class="form-control" name="name" value="{{ $profile->name }}">
                    </div>

                    <div class="col-md-6 form-group wsus__input">
                      <label>البريد الإلكتروني</label>
                      <input type="text" class="form-control" name="email" value="{{ $profile->email }}">
                    </div>

                    <div class="col-md-6 form-group wsus__input">
                        <label>كلمة المرور الجديدة</label>
                        <input type="password" class="form-control" name="password">
                    </div>

                    <div class="col-md-6 form-group wsus__input">
                        <label>تأكيد كلمة المرور</label>
                        <input type="password" class="form-control" name="password_confirmation">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">تحديث</button>
            </form>

        </div>
    </section>
@endsection


