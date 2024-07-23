@php
    $address = json_decode($order->order_address);
    $shipping = json_decode($order->shpping_method);
    $coupon = json_decode($order->coupon);
@endphp
@extends('admin.layouts.master')

@section('content')
      <!-- Main Content -->
        <section class="section">
          <div class="section-header">
            <h1>Đơn hàng</h1>
          </div>

          <div class="section-body">
            <div class="invoice">
              <div class="invoice-print">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="invoice-title">
                      <h2></h2>
                      <div class="invoice-number">Đơn hàng #{{$order->invocie_id}}</div>
                      <img class="d-none qr_code" style="width:100px" src="{{asset('backend/assets/img/qrcode.jpg')}}" alt="">
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-md-6">
                        <address>
                          <strong>Thông tin khách hàng:</strong><br>
                            <b>Tên:</b> {{$address->name}}<br>
                            <b>Email: </b> {{$address->email}}<br>
                            <b>Số điện thoại:</b> {{$address->phone}}<br>
                            <b>Địa chỉ:</b> {{$address->note}},<br>
                            {{$address->ward}}, {{$address->district}}, {{$address->province}}
                        </address>
                      </div>
                      <div class="col-md-6 text-md-right">
                        <address>
                            <strong>Thông tin nhận hàng:</strong><br>
                              <b>Tên:</b> {{$address->name}}<br>
                              <b>Email: </b> {{$address->email}}<br>
                              <b>Số điện thoại:</b> {{$address->phone}}<br>
                              <b>Địa chỉ:</b> {{$address->note}},<br>
                              {{$address->ward}}, {{$address->district}}, {{$address->province}}
                        </address>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <address>
                          <strong>Thông tin thanh toán:</strong><br>
                          <b>Phương thức thanh toán:</b> {{$order->payment_method}}<br>
                          <b>Trạng thái: </b> {{$order->payment_status === 1 ? 'Đã thanh toán' : 'Chưa thanh toán'}}
                        </address>
                      </div>
                      <div class="col-md-6 text-md-right">
                        <address>
                          <strong>Ngày đặt hàng:</strong><br>
                          {{date('Y-m-d', strtotime($order->created_at))}}<br><br>
                        </address>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row mt-4">
                  <div class="col-md-12">
                    <div class="section-title">Chi tiết đơn hàng</div>
                    <div class="table-responsive">
                      <table class="table table-striped table-hover table-md">
                        <tr>
                          <th data-width="40">#</th>
                          <th>Sản phẩm</th>
                          <th class="text-center">Đơn giá</th>
                          <th class="text-center">Số lượng</th>
                          <th class="text-right">Thành tiền</th>
                        </tr>
                        @foreach ($order->orderProducts as $product)
                            <tr>
                            <td>{{++$loop->index}}</td>
                            @if (isset($product->product->slug))
                            <td><a target="_blank" href="{{route('product-detail', $product->product->slug)}}">{{$product->product_name}}</a></td>
                            @else
                                <td>{{$product->product_name}}</td>
                            @endif

                            <td class="text-center">{{number_format($product->price, 0, ',', '.')}} VNĐ</td>
                            <td class="text-center">{{$product->qty}}</td>
                            <td class="text-right">{{number_format(($product->price * $product->qty), 0, ',', '.')}} VNĐ</td>
                            </tr>
                        @endforeach

                      </table>
                    </div>
                    <div class="row mt-4">
                      <div class="col-lg-8">
                        <div class="col-md-4">
                            <div class="form-group payment_status">
                                <label for="">Trạng thái thanh toán</label>

                                <select name="" id="payment_status" class="form-control" data-id="{{$order->id}}">
                                    <option {{$order->payment_status === 0 ? 'selected': ''}} value="0">Chưa thanh toán</option>
                                    <option {{$order->payment_status === 1 ? 'selected': ''}} value="1">Đã thanh toán</option>
                                </select>
                            </div>

                            <div class="form-group order_status">
                                <label for="">Trạng thái đơn hàng</label>
                                <select name="order_status" id="order_status" data-id="{{$order->id}}" class="form-control">
                                    @foreach (config('order_status.order_status_admin') as $key => $orderStatus)
                                        <option {{$order->order_status === $key ? 'selected' : ''}} value="{{$key}}">{{$orderStatus['status']}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                      </div>
                      <div class="col-lg-4 text-right">
                        <div class="invoice-detail-item">
                          <div class="invoice-detail-name">Tổng tiền</div>
                          <div class="invoice-detail-value"> {{number_format($order->sub_total, 0, ',', '.')}} VNĐ</div>
                        </div>
                        <div class="invoice-detail-item">
                          <div class="invoice-detail-name">Phí vận chuyển (+)</div>
                          <div class="invoice-detail-value"> {{@number_format($shipping->cost, 0, ',', '.')}} VNĐ</div>
                        </div>
                        <div class="invoice-detail-item">
                            <div class="invoice-detail-name">Giảm giá (-)</div>
                            <div class="invoice-detail-value"> {{@number_format(($coupon->discount ? @$coupon->discount : 0), 0, ',', '.')}} VNĐ</div>
                          </div>
                        <hr class="mt-2 mb-2">
                        <div class="invoice-detail-item">
                          <div class="invoice-detail-name">Tổng tiền đơn hàng</div>
                          <div class="invoice-detail-value invoice-detail-value-lg"> {{number_format(($order->sub_total + (@$shipping->cost ?? 0) - (@$coupon->discount ?? 0)), 0, ',', '.')}} VNĐ</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <hr>
              <div class="text-md-right">
                <button class="btn btn-warning btn-icon icon-left print_invoice"><i class="fas fa-print"></i> In hóa đơn</button>
              </div>
            </div>
          </div>
        </section>

@endsection

@push('scripts')
    <script>
        $(document).ready(function(){

            $('#order_status').on('change', function(){
                let status = $(this).val();
                let id = $(this).data('id');

                $.ajax({
                    method: 'GET',
                    url: "{{route('admin.order.status')}}",
                    data: {status: status, id:id},
                    success: function(data){
                        if(data.status === 'success'){
                            toastr.success(data.message)
                        }
                    },
                    error: function(data){
                        console.log(data);
                    }
                })
            })

            $('#payment_status').on('change', function(){
                let status = $(this).val();
                let id = $(this).data('id');

                $.ajax({
                    method: 'GET',
                    url: "{{route('admin.payment.status')}}",
                    data: {status: status, id:id},
                    success: function(data){
                        if(data.status === 'success'){
                            toastr.success(data.message)
                        }
                    },
                    error: function(data){
                        console.log(data);
                    }
                })
            })

            $('.print_invoice').on('click', function(){
                let printBody = $('.invoice-print');
                let originalContents = $('body').html();

                $('body').html(printBody.html());
                $('.order_status').addClass('d-none');
                $('.payment_status').addClass('d-none');
                $('.qr_code').addClass('d-block');


                window.print();

                $('body').html(originalContents);

            })
        })
    </script>
@endpush
