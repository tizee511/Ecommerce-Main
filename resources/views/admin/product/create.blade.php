



@extends('admin.layouts.master')

@section('content')
      <!-- المحتوى الرئيسي -->
        <section class="section">
          <div class="section-header">
            <h1>المنتجات</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>إنشاء منتج جديد</h4>
                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.products.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- الصورة (صف منفرد) -->
                        <div class="form-group">
                            <label>الصورة</label>
                            <input type="file" class="form-control" name="image">
                        </div>

                        <!-- اسم المنتج والرمز التعريفي (SKU) -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>اسم المنتج</label>
                                    <input type="text" class="form-control" name="name" value="{{old('name')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>الرمز التعريفي (SKU)</label>
                                    <input type="text" class="form-control" name="sku" value="{{old('sku')}}">
                                </div>
                            </div>
                        </div>

                        <!-- الفئة الرئيسية والفئة الفرعية -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">الفئة الرئيسية</label>
                                    <select id="inputState" class="form-control main-category" name="category">
                                      <option value="">اختر</option>
                                      @foreach ($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                      @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">الفئة الفرعية</label>
                                    <select id="inputState" class="form-control sub-category" name="sub_category_id">
                                        <option value="">اختر</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- العلامة التجارية والكمية المتاحة -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">العلامة التجارية</label>
                                    <select id="inputState" class="form-control" name="brand">
                                        <option value="">اختر من القائمة </option>
                                        @foreach ($brands as $brand)
                                            <option value="{{$brand->id}}">{{$brand->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>الكمية المتاحة</label>
                                    <input type="number" min="0" class="form-control" name="qty" value="{{old('qty')}}">
                                </div>
                            </div>
                        </div>

                        <!-- السعر وسعر العرض -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>السعر</label>
                                    <input type="text" class="form-control" name="price" value="{{old('price')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>سعر العرض</label>
                                    <input type="text" class="form-control" name="offer_price" value="{{old('offer_price')}}">
                                </div>
                            </div>
                        </div>

                        <!-- تاريخ بداية العرض وتاريخ نهاية العرض -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>تاريخ بداية العرض</label>
                                    <input type="date" class="form-control" name="offer_start_date" value="{{old('offer_start_date')}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>تاريخ نهاية العرض</label>
                                    <input type="date" class="form-control" name="offer_end_date" value="{{old('offer_end_date')}}">
                                </div>
                            </div>
                        </div>

                        <!-- نوع المنتج والحالة -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">نوع المنتج</label>
                                    <select id="inputState" class="form-control" name="product_type">
                                        <option value="">اختر من القائمة </option>
                                        <option value="new_arrival">وصل حديثًا</option>
                                        <option value="featured_product">منتج مميز</option>
                                        <option value="top_product">أفضل منتج</option>
                                        <option value="best_product">المنتج الأفضل</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">الحالة</label>
                                    <select id="inputState" class="form-control" name="status">
                                      <option value="1">مفعل</option>
                                      <option value="0">غير مفعل</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- وصف مختصر (صف منفرد) -->
                        <div class="form-group">
                            <label>وصف مختصر</label>
                            <textarea name="short_description" class="form-control">{{old('short_description')}}</textarea>
                        </div>

                        <!-- وصف طويل (صف منفرد) -->
                        <div class="form-group">
                            <label>وصف طويل</label>
                            <textarea name="long_description" class="form-control summernote">{{old('long_description')}}</textarea>
                        </div>

                        <!-- عنوان SEO -->
                        <div class="form-group">
                            <label>عنوان SEO</label>
                            <input type="text" class="form-control" name="seo_title" value="{{old('seo_title')}}">
                        </div>

                        <button type="submit" class="btn btn-primary">إنشاء</button>
                    </form>
                  </div>

                </div>
              </div>
            </div>

          </div>
        </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $('body').on('change', '.main-category', function(e){
                let id = $(this).val();
                $.ajax({
                    method: 'GET',
                    url: "{{route('admin.product.get-subcategories')}}",
                    data: {
                        id:id
                    },
                    success: function(data){
                        $('.sub-category').html('<option value="">اختر</option>')

                        $.each(data, function(i, item){
                            $('.sub-category').append(`<option value="${item.id}">${item.name}</option>`)
                        })
                    },
                    error: function(xhr, status, error){
                        console.log(error);
                    }
                })
            })
        })
    </script>
@endpush
