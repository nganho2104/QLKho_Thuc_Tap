<?php

namespace Database\Factories;

use App\Models\LoaiNguyenLieu;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoaiNguyenLieuFactory extends Factory
{
    protected $model = LoaiNguyenLieu::class;

    public function definition(): array
    {
        return [
            'Ma_Loai_Nguyen_Lieu' => LoaiNguyenLieu::generateMaLoaiNguyenLieu(),
            'Ten_Loai_Nguyen_Lieu' => $this->faker->word,
            'Mo_Ta' => $this->faker->sentence,
        ];
    }
}
