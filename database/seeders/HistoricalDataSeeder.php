<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PhieuNhap;
use App\Models\PhieuXuat;
use App\Models\ChiTietPhieuNhap;
use App\Models\ChiTietPhieuXuat;
use Carbon\Carbon;

class HistoricalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "Tạo dữ liệu lịch sử...\n";

        // Tạo phiếu nhập trong 12 tháng qua
        for ($i = 1; $i <= 12; $i++) {
            $date = Carbon::now()->subMonths($i);

            // Tạo 5-10 phiếu nhập mỗi tháng
            $phieuNhapCount = rand(5, 10);
            for ($j = 0; $j < $phieuNhapCount; $j++) {
                PhieuNhap::factory()->create([
                    'Ngay_Nhap' => $date->copy()->addDays(rand(0, 27)),
                ]);
            }

            // Tạo 4-8 phiếu xuất mỗi tháng
            $phieuXuatCount = rand(4, 8);
            for ($j = 0; $j < $phieuXuatCount; $j++) {
                PhieuXuat::factory()->create([
                    'Ngay_Xuat' => $date->copy()->addDays(rand(0, 27)),
                ]);
            }
        }

        // Tạo chi tiết cho các phiếu mới
        $phieuNhaps = PhieuNhap::where('created_at', '>', Carbon::now()->subMonths(12))->get();
        foreach ($phieuNhaps as $phieuNhap) {
            $detailCount = rand(1, 5);
            for ($k = 0; $k < $detailCount; $k++) {
                ChiTietPhieuNhap::factory()->create([
                    'Ma_Phieu_Nhap' => $phieuNhap->Ma_Phieu_Nhap,
                ]);
            }
        }

        $phieuXuats = PhieuXuat::where('created_at', '>', Carbon::now()->subMonths(12))->get();
        foreach ($phieuXuats as $phieuXuat) {
            $detailCount = rand(1, 4);
            for ($k = 0; $k < $detailCount; $k++) {
                ChiTietPhieuXuat::factory()->create([
                    'Ma_Phieu_Xuat' => $phieuXuat->Ma_Phieu_Xuat,
                ]);
            }
        }

        echo "Hoàn thành tạo dữ liệu lịch sử!\n";
    }
}