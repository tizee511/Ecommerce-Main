{{-- @extends('admin.layouts.master')

@section('content')
      <!-- Main Content -->
        <section class="section">
          <div class="section-header">
            <h1>Product</h1>

          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Update Product</h4>
                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.products.update', $product->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Preview</label>
                            <br>
                            <img src="{{asset($product->thumb_image)}}" style="width:200px" alt="">
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" class="form-control" name="image">
                        </div>

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" value="{{$product->name}}">
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="inputState">Category</label>
                                    <select id="inputState" class="form-control main-category" name="category">
                                      <option value="">Select</option>
                                      @foreach ($categories as $category)
                                        <option {{$category->id == $product->category_id ? 'selected' : ''}} value="{{$category->id}}">{{$category->name}}</option>
                                      @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="inputState">Sub Category</label>
                                    <select id="inputState" class="form-control sub-category" name="sub_category">
                                        <option value="">Select</option>
                                        @foreach ($subCategories as $subCategory)
                                            <option {{$subCategory->id == $product->sub_category_id ? 'selected' : ''}} value="{{$subCategory->id}}">{{$subCategory->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="inputState">Child Category</label>
                                    <select id="inputState" class="form-control child-category" name="child_category">
                                        <option value="">Select</option>
                                        @foreach ($childCategories as $childCategory)
                                            <option {{$childCategory->id == $product->child_category_id ? 'selected' : ''}} value="{{$childCategory->id}}">{{$childCategory->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="inputState">Brand</label>
                            <select id="inputState" class="form-control" name="brand">
                                <option value="">Select</option>
                                @foreach ($brands as $brand)
                                    <option {{$brand->id == $product->brand_id ? 'selected' : ''}} value="{{$brand->id}}">{{$brand->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>SKU</label>
                            <input type="text" class="form-control" name="sku" value="{{$product->sku}}">
                        </div>

                        <div class="form-group">
                            <label>Price</label>
                            <input type="text" class="form-control" name="price" value="{{$product->price}}">
                        </div>

                        <div class="form-group">
                            <label>Offer Price</label>
                            <input type="text" class="form-control" name="offer_price" value="{{$product->offer_price}}">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Offer Start Date</label>
                                    <input type="text" class="form-control datepicker" name="offer_start_date" value="{{$product->offer_start_date}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Offer End Date</label>
                                    <input type="text" class="form-control datepicker" name="offer_end_date" value="{{$product->offer_end_date}}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Stock Quantity</label>
                            <input type="number" min="0" class="form-control" name="qty" value="{{$product->qty}}">
                        </div>

                        <div class="form-group">
                            <label>Video Link</label>
                            <input type="text" class="form-control" name="video_link" value="{{$product->video_link}}">
                        </div>


                        <div class="form-group">
                            <label>Short Description</label>
                            <textarea name="short_description" class="form-control">{!! $product->short_description !!}</textarea>
                        </div>


                        <div class="form-group">
                            <label>Long Description</label>
                            <textarea name="long_description" class="form-control summernote">{!! $product->long_description !!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="inputState">Product Type</label>
                            <select id="inputState" class="form-control" name="product_type">
                                <option value="">Select</option>
                                <option {{$product->product_type == 'new_arrival' ? 'selected' : ''}} value="new_arrival">New Arrival</option>
                                <option {{$product->product_type == 'featured_product' ? 'selected' : ''}} value="featured_product">Featured</option>
                                <option {{$product->product_type == 'top_product' ? 'selected' : ''}} value="top_product">Top Product</option>
                                <option {{$product->product_type == 'best_product' ? 'selected' : ''}} value="best_product">Best Product</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Seo Title</label>
                            <input type="text" class="form-control" name="seo_title" value="{{$product->seo_title}}">
                        </div>

                        <div class="form-group">
                            <label>Seo Description</label>
                            <textarea name="seo_description" class="form-control">{!!$product->seo_description!!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="inputState">Status</label>
                            <select id="inputState" class="form-control" name="status">
                              <option {{$product->status == 1 ? 'selected' : ''}} value="1">Active</option>
                              <option {{$product->status == 0 ? 'selected' : ''}} value="0">Inactive</option>
                            </select>
                        </div>
                        <button type="submmit" class="btn btn-primary">Create</button>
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

                $('.child-category').html('<option value="">Select</option>')

                let id = $(this).val();
                $.ajax({
                    method: 'GET',
                    url: "{{route('admin.product.get-subcategories')}}",
                    data: {
                        id:id
                    },
                    success: function(data){
                        $('.sub-category').html('<option value="">Select</option>')

                        $.each(data, function(i, item){
                            $('.sub-category').append(`<option value="${item.id}">${item.name}</option>`)
                        })
                    },
                    error: function(xhr, status, error){
                        console.log(error);
                    }
                })
            })


            /** get child categories **/
            $('body').on('change', '.sub-category', function(e){
                let id = $(this).val();
                $.ajax({
                    method: 'GET',
                    url: "{{route('admin.product.get-child-categories')}}",
                    data: {
                        id:id
                    },
                    success: function(data){
                        $('.child-category').html('<option value="">Select</option>')

                        $.each(data, function(i, item){
                            $('.child-category').append(`<option value="${item.id}">${item.name}</option>`)
                        })
                    },
                    error: function(xhr, status, error){
                        console.log(error);
                    }
                })
            })
        })
    </script>
@endpush --}}




@extends('admin.layouts.master')

@section('content')
      <!-- المحتوى الرئيسي -->
        <section class="section">
          <div class="section-header">
            <h1>تعديل المنتج</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>تعديل المنتج: {{ $product->name }}</h4>
                  </div>
                  <div class="card-body">
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- الصورة (صف منفرد) -->
                        <div class="form-group">
                            <label>الصورة</label>
                            <input type="file" class="form-control" name="image">
                            @if($product->thumb_image)
                                <img src="{{ asset($product->thumb_image) }}" alt="صورة المنتج" width="100" class="mt-2">
                            @endif
                        </div>

                        <!-- اسم المنتج والرمز التعريفي (SKU) -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>اسم المنتج</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $product->name) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>الرمز التعريفي (SKU)</label>
                                    <input type="text" class="form-control" name="sku" value="{{ old('sku', $product->sku) }}">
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
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                      @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">الفئة الفرعية</label>
                                    <select id="inputState" class="form-control sub-category" name="sub_category_id">
                                        <option value="">اختر</option>
                                        @foreach ($subCategories as $subCategory)
                                            <option value="{{ $subCategory->id }}" {{ $product->sub_category_id == $subCategory->id ? 'selected' : '' }}>
                                                {{ $subCategory->name }}
                                            </option>
                                        @endforeach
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
                                        <option value="">اختر من القائمة</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>الكمية المتاحة</label>
                                    <input type="number" min="0" class="form-control" name="qty" value="{{ old('qty', $product->qty) }}">
                                </div>
                            </div>
                        </div>

                        <!-- السعر وسعر العرض -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>السعر</label>
                                    <input type="text" class="form-control" name="price" value="{{ old('price', $product->price) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>سعر العرض</label>
                                    <input type="text" class="form-control" name="offer_price" value="{{ old('offer_price', $product->offer_price) }}">
                                </div>
                            </div>
                        </div>

                        <!-- تاريخ بداية العرض وتاريخ نهاية العرض -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>تاريخ بداية العرض</label>
                                    <input type="date" class="form-control" name="offer_start_date" value="{{ old('offer_start_date', $product->offer_start_date) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>تاريخ نهاية العرض</label>
                                    <input type="date" class="form-control" name="offer_end_date" value="{{ old('offer_end_date', $product->offer_end_date) }}">
                                </div>
                            </div>
                        </div>

                        <!-- نوع المنتج والحالة -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">نوع المنتج</label>
                                    <select id="inputState" class="form-control" name="product_type">
                                        <option value="">اختر من القائمة</option>
                                        <option value="new_arrival" {{ $product->product_type == 'new_arrival' ? 'selected' : '' }}>وصل حديثًا</option>
                                        <option value="featured_product" {{ $product->product_type == 'featured_product' ? 'selected' : '' }}>منتج مميز</option>
                                        <option value="top_product" {{ $product->product_type == 'top_product' ? 'selected' : '' }}>أفضل منتج</option>
                                        <option value="best_product" {{ $product->product_type == 'best_product' ? 'selected' : '' }}>المنتج الأفضل</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inputState">الحالة</label>
                                    <select id="inputState" class="form-control" name="status">
                                      <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>مفعل</option>
                                      <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>غير مفعل</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- وصف مختصر (صف منفرد) -->
                        <div class="form-group">
                            <label>وصف مختصر</label>
                            <textarea name="short_description" class="form-control">{{ old('short_description', $product->short_description) }}</textarea>
                        </div>

                        <!-- وصف طويل (صف منفرد) -->
                        <div class="form-group">
                            <label>وصف طويل</label>
                            <textarea name="long_description" class="form-control summernote">{{ old('long_description', $product->long_description) }}</textarea>
                        </div>

                        <!-- عنوان SEO -->
                        <div class="form-group">
                            <label>عنوان SEO</label>
                            <input type="text" class="form-control" name="seo_title" value="{{ old('seo_title', $product->seo_title) }}">
                        </div>

                        <button type="submit" class="btn btn-primary">تحديث</button>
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
                    url: "{{ route('admin.product.get-subcategories') }}",
                    data: {
                        id: id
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