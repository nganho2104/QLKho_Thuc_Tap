@extends('default')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Phân Tích Nhà Cung Cấp</h3>
                            <div class="nk-block-des text-soft">
                                <p>Đánh giá hiệu suất và đóng góp của các nhà cung cấp</p>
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
                                            <th class="tb-col">Tên Nhà Cung Cấp</th>
                                            <th class="tb-col tb-col-end">Số Đơn Hàng</th>
                                            <th class="tb-col tb-col-end">Tổng Số Lượng</th>
                                            <th class="tb-col tb-col-end">Giá Trung Bình</th>
                                            <th class="tb-col tb-col-end">Tổng Giá Trị</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($suppliers as $supplier)
                                        <tr>
                                            <td class="tb-col">
                                                <div class="media-group">
                                                    <div class="media-text">
                                                        <span class="title">{{ $supplier->Ten_NCC }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-col tb-col-end">{{ $supplier->so_don_hang }}</td>
                                            <td class="tb-col tb-col-end">{{ number_format($supplier->tong_so_luong, 0, ',', '.') }}</td>
                                            <td class="tb-col tb-col-end">{{ number_format($supplier->gia_trung_binh, 0, ',', '.') }} VNĐ</td>
                                            <td class="tb-col tb-col-end">
                                                <span class="text-success">{{ number_format($supplier->tong_gia_tri, 0, ',', '.') }} VNĐ</span>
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