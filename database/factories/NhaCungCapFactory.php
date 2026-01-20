<?php

namespace Database\Factories;

use App\Models\NhaCungCap;
use Illuminate\Database\Eloquent\Factories\Factory;

class NhaCungCapFactory extends Factory
{
    protected $model = NhaCungCap::class;

    public function definition(): array
    {
        $companyNames = [
            'Công ty TNHH Thực phẩm ABC',
            'Công ty Cổ phần Nguyên liệu XYZ',
            'Công ty TNHH MTV Đồ uống DEF',
            'Công ty Cổ phần Gia vị GHI',
            'Công ty TNHH Thủy sản JKL',
            'Công ty Cổ phần Rau củ MNO',
            'Công ty TNHH Thịt gia súc PQR',
            'Công ty Cổ phần Bánh kẹo STU',
            'Công ty TNHH Sữa và sản phẩm từ sữa VWX',
            'Công ty Cổ phần Đồ khô YZA',
            'Công ty TNHH Trái cây tươi BCD',
            'Công ty Cổ phần Gạo và ngũ cốc EFG',
            'Công ty TNHH Hải sản HIJ',
            'Công ty Cổ phần Đồ uống có gas KLM',
            'Công ty TNHH Bánh mì và bánh ngọt NOP'
        ];

        $addresses = [
            '123 Đường ABC, Quận 1, TP.HCM',
            '456 Đường DEF, Quận 2, TP.HCM',
            '789 Đường GHI, Quận 3, TP.HCM',
            '321 Đường JKL, Quận 4, TP.HCM',
            '654 Đường MNO, Quận 5, TP.HCM',
            '987 Đường PQR, Quận 6, TP.HCM',
            '147 Đường STU, Quận 7, TP.HCM',
            '258 Đường VWX, Quận 8, TP.HCM',
            '369 Đường YZA, Quận 9, TP.HCM',
            '741 Đường BCD, Quận 10, TP.HCM',
            '852 Đường EFG, Quận 11, TP.HCM',
            '963 Đường HIJ, Quận 12, TP.HCM',
            '159 Đường KLM, Quận Bình Thạnh, TP.HCM',
            '357 Đường NOP, Quận Tân Bình, TP.HCM',
            '468 Đường QRS, Quận Tân Phú, TP.HCM'
        ];

        return [
            'Ten_Nha_Cung_Cap' => $this->faker->randomElement($companyNames),
            'Dia_Chi' => $this->faker->randomElement($addresses),
            'SDT' => $this->faker->numerify('0#########'),
            'Mo_Ta' => $this->faker->sentence(),
        ];
    }
}