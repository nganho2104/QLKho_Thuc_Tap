<?php

namespace Database\Factories;

use App\Models\PhieuNhap;
use App\Models\NhaCungCap;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PhieuNhapFactory extends Factory
{
    protected $model = PhieuNhap::class;

    public function definition(): array
    {
        $nhaCungCap = \App\Models\NhaCungCap::inRandomOrder()->first() ?? \App\Models\NhaCungCap::factory()->create();
        $user = \App\Models\User::inRandomOrder()->first() ?? \App\Models\User::factory()->create();

        return [
            'Ngay_Nhap' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'Mo_Ta' => $this->faker->sentence(),
            'Tong_Tien' => $this->faker->numberBetween(100000, 50000000), // 100k to 50M VND
            'Ma_NCC' => $nhaCungCap->Ma_nha_cung_cap,
            'ID_user' => $user->id,
        ];
    }
}