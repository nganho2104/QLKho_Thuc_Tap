<?php

namespace Database\Factories;

use App\Models\ChiTietPhieuXuat;
use App\Models\PhieuXuat;
use App\Models\NguyenLieu;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChiTietPhieuXuatFactory extends Factory
{
    protected $model = ChiTietPhieuXuat::class;

    public function definition(): array
    {
        $phieuXuat = PhieuXuat::inRandomOrder()->first() ?? PhieuXuat::factory()->create();
        $nguyenLieu = NguyenLieu::inRandomOrder()->first() ?? NguyenLieu::factory()->create();

        $soLuongXuat = $this->faker->numberBetween(1, 100);
        $giaXuat = $this->faker->numberBetween(10000, 1000000); // 10k to 1M VND per unit

        return [
            'Ma_Phieu_Xuat' => $phieuXuat->Ma_Phieu_Xuat,
            'Ma_Nguyen_Lieu' => $nguyenLieu->Ma_Nguyen_Lieu,
            'So_Luong_Xuat' => $soLuongXuat,
            'Gia_Xuat' => $giaXuat,
        ];
    }
}