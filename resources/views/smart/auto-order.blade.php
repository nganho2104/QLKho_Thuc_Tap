@extends('default')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Đặt Hàng Tự Động</h3>
                            <div class="nk-block-des text-soft">
                                <p>Đề xuất đặt hàng tự động dựa trên mức tồn kho và nhu cầu dự báo</p>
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
                                            <th class="tb-col tb-col-end">Tồn Kho Hiện Tại</th>
                                            <th class="tb-col tb-col-end">Mức Tối Thiểu</th>
                                            <th class="tb-col tb-col-end">Đề Xuất Đặt Hàng</th>
                                            <th class="tb-col tb-col-end">Nhà Cung Cấp Gợi Ý</th>
                                            <th class="tb-col tb-col-end">Trạng Thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                        <tr>
                                            <td class="tb-col">
                                                <div class="media-group">
                                                    <div class="media-text">
                                                        <span class="title">{{ $order->Ten_NL }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-col tb-col-end">{{ number_format($order->ton_kho_hien_tai, 0, ',', '.') }}</td>
                                            <td class="tb-col tb-col-end">{{ number_format($order->muc_toi_thieu, 0, ',', '.') }}</td>
                                            <td class="tb-col tb-col-end">
                                                <span class="text-primary">{{ number_format($order->de_xuat_dat_hang, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="tb-col tb-col-end">{{ $order->nha_cung_cap_goi_y }}</td>
                                            <td class="tb-col tb-col-end">
                                                @if($order->ton_kho_hien_tai <= $order->muc_toi_thieu)
                                                    <span class="badge badge-danger">Cần đặt hàng</span>
                                                @else
                                                    <span class="badge badge-success">Đủ hàng</span>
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