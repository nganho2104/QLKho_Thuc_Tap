<?php

namespace App\Services;

use App\Models\ChiTietPhieuNhap;
use App\Models\ChiTietPhieuXuat;
use App\Models\NguyenLieu;
use Carbon\Carbon;

class PhanTichService
{
    /**
     * Tính toán các KPIs quan trọng
     */
    public static function tinhKPIs()
    {
        $thangNay = Carbon::now()->startOfMonth();
        $thangTruoc = Carbon::now()->subMonth()->startOfMonth();

        return [
            'doanh_thu_thang_nay' => self::tinhDoanhThu($thangNay, Carbon::now()),
            'doanh_thu_thang_truoc' => self::tinhDoanhThu($thangTruoc, $thangNay->copy()->endOfMonth()),
            'ti_le_tang_truong' => 0, // Sẽ tính sau
            'ti_le_quay_vong_kho' => self::tinhTiLeQuayVongKho(),
            'ti_le_nguyen_lieu_het_hang' => self::tinhTiLeHetHang(),
            'thoi_gian_luu_kho_trung_binh' => self::tinhThoiGianLuuKho(),
            'doanh_thu_theo_nguyen_lieu' => self::doanhThuTheoNguyenLieu(),
            'xu_huong_thang' => self::xuhuongTheoThang(6)
        ];
    }

    private static function tinhDoanhThu($startDate, $endDate)
    {
        return \DB::table('chi_tiet_phieu_xuat')
            ->join('phieu_xuat', 'chi_tiet_phieu_xuat.Ma_Phieu_Xuat', '=', 'phieu_xuat.Ma_Phieu_Xuat')
            ->whereBetween('phieu_xuat.created_at', [$startDate, $endDate])
            ->sum(\DB::raw('chi_tiet_phieu_xuat.So_Luong_Xuat * chi_tiet_phieu_xuat.Gia_Xuat'));
    }

    private static function tinhTiLeQuayVongKho()
    {
        $tongGiaTriNhap = \DB::table('chi_tiet_phieu_nhap')
            ->join('phieu_nhap', 'chi_tiet_phieu_nhap.Ma_Phieu_Nhap', '=', 'phieu_nhap.Ma_Phieu_Nhap')
            ->whereBetween('phieu_nhap.created_at', [Carbon::now()->startOfYear(), Carbon::now()])
            ->sum(\DB::raw('chi_tiet_phieu_nhap.So_Luong_Nhap * chi_tiet_phieu_nhap.Gia_Nhap'));

        $tongGiaTriXuat = \DB::table('chi_tiet_phieu_xuat')
            ->join('phieu_xuat', 'chi_tiet_phieu_xuat.Ma_Phieu_Xuat', '=', 'phieu_xuat.Ma_Phieu_Xuat')
            ->whereBetween('phieu_xuat.created_at', [Carbon::now()->startOfYear(), Carbon::now()])
            ->sum(\DB::raw('chi_tiet_phieu_xuat.So_Luong_Xuat * chi_tiet_phieu_xuat.Gia_Xuat'));

        $giaTriTonKho = NguyenLieu::sum(\DB::raw('So_Luong_Ton * 100000')); // Giả sử giá trị trung bình 100k/VNĐ

        if ($giaTriTonKho == 0) return 0;

        return ($tongGiaTriXuat / $giaTriTonKho);
    }

    private static function tinhTiLeHetHang()
    {
        $tongNguyenLieu = NguyenLieu::count();
        $nguyenLieuHetHang = NguyenLieu::where('So_Luong_Ton', 0)->count();

        return $tongNguyenLieu > 0 ? ($nguyenLieuHetHang / $tongNguyenLieu) * 100 : 0;
    }

    private static function tinhThoiGianLuuKho()
    {
        // Tính thời gian trung bình từ nhập đến xuất
        $phieuNhap = \DB::table('chi_tiet_phieu_nhap')
            ->join('phieu_nhap', 'chi_tiet_phieu_nhap.Ma_Phieu_Nhap', '=', 'phieu_nhap.Ma_Phieu_Nhap')
            ->whereBetween('phieu_nhap.created_at', [Carbon::now()->subMonths(6), Carbon::now()])
            ->select('chi_tiet_phieu_nhap.*', 'phieu_nhap.created_at as ngay_nhap')
            ->get();

        $tongThoiGian = 0;
        $count = 0;

        foreach ($phieuNhap as $ctNhap) {
            // Tìm phiếu xuất tương ứng (đơn giản hóa)
            $phieuXuat = \DB::table('chi_tiet_phieu_xuat')
                ->join('phieu_xuat', 'chi_tiet_phieu_xuat.Ma_Phieu_Xuat', '=', 'phieu_xuat.Ma_Phieu_Xuat')
                ->where('chi_tiet_phieu_xuat.Ma_Nguyen_Lieu', $ctNhap->Ma_Nguyen_Lieu)
                ->where('phieu_xuat.created_at', '>', $ctNhap->ngay_nhap)
                ->select('phieu_xuat.created_at')
                ->first();

            if ($phieuXuat) {
                $thoiGian = Carbon::parse($ctNhap->ngay_nhap)->diffInDays(Carbon::parse($phieuXuat->created_at));
                $tongThoiGian += $thoiGian;
                $count++;
            }
        }

        return $count > 0 ? round($tongThoiGian / $count, 1) : 0;
    }

    private static function doanhThuTheoNguyenLieu()
    {
        return ChiTietPhieuXuat::select('nguyen_lieu.Ten_Nguyen_Lieu')
            ->join('nguyen_lieu', 'chi_tiet_phieu_xuat.Ma_Nguyen_Lieu', '=', 'nguyen_lieu.Ma_Nguyen_Lieu')
            ->selectRaw('nguyen_lieu.Ten_Nguyen_Lieu, SUM(chi_tiet_phieu_xuat.So_Luong_Xuat * chi_tiet_phieu_xuat.Gia_Xuat) as doanh_thu')
            ->groupBy('nguyen_lieu.Ten_Nguyen_Lieu')
            ->orderBy('doanh_thu', 'desc')
            ->take(10)
            ->get();
    }

    private static function xuhuongTheoThang($soThang = 6)
    {
        $data = [];
        for ($i = $soThang - 1; $i >= 0; $i--) {
            $thang = Carbon::now()->subMonths($i);
            $start = $thang->startOfMonth();
            $end = $thang->endOfMonth();

            $nhap = \DB::table('chi_tiet_phieu_nhap')
                ->join('phieu_nhap', 'chi_tiet_phieu_nhap.Ma_Phieu_Nhap', '=', 'phieu_nhap.Ma_Phieu_Nhap')
                ->whereBetween('phieu_nhap.created_at', [$start, $end])
                ->sum(\DB::raw('chi_tiet_phieu_nhap.So_Luong_Nhap * chi_tiet_phieu_nhap.Gia_Nhap'));

            $xuat = \DB::table('chi_tiet_phieu_xuat')
                ->join('phieu_xuat', 'chi_tiet_phieu_xuat.Ma_Phieu_Xuat', '=', 'phieu_xuat.Ma_Phieu_Xuat')
                ->whereBetween('phieu_xuat.created_at', [$start, $end])
                ->sum(\DB::raw('chi_tiet_phieu_xuat.So_Luong_Xuat * chi_tiet_phieu_xuat.Gia_Xuat'));

            $data[] = [
                'thang' => $thang->format('m/Y'),
                'nhap' => $nhap,
                'xuat' => $xuat,
                'lai' => $xuat - $nhap
            ];
        }

        return $data;
    }

    public static function phanTichNhaCungCap()
    {
        return \DB::table('nha_cung_cap')
            ->join('phieu_nhap', 'nha_cung_cap.Ma_nha_cung_cap', '=', 'phieu_nhap.Ma_NCC')
            ->join('chi_tiet_phieu_nhap', 'phieu_nhap.Ma_Phieu_Nhap', '=', 'chi_tiet_phieu_nhap.Ma_Phieu_Nhap')
            ->select('nha_cung_cap.Ten_Nha_Cung_Cap as Ten_NCC')
            ->selectRaw('COUNT(DISTINCT phieu_nhap.Ma_Phieu_Nhap) as so_don_hang')
            ->selectRaw('SUM(chi_tiet_phieu_nhap.So_Luong_Nhap) as tong_so_luong')
            ->selectRaw('AVG(chi_tiet_phieu_nhap.Gia_Nhap) as gia_trung_binh')
            ->selectRaw('SUM(chi_tiet_phieu_nhap.So_Luong_Nhap * chi_tiet_phieu_nhap.Gia_Nhap) as tong_gia_tri')
            ->groupBy('nha_cung_cap.Ten_Nha_Cung_Cap', 'nha_cung_cap.Ma_nha_cung_cap')
            ->orderBy('tong_gia_tri', 'desc')
            ->get();
    }
}