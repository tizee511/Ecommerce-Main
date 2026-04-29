{{-- @extends('admin.layouts.master')

@section('content')
      <!-- Main Content -->
        <section class="section">
          <div class="section-header">
            <h1>Blog Category</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Create Blog Category</h4>

                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.blog-category.store')}}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" value="">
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
            <h1>فئة المدونة</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>إنشاء فئة مدونة</h4>

                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.blog-category.store')}}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>الاسم</label>
                            <input type="text" class="form-control" name="name" value="">
                        </div>
                        <div class="form-group">
                            <label for="inputState">الحالة</label>
                            <select id="inputState" class="form-control" name="status">
                              <option value="1">نشط</option>
                              <option value="0">غير نشط</option>
                            </select>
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
