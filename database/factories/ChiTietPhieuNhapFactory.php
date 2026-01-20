<?php

namespace Database\Factories;

use App\Models\ChiTietPhieuNhap;
use App\Models\PhieuNhap;
use App\Models\NguyenLieu;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChiTietPhieuNhapFactory extends Factory
{
    protected $model = ChiTietPhieuNhap::class;

    public function definition(): array
    {
        $phieuNhap = PhieuNhap::inRandomOrder()->first() ?? PhieuNhap::factory()->create();
        $nguyenLieu = NguyenLieu::inRandomOrder()->first() ?? NguyenLieu::factory()->create();

        $soLuongNhap = $this->faker->numberBetween(10, 500);
        $giaNhap = $this->faker->numberBetween(5000, 500000); // 5k to 500k VND per unit

        return [
            'Ma_Phieu_Nhap' => $phieuNhap->Ma_Phieu_Nhap,
            'Ma_Nguyen_Lieu' => $nguyenLieu->Ma_Nguyen_Lieu,
            'So_Luong_Nhap' => $soLuongNhap,
            'Gia_Nhap' => $giaNhap,
            'Ngay_San_Xuat' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'Thoi_Gian_Bao_Quan' => $this->faker->numberBetween(3, 24), // 3-24 months
        ];
    }
}