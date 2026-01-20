<?php

namespace Database\Factories;

use App\Models\LoaiNguyenLieu;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoaiNguyenLieuFactory extends Factory
{
    protected $model = LoaiNguyenLieu::class;

    public function definition(): array
    {
        $categories = [
            'Thực phẩm',
            'Đồ uống',
            'Gia vị',
            'Thủy sản',
            'Rau củ',
            'Thịt gia súc',
            'Bánh kẹo',
            'Sữa và sản phẩm từ sữa',
            'Đồ khô',
            'Trái cây tươi',
            'Gạo và ngũ cốc',
            'Hải sản',
            'Đồ uống có gas',
        ];

        $category = $this->faker->unique()->randomElement($categories);

        return [
            'Ten_Loai_Nguyen_Lieu' => $category,
            'Mo_Ta' => 'Loại nguyên liệu ' . $category,
        ];
    }
}
