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
                    <h4>Sửa quy định vận chuyển</h4>

                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.shipping-rule.update', $shipping->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Tên</label>
                            <input type="text" class="form-control" name="name" value="{{$shipping->name}}">
                        </div>

                        <div class="form-group">
                            <label for="inputState">Loại vận chuyển</label>
                            <select id="" class="form-control shipping-type" name="type">
                              <option {{$shipping->type === 'Vận chuyển thường' ? 'selected' : ''}} value="Vận chuyển thường">Vận chuyển thường</option>
                              <option {{$shipping->type === 'Miển phí vận chuyển' ? 'selected' : ''}} value="Miển phí vận chuyển">Miển phí vận chuyển</option>
                            </select>
                        </div>

                        <div class="form-group min_cost {{$shipping->type === 'Miển phí vận chuyển' ? '' : 'd-none'}}">
                            <label>Giá trị đơn hàng tối thiẻu</label>
                            <input type="text" class="form-control" name="min_cost" value="{{$shipping->min_cost}}">
                        </div>

                        <div class="form-group">
                            <label>Phí vận chuyển</label>
                            <input type="text" class="form-control" name="cost" value="{{$shipping->cost}}">
                        </div>


                        <div class="form-group">
                            <label for="inputState">Trạng thái</label>
                            <select id="inputState" class="form-control" name="status">
                              <option {{$shipping->status === 1 ? 'selected' : ''}} value="1">Hoạt động</option>
                              <option {{$shipping->status === 0 ? 'selected' : ''}} value="0">Không hoạt động</option>
                            </select>
                        </div>
                        <button type="submmit" class="btn btn-primary">Lưu thay đổi</button>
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
