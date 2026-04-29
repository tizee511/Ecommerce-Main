{{-- @extends('admin.layouts.master')

@section('content')
      <!-- Main Content -->
        <section class="section">
          <div class="section-header">
            <h1>Product Variant</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Create Variant</h4>

                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.products-variant.store')}}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" value="">
                        </div>
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="product" value="{{request()->product}}">
                        </div>
                        <div class="form-group">
                            <label for="inputState">Status</label>
                            <select id="inputState" class="form-control" name="status">
                              <option value="1">Active</option>
                              <option value="0">Inactive</option>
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

@endsection --}}





@extends('admin.layouts.master')

@section('content')
      <!-- المحتوى الرئيسي -->
        <section class="section">
          <div class="section-header">
            <h1>متغيرات المنتج</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>إنشاء متغير جديد</h4>
                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.products-variant.store')}}" method="POST">
                        @csrf

                        <!-- حقل اسم المتغير -->
                        <div class="form-group">
                            <label>الاسم</label>
                            <input type="text" class="form-control" name="name" value="">
                        </div>

                        <!-- حقل مخفي لحفظ معرف المنتج -->
                        <div class="form-group">
                            <input type="hidden" class="form-control" name="product" value="{{request()->product}}">
                        </div>

                        <!-- حقل حالة المتغير -->
                        <div class="form-group">
                            <label for="inputState">الحالة</label>
                            <select id="inputState" class="form-control" name="status">
                              <option value="1">مفعل</option>
                              <option value="0">غير مفعل</option>
                            </select>
                        </div>

                        <!-- زر إنشاء المتغير -->
                        <button type="submit" class="btn btn-primary">إنشاء</button>
                    </form>
                  </div>

                </div>
              </div>
            </div>

          </div>
        </section>

@endsection