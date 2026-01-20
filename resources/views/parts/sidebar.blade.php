<div class="nk-sidebar nk-sidebar-fixed is-theme" id="sidebar">
    <div class="nk-sidebar-element nk-sidebar-head">
        <div class="nk-sidebar-brand">
            <a href="{{ route('dashboard') }}" class="logo-link">
                <div class="logo-wrap">
                    <img class="logo-svg" src="{{ asset('assets/images/ecddca.png') }}" alt="">
                </div>
            </a>
            <div class="nk-compact-toggle me-n1"><button class="btn btn-md btn-icon text-light btn-no-hover compact-toggle"><em class="icon off ni ni-chevrons-left"></em><em class="icon on ni ni-chevrons-right"></em></button>
            </div>
            <div class="nk-sidebar-toggle me-n1"><button class="btn btn-md btn-icon text-light btn-no-hover sidebar-toggle"><em class="icon ni ni-arrow-left"></em></button></div>
        </div>
    </div>
    <div class="nk-sidebar-element nk-sidebar-body">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">
                    <li class="{{ request()->is('/') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="nk-menu-link">
                            <span class="nk-menu-icon">
                                <em class="icon ni ni-home"></em>
                            </span>
                            <span class="nk-menu-text">Trang chủ</span>
                        </a>
                    </li>
                    @auth
                        <li class="{{ request()->is('nguyen-lieu*') ? 'active' : '' }}">
                            <a href="{{ route('nguyen-lieu.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-package"></em>
                                </span><span class="nk-menu-text">Quản lý nguyên liêu</span>
                            </a>
                        </li>

                        <li class="{{ request()->is('loai-nguyen-lieu*') ? 'active' : '' }}">
                            <a href="{{ route('loai-nguyen-lieu.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-layers"></em>
                                </span>
                                <span class="nk-menu-text">Quản lý loại nguyên liệu</span>
                            </a>
                        </li>

                        <li class="{{ request()->is('nha-cung-cap*') ? 'active' : '' }}">
                            <a href="{{ route('nha-cung-cap.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-building"></em>
                                </span>
                                <span class="nk-menu-text">Quản lý nhà cung cấp</span>
                            </a>
                        </li>

                        <li class="{{ request()->is('co-so*') ? 'active' : '' }}">
                            <a href="{{ route('co-so.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-building"></em>
                                </span>
                                <span class="nk-menu-text">Quản lý cơ sở</span>
                            </a>
                        </li>

                        <li class="{{ request()->is('nhap-kho*') ? 'active' : '' }}">
                            <a href="{{ route('nhap-kho.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-archive"></em>
                                </span>
                                <span class="nk-menu-text">Quản lý nhập kho</span>
                            </a>
                        </li>

                        <li class="{{ request()->is('xuat-kho*') ? 'active' : '' }}">
                            <a href="{{ route('xuat-kho.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-unarchive"></em>
                                </span>
                                <span class="nk-menu-text">Quản lý xuất kho</span>
                            </a>
                        </li>

                        <li class="{{ request()->is('thong-ke*') ? 'active' : '' }}">
                            <a href="{{ route('thong-ke.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-todo"></em>
                                </span>
                                <span class="nk-menu-text">Thống kê</span>
                            </a>
                        </li>

                        <li class="{{ request()->is('canh-bao*') ? 'active' : '' }}">
                            <a href="{{ route('canh-bao.index') }}" class="nk-menu-link">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-bell"></em>
                                </span>
                                <span class="nk-menu-text">Cảnh báo</span>
                                @php
                                    try {
                                        $canhBaoCount = \App\Models\CanhBao::where('Trang_Thai', 'CHUA_DOC')->count();
                                    } catch (\Exception $e) {
                                        $canhBaoCount = 0;
                                    }
                                @endphp
                                @if($canhBaoCount > 0)
                                    <span class="badge bg-danger ms-auto">{{ $canhBaoCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="{{ request()->is('smart*') ? 'active' : '' }}">
                            <a href="#" class="nk-menu-link nk-menu-toggle">
                                <span class="nk-menu-icon">
                                    <em class="icon ni ni-spark"></em>
                                </span>
                                <span class="nk-menu-text">Thông Minh</span>
                            </a>
                            <ul class="nk-menu-sub">
                                <li class="{{ request()->is('smart/dashboard') ? 'active' : '' }}">
                                    <a href="{{ route('smart.dashboard') }}" class="nk-menu-link">
                                        <span class="nk-menu-text">Dashboard Thông Minh</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('smart/alerts') ? 'active' : '' }}">
                                    <a href="{{ route('smart.alerts') }}" class="nk-menu-link">
                                        <span class="nk-menu-text">Cảnh Báo Thông Minh</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('smart/forecast') ? 'active' : '' }}">
                                    <a href="{{ route('smart.forecast') }}" class="nk-menu-link">
                                        <span class="nk-menu-text">Dự Đoán Nhu Cầu</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('smart/abc-analysis') ? 'active' : '' }}">
                                    <a href="{{ route('smart.abc') }}" class="nk-menu-link">
                                        <span class="nk-menu-text">Phân Tích ABC</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('smart/auto-order') ? 'active' : '' }}">
                                    <a href="{{ route('smart.auto-order') }}" class="nk-menu-link">
                                        <span class="nk-menu-text">Đặt Hàng Tự Động</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('smart/supplier-analysis') ? 'active' : '' }}">
                                    <a href="{{ route('smart.supplier') }}" class="nk-menu-link">
                                        <span class="nk-menu-text">Phân Tích NCC</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('smart/storage-optimization') ? 'active' : '' }}">
                                    <a href="{{ route('smart.storage') }}" class="nk-menu-link">
                                        <span class="nk-menu-text">Tối Ưu Vị Trí</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        @can('user')
                            <li class="{{ request()->is('tai-khoan*') ? 'active' : '' }}">
                                <a href="{{ route('tai-khoan.index') }}" class="nk-menu-link">
                                    <span class="nk-menu-icon">
                                        <em class="icon ni ni-users"></em>
                                    </span>
                                    <span class="nk-menu-text">Quản lý tài khoản</span>
                                </a>
                            </li>
                        @endcan
                    @endauth
                </ul>
            </div>
        </div>
    </div>
</div>
