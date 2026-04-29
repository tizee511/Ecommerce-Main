{{-- @extends('admin.layouts.master')

@section('content')
      <!-- Main Content -->
        <section class="section">
          <div class="section-header">
            <h1>Shipping Rule</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>All Shpping rules</h4>
                    <div class="card-header-action">
                        <a href="{{route('admin.shipping-rule.create')}}" class="btn btn-primary"><i class="fas fa-plus"></i> Create New</a>
                    </div>
                  </div>
                  <div class="card-body">
                    {{ $dataTable->table() }}
                  </div>

                </div>
              </div>
            </div>

          </div>
        </section>

@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}

    <script>
        $(document).ready(function(){
            $('body').on('click', '.change-status', function(){
                let isChecked = $(this).is(':checked');
                let id = $(this).data('id');

                $.ajax({
                    url: "{{route('admin.shipping-rule.change-status')}}",
                    method: 'PUT',
                    data: {
                        status: isChecked,
                        id: id
                    },
                    success: function(data){
                        toastr.success(data.message)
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
            <h1>قواعد الشحن</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>جميع قواعد الشحن</h4>
                  </div>
                  <div class="card-header">
                    <div class="card-header-action">
                      <a href="{{route('admin.shipping-rule.create')}}" class="btn btn-primary"><i class="fas fa-plus"></i> إنشاء جديد</a>
                  </div>
                  </div>
                  <div class="card-body">
                    {{ $dataTable->table() }}
                  </div>
                </div>
              </div>
            </div>

          </div>
        </section>

@endsection

@push('scripts')
     {{ $dataTable->scripts(attributes: ['type' => 'module']) }}


    <script>
        $(document).ready(function(){
            $('body').on('click', '.change-status', function(){
                let isChecked = $(this).is(':checked');
                let id = $(this).data('id');

                $.ajax({
                    url: "{{route('admin.shipping-rule.change-status')}}",
                    method: 'PUT',
                    data: {
                        status: isChecked,
                        id: id
                    },
                    success: function(data){
                        toastr.success(data.message)
                    },
                    error: function(xhr, status, error){
                        console.log(error);
                    }
                })

            })
        })
    </script>


{{-- <script>
  $.ajax({
    url: "{{ route('admin.shipping-rule.change-status') }}",
    method: 'PUT',
    data: {
        status: isChecked,
        id: id,
        _token: "{{ csrf_token() }}"  // إضافة الـ CSRF token
    },
    success: function(data){
        toastr.success(data.message);
    },
    error: function(xhr, status, error){
        console.log(xhr.responseJSON);  // عرض تفاصيل الخطأ
    }
});
</script> --}}
    
@endpush