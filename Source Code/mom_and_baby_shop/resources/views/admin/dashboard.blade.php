@extends('admin.layouts.master')

@section('content')
    <section class="section">
        <div class="section-header">
        <h1>Quản trị</h1>
        </div>
        <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="far fa-user"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                <h4>Sản phẩm</h4>
                </div>
                <div class="card-body">
                    {{$productQty}}
                </div>
            </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
            <div class="card-icon bg-danger">
                <i class="far fa-newspaper"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                <h4>Bài viết</h4>
                </div>
                <div class="card-body">
                    {{$blogQty}}
                </div>
            </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="far fa-file"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                <h4>Đơn hàng</h4>
                </div>
                <div class="card-body">
                    {{$orderQty}}
                </div>
            </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="fas fa-circle"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                <h4>Người dùng</h4>
                </div>
                <div class="card-body">
                    {{$userQty}}
                </div>
            </div>
            </div>
        </div>                  
        </div>
    </section>
@endsection