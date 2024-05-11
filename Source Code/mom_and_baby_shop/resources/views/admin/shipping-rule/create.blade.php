@extends('admin.layouts.master')

@section('content')
      <!-- Main Content -->
        <section class="section">
          <div class="section-header">
            <h1>Phí vận chuyển</h1>
          </div>

          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Thêm mới</h4>

                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.shipping-rule.store')}}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Tên</label>
                            <input type="text" class="form-control" name="name" value="">
                        </div>

                        <div class="form-group">
                            <label for="inputState">Loại vận chuyển</label>
                            <select id="" class="form-control shipping-type" name="type">
                              <option value="Vẫn chuyển thường">Vận chuyển thường</option>
                              <option value="Miển phí vận chuyển">Miển phí vận chuyển</option>
                            </select>
                        </div>

                        <div class="form-group min_cost d-none">
                            <label>Giá trị đơn hàng tối thiẻu</label>
                            <input type="text" class="form-control" name="min_cost" value="">
                        </div>

                        
                        <div class="form-group">
                            <label>Phí</label>
                            <input type="text" class="form-control" name="cost" value="">
                        </div>


                        <div class="form-group">
                            <label for="inputState">Trạng thái</label>
                            <select id="inputState" class="form-control" name="status">
                              <option value="1">Hoạt động</option>
                              <option value="0">Khôn hoạt động</option>
                            </select>
                        </div>
                        <button type="submmit" class="btn btn-primary">Thêm</button>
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
        $('body').on('change', '.shipping-type', function(){
            let value = $(this).val();

            if(value != 'Miển phí vận chuyển'){
                $('.min_cost').addClass('d-none')
            }else {
                $('.min_cost').removeClass('d-none')
            }
        })
    })
</script>
@endpush
