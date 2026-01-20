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
                                <p>Dự đoán nhu cầu nguyên liệu dựa trên dữ liệu lịch sử</p>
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
                                            <th class="tb-col">Nguyên Liệu</th>
                                            <th class="tb-col tb-col-end">Dự Đoán Tháng Sau</th>
                                            <th class="tb-col tb-col-end">Trung Bình Lịch Sử</th>
                                            <th class="tb-col tb-col-end">Độ Tin Cậy</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($forecasts as $forecast)
                                        <tr>
                                            <td class="tb-col">{{ $forecast['nguyen_lieu']->Ten_Nguyen_Lieu }}</td>
                                            <td class="tb-col tb-col-end">{{ number_format($forecast['du_doan_thang_sau'], 1) }}</td>
                                            <td class="tb-col tb-col-end">{{ number_format($forecast['trung_binh_lich_su'], 1) }}</td>
                                            <td class="tb-col tb-col-end">
                                                <span class="badge {{ $forecast['do_tin_cay'] == 'Cao' ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $forecast['do_tin_cay'] }}
                                                </span>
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