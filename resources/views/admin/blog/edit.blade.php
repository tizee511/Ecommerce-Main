@extends('admin.layouts.master')

@section('content')
      <!-- المحتوى الرئيسي -->
        <section class="section">
          <div class="section-header">
            <h1>المدونة</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>إنشاء تدوينة</h4>
                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.blog.update', $blog->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <img src="{{asset($blog->image)}}" width="200px" alt="">
                            <br>
                            <label>الصورة</label>
                            <input type="file" class="form-control" name="image">
                        </div>

                        <div class="form-group">
                            <label>العنوان</label>
                            <input type="text" class="form-control" name="title" value="{{$blog->title}}">
                        </div>

                        <div class="form-group">
                            <label for="inputState">الفئة</label>
                            <select id="inputState" class="form-control main-category" name="category">
                                <option value="">اختر</option>
                                @foreach ($categories as $category)
                                <option {{$category->id == $blog->category_id ? 'selected' : ''}} value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>الوصف</label>
                            <textarea name="description" class="form-control summernote">{!!$blog->description!!}</textarea>
                        </div>

                        <div class="form-group">
                            <label>عنوان تحسين محركات البحث (SEO)</label>
                            <input type="text" class="form-control" name="seo_title" value="{{$blog->seo_title}}">
                        </div>

                        <div class="form-group">
                            <label>وصف تحسين محركات البحث (SEO)</label>
                            <textarea name="seo_description" class="form-control">{!!$blog->seo_description!!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="inputState">الحالة</label>
                            <select id="inputState" class="form-control" name="status">
                              <option {{$blog->status == 1 ? 'selected' : ''}} value="1">نشط</option>
                              <option {{$blog->status == 0 ? 'selected' : ''}} value="0">غير نشط</option>
                            </select>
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

    </script>
@endpush
