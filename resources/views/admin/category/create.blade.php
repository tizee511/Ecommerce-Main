@extends('admin.layouts.master')

@section('content')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>الاقسام</h1>
        </div>

        <div class="section-body">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>انشاء قسم</h4>

                        </div>
                        <div class="card-body">

                            <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>الاسم</label>
                                        <input type="text" class="form-control" name="name" value="">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="inputState">Status</label>
                                        <select id="inputState" class="form-control" name="status">
                                            <option value="1">مفعل</option>
                                            <option value="0">غير مفعل</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>الايقونة</label>
                                        <div>
                                            <button class="btn btn-primary btn-block" data-icon=""
                                                data-selected-class="btn-danger" data-unselected-class="btn-info"
                                                role="iconpicker" name="icon"></button>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="image">الصورة </label>
                                        <input type="file" class="form-control" id="image" name="image">
                                    </div>
                                </div>



                                <button type="submit" class="btn btn-primary">انشاء</button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
