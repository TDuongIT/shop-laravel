@extends('admin.layouts.master')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Thống kê</h1>
    </div>
    <div class="section-body">
        <form action="{{ route('admin.revenue.by-date') }}" method="GET">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Từ ngày:</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Đến ngày:</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Thống kê</button>
        </form>

        @if(isset($revenue))
        <div class="card mt-3">
            <div class="card-header">
                <h4>Thống kê chi tiết từ {{ $startDate }} đến {{ $endDate }}</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Số sản phẩm bán ra</th>
                            <th scope="col">Doanh thu</th>
                            <th scope="col">Lợi nhuận</th>
                            <th scope="col">Sản phẩm bán chạy nhất</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">{{ $totalProductsSold }}</th>
                            <td>{{ number_format($revenue, 0, 2) }} VND</td>
                            <td>{{ number_format($profit, 0, 2) }} VND</td>
                            <td>
                                @if ($bestSellingProduct)
                                    <a href="{{route('product-detail', $bestSellingProduct['id'])}}">{{ $bestSellingProduct['name'] }}</a>
                                @else
                                    Không có sản phẩm bán chạy
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
