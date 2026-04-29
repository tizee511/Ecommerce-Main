@extends('admin.layouts.master')

@section('content')
      <!-- المحتوى الرئيسي -->
    <section class="section">
        <div class="section-header">
            <h1>عروض التخفيضات السريعة</h1>
        </div>


          <div class="mb-3">
            <a href="{{route('admin.flash-sale.index')}}" class="btn btn-primary">العودة</a>
          </div>

        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>تاريخ انتهاء العرض</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.flash-sale.update') }}" method="post">
                                @csrf
                                @method('put')
                                <div class="">
                                    <div class="form-group">
                                        <label>تاريخ الانتهاء</label>
                                        <input type="text" class="form-control datepicker" name="end_date"
                                            value="{{ @$flashSaleDate->end_date ?? 'null'  }}">
                                    </div>
                                    <button type="submit" class="btn btn-primary">حفظ</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>إضافة منتجات للعرض</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.flash-sale.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label>اختر المنتج</label>
                                    <select name="product" id="" class="form-control select2">
                                        <option value="">اختر</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>عرض في الصفحة الرئيسية؟</label>
                                            <select name="show_at_home" id="" class="form-control">
                                                <option value="">اختر</option>
                                                <option value="1">نعم</option>
                                                <option value="0">لا</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>الحالة</label>
                                            <select name="status" id="" class="form-control">
                                                <option value="">اختر</option>
                                                <option value="1">نشط</option>
                                                <option value="0">غير نشط</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">حفظ</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </section>
@endsection

@push('scripts')

@endpush

