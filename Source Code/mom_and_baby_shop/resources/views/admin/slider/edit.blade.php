@extends('admin.layouts.master')

@section('content')
      <!-- Main Content -->
        <section class="section">
          <div class="section-header">
            <h1>Slider</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="#">Components</a></div>
              <div class="breadcrumb-item">Table</div>
            </div>
          </div>

          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Sửa slider</h4>

                  </div>
                  <div class="card-body">
                    <form action="{{route('admin.slider.update', $slider->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label></label>
                            <img width="200" src="{{asset($slider->banner)}}" alt="">
                        </div>
                        <div class="form-group">
                            <label>Banner</label>
                            <input type="file" class="form-control" name="banner">
                        </div>
                        <div class="form-group">
                            <label>Kiểu</label>
                            <input type="text" class="form-control" name="type" value="{{$slider->type}}">
                        </div>

                        <div class="form-group">
                            <label>Tiêu đề</label>
                            <input type="text" class="form-control" name="title" value="{{$slider->title}}"> 
                        </div>

                        <div class="form-group">
                            <label>Giá khởi điểm</label>
                            <input type="text" class="form-control" name="starting_price" value="{{$slider->starting_price}}">
                        </div>

                        <div class="form-group">
                            <label>Url</label>
                            <input type="text" class="form-control" name="btn_url" value="{{$slider->btn_url}}">
                        </div>

                        <div class="form-group">
                            <label>Thứ tự hiển thị</label>
                            <input type="text" class="form-control" name="serial" value="{{$slider->serial}}">
                        </div>
                        <div class="form-group">
                            <label for="inputState">Trạng thái</label>
                            <select id="inputState" class="form-control" name="status">
                              <option {{$slider->status == 1 ? 'selected': ''}} value="1">Hoạt động</option>
                              <option {{$slider->status == 0 ? 'selected': ''}} value="0">Không hoạt động</option>
                            </select>
                          </div>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </form>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </section>
@endsection