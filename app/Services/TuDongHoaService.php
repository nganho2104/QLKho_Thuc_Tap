<?php

namespace App\Services;

use App\Models\NguyenLieu;
use App\Models\NhaCungCap;
use App\Models\CanhBao;
use Illuminate\Support\Facades\Mail;

class TuDongHoaService
{
    /**
     * Tự động tạo đơn đặt hàng khi tồn kho thấp
     */
    public static function tuDongDatHang()
    {
        $nguyenLieuThap = NguyenLieu::where('So_Luong_Ton', '<=', 5)->get();

        foreach ($nguyenLieuThap as $nl) {
            // Tính số lượng cần đặt dựa trên dự đoán
            $duDoan = DuDoanService::duDoanNhuCau($nl->Ma_NguyenLieu);
            $soLuongCanDat = isset($duDoan['du_doan_thang_sau'])
                ? max($duDoan['du_doan_thang_sau'] * 1.2, 10) // Dự trữ 20% + tối thiểu 10
                : 10;

            // Tìm nhà cung cấp tốt nhất
            $nhaCungCap = self::chonNhaCungCapTotNhat($nl->Ma_NguyenLieu);

            if ($nhaCungCap) {
                // Tạo cảnh báo với đề xuất đặt hàng
                CanhBao::create([
                    'Loai' => 'DE_XUAT_DAT_HANG',
                    'Noi_Dung' => "Đề xuất đặt hàng {$soLuongCanDat} {$nl->Don_Vi_Tinh} {$nl->Ten_Nguyen_Lieu} từ {$nhaCungCap->Ten_NCC}",
                    'Muc_Do' => 'CANH_BAO',
                    'Trang_Thai' => 'CHUA_DOC'
                ]);
            }
        }
    }

    private static function chonNhaCungCapTotNhat($maNguyenLieu)
    {
        // Tìm NCC đã cung cấp nguyên liệu này trước đây
        $nccDaCungCap = \DB::table('phieu_nhap')
            ->join('chi_tiet_phieu_nhap', 'phieu_nhap.Ma_Phieu_Nhap', '=', 'chi_tiet_phieu_nhap.Ma_Phieu_Nhap')
            ->where('chi_tiet_phieu_nhap.Ma_Nguyen_Lieu', $maNguyenLieu)
            ->select('phieu_nhap.Ma_NCC')
            ->groupBy('phieu_nhap.Ma_NCC')
            ->first();

        if ($nccDaCungCap) {
            return NhaCungCap::find($nccDaCungCap->Ma_NCC);
        }

        // Nếu chưa có, chọn NCC đầu tiên
        return NhaCungCap::first();
    }

    /**
     * Gửi cảnh báo qua email
     */
    public static function guiEmailCanhBao()
    {
        $canhBaoChuaDoc = CanhBao::where('Trang_Thai', 'CHUA_DOC')
            ->where('Muc_Do', 'NGHIEM_TRONG')
            ->get();

        if ($canhBaoChuaDoc->count() > 0) {
            // Gửi email cho admin
            $adminEmail = config('app.admin_email', 'admin@example.com');

            Mail::raw(
                "Có {$canhBaoChuaDoc->count()} cảnh báo nghiêm trọng:\n\n" .
                $canhBaoChuaDoc->pluck('Noi_Dung')->join("\n\n"),
                function ($message) use ($adminEmail) {
                    $message->to($adminEmail)
                            ->subject('Cảnh báo kho nghiêm trọng');
                }
            );
        }
    }

    /**
     * Tối ưu hóa vị trí lưu trữ
     */
    public static function toiUuViTriLuuTru()
    {
        $nguyenLieu = NguyenLieu::orderBy('So_Luong_Ton', 'desc')->get();

        $goiY = [];
        foreach ($nguyenLieu as $index => $nl) {
            $viTriGoiY = self::tinhViTriToiUu($nl, $index + 1);
            $goiY[] = [
                'nguyen_lieu' => $nl->Ten_Nguyen_Lieu,
                'vi_tri_hien_tai' => $nl->Vi_Tri ?? 'Chưa xác định',
                'vi_tri_goi_y' => $viTriGoiY,
                'ly_do' => $nl->So_Luong_Ton > 50 ? 'Lưu gần lối ra' : 'Lưu vị trí thuận tiện'
            ];
        }

        return $goiY;
    }

    private static function tinhViTriToiUu($nguyenLieu, $thuTu)
    {
        // Logic đơn giản dựa trên tần suất sử dụng
        if ($nguyenLieu->So_Luong_Ton > 100) {
            return "Kệ A{$thuTu}";
        } elseif ($nguyenLieu->So_Luong_Ton > 50) {
            return "Kệ B{$thuTu}";
        } else {
            return "Kệ C{$thuTu}";
        }
    }
}