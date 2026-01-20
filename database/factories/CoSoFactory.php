<?php

namespace Database\Factories;

use App\Models\CoSo;
use Illuminate\Database\Eloquent\Factories\Factory;

class CoSoFactory extends Factory
{
    protected $model = CoSo::class;

    public function definition(): array
    {
        $baseNames = [
            'Cơ sở kho chính TP.HCM',
            'Cơ sở kho miền Bắc Hà Nội',
            'Cơ sở kho miền Trung Đà Nẵng',
            'Cơ sở kho miền Nam Cần Thơ',
            'Cơ sở kho logistics Bình Dương',
            'Cơ sở kho phân phối Đồng Nai',
            'Cơ sở kho bán buôn Long An',
            'Cơ sở kho xuất khẩu Bà Rịa - Vũng Tàu',
            'Cơ sở kho nội địa Tiền Giang',
            'Cơ sở kho dự trữ An Giang',
        ];

        $statuses = [
            'Hoat_Dong',
            'Ngung_Hoat_Dong',
        ];

        return [
            'Ten_Co_So' => $this->faker->randomElement($baseNames),
            'Mo_Ta' => $this->faker->sentence(),
            'Trang_Thai' => $this->faker->randomElement($statuses),
        ];
    }
}