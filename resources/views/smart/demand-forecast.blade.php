@extends('default')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Dự Đoán Nhu Cầu</h3>
                            <div class="nk-block-des text-soft">
                                <p>Dự báo nhu cầu nguyên liệu dựa trên dữ liệu lịch sử</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <div class="card card-bordered">
                        <div class="card-inner">
                            <div class="table-responsive">
                                <table class="table table-middle mb-0">
                                    <thead class="table-light table-head-sm">
                                        <tr>
                                            <th class="tb-col">Tên Nguyên Liệu</th>
                                            <th class="tb-col tb-col-end">Nhu Cầu Hiện Tại</th>
                                            <th class="tb-col tb-col-end">Dự Đoán Tháng Tiếp Theo</th>
                                            <th class="tb-col tb-col-end">Độ Chính Xác</th>
                                            <th class="tb-col tb-col-end">Trạng Thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($forecasts as $forecast)
                                        <tr>
                                            <td class="tb-col">
                                                <div class="media-group">
                                                    <div class="media-text">
                                                        <span class="title">{{ $forecast->Ten_NL }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-col tb-col-end">{{ number_format($forecast->nhu_cau_hien_tai, 0, ',', '.') }}</td>
                                            <td class="tb-col tb-col-end">
                                                <span class="text-primary">{{ number_format($forecast->du_doan, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="tb-col tb-col-end">{{ number_format($forecast->do_chinh_xac, 1) }}%</td>
                                            <td class="tb-col tb-col-end">
                                                @if($forecast->do_chinh_xac >= 80)
                                                    <span class="badge badge-success">Tốt</span>
                                                @elseif($forecast->do_chinh_xac >= 60)
                                                    <span class="badge badge-warning">Trung bình</span>
                                                @else
                                                    <span class="badge badge-danger">Kém</span>
                                                @endif
                                            </td>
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
</div>
@endsection