@extends('default')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Phân Tích ABC</h3>
                            <div class="nk-block-des text-soft">
                                <p>Phân loại nguyên liệu theo giá trị (A: Quan trọng nhất, B: Trung bình, C: Ít quan trọng)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nk-block">
                    <div class="row g-gs">
                        <div class="col-lg-4">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group">
                                        <div class="card-title">
                                            <h6 class="title">Tỷ Lệ Phân Loại</h6>
                                        </div>
                                    </div>
                                    <div class="nk-ck">
                                        <canvas id="abcChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="card-title-group">
                                        <div class="card-title">
                                            <h6 class="title">Chi Tiết Phân Loại ABC</h6>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-middle mb-0">
                                            <thead class="table-light table-head-sm">
                                                <tr>
                                                    <th class="tb-col">Nguyên Liệu</th>
                                                    <th class="tb-col tb-col-end">Giá Trị</th>
                                                    <th class="tb-col tb-col-end">Tỷ Lệ</th>
                                                    <th class="tb-col tb-col-end">Tích Lũy</th>
                                                    <th class="tb-col tb-col-end">Loại</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($analysis as $item)
                                                <tr>
                                                    <td class="tb-col">{{ $item['ten'] }}</td>
                                                    <td class="tb-col tb-col-end">{{ number_format($item['gia_tri'], 0, ',', '.') }} VNĐ</td>
                                                    <td class="tb-col tb-col-end">{{ $item['phan_tram'] }}%</td>
                                                    <td class="tb-col tb-col-end">{{ $item['phan_tram_tich_luy'] }}%</td>
                                                    <td class="tb-col tb-col-end">
                                                        <span class="badge
                                                            @if($item['loai'] == 'A') bg-success
                                                            @elseif($item['loai'] == 'B') bg-warning
                                                            @else bg-secondary
                                                            @endif">
                                                            {{ $item['loai'] }}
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
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function(){
    const abcData = @json($analysis);
    const abcCounts = {
        A: abcData.filter(item => item.loai === 'A').length,
        B: abcData.filter(item => item.loai === 'B').length,
        C: abcData.filter(item => item.loai === 'C').length
    };

    const abcCtx = document.getElementById('abcChart').getContext('2d');
    new Chart(abcCtx, {
        type: 'doughnut',
        data: {
            labels: ['Loại A (80%)', 'Loại B (15%)', 'Loại C (5%)'],
            datasets: [{
                data: [abcCounts.A, abcCounts.B, abcCounts.C],
                backgroundColor: ['#28a745', '#ffc107', '#6c757d']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
});
</script>
@endsection