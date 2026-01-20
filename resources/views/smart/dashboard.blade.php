@extends('default')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Dashboard Thông Minh</h3>
                            <div class="nk-block-des text-soft">
                                <p>Phân tích thông minh và dự đoán cho kho của bạn</p>
                            </div>
                        </div>
                        <div class="nk-block-head-content">
                            <div class="toggle-wrap nk-block-tools-toggle">
                                <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                <div class="toggle-expand-content" data-content="pageMenu">
                                    <ul class="nk-block-tools g-3">
                                        <li>
                                            <form action="{{ route('smart.run-tasks') }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-primary">
                                                    <em class="icon ni ni-refresh"></em>
                                                    <span>Chạy Tác Vụ Thông Minh</span>
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <div class="row g-gs">
                        <!-- KPIs -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Doanh Thu Tháng Này</h6>
                                        </div>
                                    </div>
                                    <div class="card-amount">
                                        <span class="amount">{{ number_format($kpis['doanh_thu_thang_nay'], 0, ',', '.') }} VNĐ</span>
                                    </div>
                                    <div class="invest-data">
                                        <div class="invest-data-amount g-2">
                                            <div class="invest-data-history">
                                                <div class="title">So với tháng trước</div>
                                                <div class="amount">
                                                    @php
                                                        $growth = $kpis['doanh_thu_thang_truoc'] > 0 ?
                                                            (($kpis['doanh_thu_thang_nay'] - $kpis['doanh_thu_thang_truoc']) / $kpis['doanh_thu_thang_truoc']) * 100 : 0;
                                                    @endphp
                                                    <span class="{{ $growth >= 0 ? 'text-success' : 'text-danger' }}">
                                                        {{ $growth >= 0 ? '+' : '' }}{{ number_format($growth, 1) }}%
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Tỷ Lệ Quay Vòng Kho</h6>
                                        </div>
                                    </div>
                                    <div class="card-amount">
                                        <span class="amount">{{ number_format($kpis['ti_le_quay_vong_kho'], 2) }}</span>
                                    </div>
                                    <div class="invest-data">
                                        <div class="invest-data-amount g-2">
                                            <div class="invest-data-history">
                                                <div class="title">Lần/năm</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Tỷ Lệ Hết Hàng</h6>
                                        </div>
                                    </div>
                                    <div class="card-amount">
                                        <span class="amount">{{ number_format($kpis['ti_le_nguyen_lieu_het_hang'], 1) }}%</span>
                                    </div>
                                    <div class="invest-data">
                                        <div class="invest-data-amount g-2">
                                            <div class="invest-data-history">
                                                <div class="title">Nguyên liệu</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Thời Gian Lưu Kho</h6>
                                        </div>
                                    </div>
                                    <div class="card-amount">
                                        <span class="amount">{{ $kpis['thoi_gian_luu_kho_trung_binh'] }} ngày</span>
                                    </div>
                                    <div class="invest-data">
                                        <div class="invest-data-amount g-2">
                                            <div class="invest-data-history">
                                                <div class="title">Trung bình</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <!-- Smart Features Navigation -->
                <div class="nk-block">
                    <div class="row g-gs">
                        <div class="col-md-6 col-lg-4">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Cảnh Báo Thông Minh</h6>
                                        </div>
                                    </div>
                                    <div class="align-end flex-sm-wrap g-4 align-items-center">
                                        <div class="nk-sale-data">
                                            <span class="amount">{{ $alerts_count }} cảnh báo</span>
                                            <span class="sub-title">đang hoạt động</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('smart.alerts') }}" class="btn btn-primary btn-sm">Xem Chi Tiết</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Dự Đoán Nhu Cầu</h6>
                                        </div>
                                    </div>
                                    <div class="align-end flex-sm-wrap g-4 align-items-center">
                                        <div class="nk-sale-data">
                                            <span class="amount">{{ $forecasts_count }} nguyên liệu</span>
                                            <span class="sub-title">được dự báo</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('smart.forecast') }}" class="btn btn-primary btn-sm">Xem Dự Báo</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Phân Tích ABC</h6>
                                        </div>
                                    </div>
                                    <div class="align-end flex-sm-wrap g-4 align-items-center">
                                        <div class="nk-sale-data">
                                            <span class="amount">{{ $abc_count }} phân loại</span>
                                            <span class="sub-title">A, B, C</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('smart.abc') }}" class="btn btn-primary btn-sm">Xem Phân Tích</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Đặt Hàng Tự Động</h6>
                                        </div>
                                    </div>
                                    <div class="align-end flex-sm-wrap g-4 align-items-center">
                                        <div class="nk-sale-data">
                                            <span class="amount">{{ $auto_orders_count }} đề xuất</span>
                                            <span class="sub-title">đặt hàng</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('smart.auto-order') }}" class="btn btn-primary btn-sm">Xem Đề Xuất</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Phân Tích Nhà Cung Cấp</h6>
                                        </div>
                                    </div>
                                    <div class="align-end flex-sm-wrap g-4 align-items-center">
                                        <div class="nk-sale-data">
                                            <span class="amount">{{ $suppliers_count }} nhà cung cấp</span>
                                            <span class="sub-title">được phân tích</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('smart.supplier') }}" class="btn btn-primary btn-sm">Xem Phân Tích</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group align-start mb-2">
                                        <div class="card-title">
                                            <h6 class="title">Tối Ưu Vị Trí Lưu Trữ</h6>
                                        </div>
                                    </div>
                                    <div class="align-end flex-sm-wrap g-4 align-items-center">
                                        <div class="nk-sale-data">
                                            <span class="amount">{{ $storage_count }} vị trí</span>
                                            <span class="sub-title">được tối ưu</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('smart.storage') }}" class="btn btn-primary btn-sm">Xem Tối Ưu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Xu Hướng Doanh Thu 6 Tháng</h6>
                                    </div>
                                </div>
                                <div class="nk-ck">
                                    <canvas id="trendChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="card-title-group">
                                    <div class="card-title">
                                        <h6 class="title">Phân Tích ABC</h6>
                                    </div>
                                </div>
                                <div class="nk-ck">
                                    <canvas id="abcChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="card card-bordered">
                    <div class="card-inner">
                        <div class="card-title-group">
                            <div class="card-title">
                                <h6 class="title">Top Nguyên Liệu Theo Doanh Thu</h6>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-middle mb-0">
                                <thead class="table-light table-head-sm">
                                    <tr>
                                        <th class="tb-col">Nguyên Liệu</th>
                                        <th class="tb-col tb-col-end">Doanh Thu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kpis['doanh_thu_theo_nguyen_lieu'] as $item)
                                    <tr>
                                        <td class="tb-col">{{ $item->Ten_Nguyen_Lieu }}</td>
                                        <td class="tb-col tb-col-end">{{ number_format($item->doanh_thu, 0, ',', '.') }} VNĐ</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function(){
    // Trend Chart
    const trendData = @json($kpis['xu_huong_thang']);
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendData.map(item => item.thang),
            datasets: [{
                label: 'Doanh Thu',
                data: trendData.map(item => item.xuat),
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        }
    });

    // ABC Analysis Chart
    const abcData = @json($abcAnalysis);
    const abcCounts = {
        A: abcData.filter(item => item.loai === 'A').length,
        B: abcData.filter(item => item.loai === 'B').length,
        C: abcData.filter(item => item.loai === 'C').length
    };

    const abcCtx = document.getElementById('abcChart').getContext('2d');
    new Chart(abcCtx, {
        type: 'doughnut',
        data: {
            labels: ['Loại A', 'Loại B', 'Loại C'],
            datasets: [{
                data: [abcCounts.A, abcCounts.B, abcCounts.C],
                backgroundColor: ['#ff6384', '#36a2eb', '#cc65fe']
            }]
        }
    });
});
</script>
@endsection