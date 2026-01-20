@extends('default')

@section('content')
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Cảnh Báo Thông Minh</h3>
                            <div class="nk-block-des text-soft">
                                <p>Các cảnh báo tự động từ hệ thống kho thông minh</p>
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
                                            <th class="tb-col">Loại Cảnh Báo</th>
                                            <th class="tb-col">Nội Dung</th>
                                            <th class="tb-col tb-col-end">Thời Gian</th>
                                            <th class="tb-col tb-col-end">Trạng Thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($alerts as $alert)
                                        <tr>
                                            <td class="tb-col">
                                                <div class="media-group">
                                                    <div class="media-text">
                                                        <span class="title">{{ $alert->loai_canh_bao }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-col">{{ $alert->noi_dung }}</td>
                                            <td class="tb-col tb-col-end">{{ $alert->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="tb-col tb-col-end">
                                                @if($alert->da_doc)
                                                    <span class="badge badge-success">Đã đọc</span>
                                                @else
                                                    <span class="badge badge-danger">Chưa đọc</span>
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