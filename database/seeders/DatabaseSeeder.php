<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo dữ liệu theo thứ tự để đảm bảo relationships
        $this->call([
            UserSeeder::class,
            LoaiNguyenLieuTableSeeder::class,
            NhaCungCapTableSeeder::class,
            NguyenLieuTableSeeder::class,
            CoSoTableSeeder::class,
            HistoricalDataSeeder::class,
            PhieuNhapTableSeeder::class,
            ChiTietPhieuNhapTableSeeder::class,
            PhieuXuatTableSeeder::class,
            ChiTietPhieuXuatTableSeeder::class,
            UpdateTonKhoSeeder::class,
            XuatKhoWarningSeeder::class,
        ]);
    }
}
