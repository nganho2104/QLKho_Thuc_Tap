<?php

namespace App\Services;

use App\Models\NguyenLieu;
use App\Models\ChiTietPhieuXuat;
use Carbon\Carbon;

class DuDoanService
{
    /**
     * Dự đoán nhu cầu nguyên liệu dựa trên dữ liệu lịch sử
     */
    public static function duDoanNhuCau($maNguyenLieu, $soThang = 3)
    {
        // Lấy dữ liệu xuất kho 12 tháng gần nhất
        $startDate = Carbon::now()->subMonths(12);
        $endDate = Carbon::now();

        $lichSuXuat = \DB::table('chi_tiet_phieu_xuat')
            ->join('phieu_xuat', 'chi_tiet_phieu_xuat.Ma_Phieu_Xuat', '=', 'phieu_xuat.Ma_Phieu_Xuat')
            ->where('chi_tiet_phieu_xuat.Ma_Nguyen_Lieu', $maNguyenLieu)
            ->whereBetween('phieu_xuat.created_at', [$startDate, $endDate])
            ->selectRaw('MONTH(phieu_xuat.created_at) as thang, YEAR(phieu_xuat.created_at) as nam, SUM(chi_tiet_phieu_xuat.So_Luong_Xuat) as tong_xuat')
            ->groupByRaw('nam, thang')
            ->orderBy('nam')
            ->orderBy('thang')
            ->get();

        // Tính trung bình động đơn giản
        $duLieuThang = [];
        foreach ($lichSuXuat as $item) {
            $duLieuThang[] = $item->tong_xuat;
        }

        if (count($duLieuThang) < 3) {
            return ['error' => 'Không đủ dữ liệu lịch sử'];
        }

        // Dự đoán bằng phương pháp trung bình động
        $trungBinh = array_sum($duLieuThang) / count($duLieuThang);

        // Thêm yếu tố mùa vụ (nếu có pattern)
        $muaVu = self::tinhYeuToMuaVu($duLieuThang);

        $duDoan = $trungBinh * $muaVu;

        return [
            'du_doan_thang_sau' => round($duDoan, 2),
            'trung_binh_lich_su' => round($trungBinh, 2),
            'yeu_to_mua_vu' => $muaVu,
            'do_tin_cay' => count($duLieuThang) >= 6 ? 'Cao' : 'Trung bình'
        ];
    }

    private static function tinhYeuToMuaVu($duLieu)
    {
        // Đơn giản: so sánh tháng gần nhất với trung bình
        $count = count($duLieu);
        if ($count < 2) return 1;

        $thangGanNhat = end($duLieu);
        $trungBinh = array_sum($duLieu) / $count;

        if ($trungBinh == 0) return 1;

        return $thangGanNhat / $trungBinh;
    }

    /**
     * Tính điểm số ABC cho nguyên liệu
     */
    public static function phanTichABC()
    {
        $nguyenLieu = NguyenLieu::all();
        $tongGiaTri = 0;
        $danhSach = [];

        foreach ($nguyenLieu as $nl) {
            $giaTriXuat = \DB::table('chi_tiet_phieu_xuat')
                ->join('phieu_xuat', 'chi_tiet_phieu_xuat.Ma_Phieu_Xuat', '=', 'phieu_xuat.Ma_Phieu_Xuat')
                ->where('chi_tiet_phieu_xuat.Ma_Nguyen_Lieu', $nl->Ma_Nguyen_Lieu)
                ->whereBetween('phieu_xuat.created_at', [Carbon::now()->subMonths(12), Carbon::now()])
                ->sum(\DB::raw('chi_tiet_phieu_xuat.So_Luong_Xuat * chi_tiet_phieu_xuat.Gia_Xuat'));

            if ($giaTriXuat > 0) {
                $danhSach[] = [
                    'ma' => $nl->Ma_Nguyen_Lieu,
                    'ten' => $nl->Ten_Nguyen_Lieu,
                    'gia_tri' => $giaTriXuat
                ];
                $tongGiaTri += $giaTriXuat;
            }
        }

        // Sắp xếp theo giá trị giảm dần
        usort($danhSach, function($a, $b) {
            return $b['gia_tri'] <=> $a['gia_tri'];
        });

        // Phân loại ABC
        $phanTramTichLuy = 0;
        foreach ($danhSach as &$item) {
            $phanTram = ($item['gia_tri'] / $tongGiaTri) * 100;
            $phanTramTichLuy += $phanTram;

            if ($phanTramTichLuy <= 80) {
                $item['loai'] = 'A';
            } elseif ($phanTramTichLuy <= 95) {
                $item['loai'] = 'B';
            } else {
                $item['loai'] = 'C';
            }

            $item['phan_tram'] = round($phanTram, 2);
            $item['phan_tram_tich_luy'] = round($phanTramTichLuy, 2);
        }

        return $danhSach;
    }
}