<?php

require_once __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== THỐNG KÊ DỮ LIỆU ===\n";
echo "Tổng số nguyên liệu: " . \App\Models\NguyenLieu::count() . "\n";
echo "Tổng số loại nguyên liệu: " . \App\Models\LoaiNguyenLieu::count() . "\n";
echo "Tổng số nhà cung cấp: " . \App\Models\NhaCungCap::count() . "\n";
echo "Tổng số cơ sở: " . \App\Models\CoSo::count() . "\n";
echo "Tổng số phiếu nhập: " . \App\Models\PhieuNhap::count() . "\n";
echo "Tổng số phiếu xuất: " . \App\Models\PhieuXuat::count() . "\n";
echo "Tổng số chi tiết phiếu nhập: " . \App\Models\ChiTietPhieuNhap::count() . "\n";
echo "Tổng số chi tiết phiếu xuất: " . \App\Models\ChiTietPhieuXuat::count() . "\n";
echo "Nguyên liệu hết hàng (tồn kho = 0): " . \App\Models\NguyenLieu::where('So_Luong_Ton', 0)->count() . "\n";
echo "Nguyên liệu tồn kho thấp (< 50): " . \App\Models\NguyenLieu::where('So_Luong_Ton', '<', 50)->count() . "\n";
echo "Tổng số cảnh báo: " . \App\Models\CanhBao::count() . "\n";
echo "\n";
echo "=== MẪU DỮ LIỆU ===\n";
$nguyenLieu = \App\Models\NguyenLieu::with('loaiNguyenLieu')->first();
echo "Nguyên liệu mẫu: " . $nguyenLieu->Ten_Nguyen_Lieu . " - Tồn kho: " . $nguyenLieu->So_Luong_Ton . " - Loại: " . $nguyenLieu->loaiNguyenLieu->Ten_Loai_Nguyen_Lieu . "\n";

echo "\n=== CẢNH BÁO MẪU ===\n";
$canhBao = \App\Models\CanhBao::first();
if ($canhBao) {
    echo "Cảnh báo: " . $canhBao->Noi_Dung . " - Loại: " . $canhBao->Loai_Canh_Bao . "\n";
} else {
    echo "Không có cảnh báo nào.\n";
}