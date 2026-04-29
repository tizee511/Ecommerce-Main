

{{-- 
@extends('admin.layouts.master')

@section('content')
      <!-- المحتوى الرئيسي -->
        <section class="section">
          <div class="section-header">
            <h1>عناصر متغيرات المنتج</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>إنشاء عنصر جديد</h4>
                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.products-variant-item.store')}}" method="POST">
                        @csrf

                        <!-- حقل اسم المتغير -->
                        <div class="form-group">
                            <label>اسم المتغير</label>
                            <input type="text" class="form-control" name="variant_name" value="{{$variant->name}}" readonly>
                        </div>

                        <!-- حقل مخفي لحفظ معرف المتغير -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="variant_id" value="{{$variant->id}}">
                        </div>

                        <!-- حقل مخفي لحفظ معرف المنتج -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="product_id" value="{{$product->id}}">
                        </div>

                        <!-- حقل اسم العنصر -->
                        <div class="form-group">
                            <label>اسم العنصر</label>
                            <input type="text" class="form-control" name="name" value="">
                        </div>

                        <!-- حقل السعر -->
                        <div class="form-group">
                            <label>السعر <code>(اضبط 0 لجعله مجاني)</code></label>
                            <input type="text" class="form-control" name="price" value="">
                        </div>

                        <!-- حقل الإعداد الافتراضي -->
                        <div class="form-group">
                            <label for="inputState">هل هو افتراضي؟</label>
                            <select id="inputState" class="form-control" name="is_default">
                                <option value="">اختر</option>
                              <option value="1">نعم</option>
                              <option value="0">لا</option>
                            </select>
                        </div>

                        <!-- حقل الحالة -->
                        <div class="form-group">
                            <label for="inputState">الحالة</label>
                            <select id="inputState" class="form-control" name="status">
                              <option value="1">مفعل</option>
                              <option value="0">غير مفعل</option>
                            </select>
                        </div>

                        <!-- زر إنشاء العنصر -->
                        <button type="submit" class="btn btn-primary">إنشاء</button>
                    </form>
                  </div>

                </div>
              </div>
            </div>

          </div>
        </section>

@endsection --}}



@extends('admin.layouts.master')

@section('content')
      <!-- المحتوى الرئيسي -->
        <section class="section">
          <div class="section-header">
            <h1>عناصر متغيرات المنتج</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>إنشاء عنصر جديد</h4>
                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.products-variant-item.store')}}" method="POST">
                        @csrf

                        <!-- صف يحتوي على عنصرين -->
                        <div class="row">
                            <!-- حقل اسم المتغير -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>اسم المتغير</label>
                                    <input type="text" class="form-control" name="variant_name" value="{{$variant->name}}" readonly>
                                </div>
                            </div>

                            <!-- حقل اسم العنصر -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>اسم العنصر</label>
                                    <input type="text" class="form-control" name="name" value="">
                                </div>
                            </div>
                        </div>

                        <!-- صف يحتوي على عنصرين -->
                        <div class="row">
                            <!-- حقل السعر -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>السعر <code>(اضبط 0 لجعله مجاني)</code></label>
                                    <input type="text" class="form-control" name="price" value="">
                                </div>
                            </div>

                            <!-- حقل الإعداد الافتراضي -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">هل هو افتراضي؟</label>
                                    <select id="inputState" class="form-control" name="is_default">
                                        <option value="">اختر</option>
                                        <option value="1">نعم</option>
                                        <option value="0">لا</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- صف يحتوي على عنصرين -->
                        <div class="row">
                            <!-- حقل الحالة -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">الحالة</label>
                                    <select id="inputState" class="form-control" name="status">
                                        <option value="1">مفعل</option>
                                        <option value="0">غير مفعل</option>
                                    </select>
                                </div>
                            </div>

                            <!-- حقل مخفي لحفظ معرف المتغير -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" class="form-control" name="variant_id" value="{{$variant->id}}">
                                </div>
                            </div>
                        </div>

                        <!-- صف يحتوي على عنصر واحد (زر الإنشاء) -->
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">إنشاء</button>
                            </div>
                        </div>

                        
                        <!-- حقل مخفي لحفظ معرف المنتج -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="product_id" value="{{$product->id}}">
                        </div>
                    </form>
                  </div>

                </div>
              </div>
            </div>

          </div>
        </section>

@endsection