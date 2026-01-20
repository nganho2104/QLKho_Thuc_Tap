@extends('default')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Tối Ưu Vị Trí Lưu Trữ</h3>
                            <div class="nk-block-des text-soft">
                                <p>Đề xuất vị trí lưu trữ tối ưu cho các nguyên liệu</p>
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
                                            <th class="tb-col tb-col-end">Tần Suất Xuất</th>
                                            <th class="tb-col tb-col-end">Vị Trí Hiện Tại</th>
                                            <th class="tb-col tb-col-end">Vị Trí Đề Xuất</th>
                                            <th class="tb-col tb-col-end">Lợi Ích</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($optimizations as $opt)
                                        <tr>
                                            <td class="tb-col">
                                                <div class="media-group">
                                                    <div class="media-text">
                                                        <span class="title">{{ $opt->Ten_NL }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-col tb-col-end">{{ number_format($opt->tan_suat_xuat, 0, ',', '.') }}</td>
                                            <td class="tb-col tb-col-end">{{ $opt->vi_tri_hien_tai ?: 'Chưa xác định' }}</td>
                                            <td class="tb-col tb-col-end">
                                                <span class="text-primary">{{ $opt->vi_tri_de_xuat }}</span>
                                            </td>
                                            <td class="tb-col tb-col-end">
                                                @if($opt->loi_ich == 'Cao')
                                                    <span class="badge badge-success">Cao</span>
                                                @elseif($opt->loi_ich == 'Trung bình')
                                                    <span class="badge badge-warning">Trung bình</span>
                                                @else
                                                    <span class="badge badge-secondary">Thấp</span>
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