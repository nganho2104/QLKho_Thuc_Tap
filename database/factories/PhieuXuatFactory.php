<?php

namespace Database\Factories;

use App\Models\PhieuXuat;
use App\Models\CoSo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PhieuXuatFactory extends Factory
{
    protected $model = PhieuXuat::class;

    public function definition(): array
    {
        $coSo = \App\Models\CoSo::inRandomOrder()->first() ?? \App\Models\CoSo::factory()->create();
        $user = \App\Models\User::inRandomOrder()->first() ?? \App\Models\User::factory()->create();

        return [
            'Ngay_Xuat' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'Mo_Ta' => $this->faker->sentence(),
            'Tong_Tien' => $this->faker->numberBetween(50000, 20000000), // 50k to 20M VND
            'Ma_Co_So' => $coSo->Ma_Co_So,
            'ID_user' => $user->id,
        ];
    }
}