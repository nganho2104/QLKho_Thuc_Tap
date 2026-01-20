<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\CanhBaoService;

class XuatKhoWarningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo cảnh báo mẫu
        CanhBaoService::tao('XUAT_KHO', 'Cảnh báo mẫu: Xuất kho vượt tồn kho', 'NGHIEM_TRONG');
        CanhBaoService::tao('TON_KHO_THAP', 'Cảnh báo mẫu: Tồn kho thấp', 'CANH_BAO');
    }
}