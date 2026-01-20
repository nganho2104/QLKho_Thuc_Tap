<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NguyenLieu;
use App\Models\ChiTietPhieuNhap;
use App\Models\ChiTietPhieuXuat;

class UpdateTonKhoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "Cập nhật tồn kho...\n";

        NguyenLieu::all()->each(function($nl) {
            $nhap = ChiTietPhieuNhap::where('Ma_Nguyen_Lieu', $nl->Ma_Nguyen_Lieu)->sum('So_Luong_Nhap');
            $xuat = ChiTietPhieuXuat::where('Ma_Nguyen_Lieu', $nl->Ma_Nguyen_Lieu)->sum('So_Luong_Xuat');
            $ton = $nhap - $xuat;
            $nl->update(['So_Luong_Ton' => max(0, $ton)]);
        });

        echo "Hoàn thành cập nhật tồn kho!\n";
    }
}