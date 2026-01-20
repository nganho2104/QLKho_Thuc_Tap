<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CanhBaoService;
use App\Services\TuDongHoaService;
use App\Services\DuDoanService;
use App\Services\PhanTichService;

class SmartWarehouseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'smart:run {--task= : Chạy tác vụ cụ thể (forecast, auto-order, analysis, alerts)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Chạy các tác vụ thông minh cho quản lý kho';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $task = $this->option('task');

        $this->info('🚀 Bắt đầu chạy tác vụ thông minh...');

        switch ($task) {
            case 'forecast':
                $this->runForecast();
                break;
            case 'auto-order':
                $this->runAutoOrder();
                break;
            case 'analysis':
                $this->runAnalysis();
                break;
            case 'alerts':
                $this->runAlerts();
                break;
            default:
                $this->runAllTasks();
                break;
        }

        $this->info('✅ Hoàn thành!');
    }

    private function runAllTasks()
    {
        $this->runAlerts();
        $this->runAutoOrder();
        $this->runForecast();
        $this->runAnalysis();
    }

    private function runAlerts()
    {
        $this->info('🔍 Kiểm tra cảnh báo...');
        CanhBaoService::checkTonKhoThap();
        // CanhBaoService::checkHangCanDate(); // Tạm thời disable vì chưa có cột Han_Su_Dung

        // Gửi email cảnh báo nếu cần
        // TuDongHoaService::guiEmailCanhBao(); // Tạm thời disable vì chưa cấu hình mail

        $this->info('✅ Đã cập nhật cảnh báo');
    }

    private function runAutoOrder()
    {
        $this->info('🤖 Tự động đề xuất đặt hàng...');
        TuDongHoaService::tuDongDatHang();
        $this->info('✅ Đã tạo đề xuất đặt hàng');
    }

    private function runForecast()
    {
        $this->info('📊 Chạy dự đoán nhu cầu...');

        $nguyenLieu = \App\Models\NguyenLieu::all();
        $forecasts = [];

        foreach ($nguyenLieu as $nl) {
            $forecast = DuDoanService::duDoanNhuCau($nl->Ma_NguyenLieu);
            if (!isset($forecast['error'])) {
                $forecasts[] = [
                    'ten' => $nl->Ten_Nguyen_Lieu,
                    'du_doan' => $forecast['du_doan_thang_sau']
                ];
            }
        }

        // Lưu kết quả dự đoán vào cache hoặc database
        \Cache::put('forecast_results', $forecasts, now()->addHours(24));

        $this->info('✅ Đã cập nhật dự đoán nhu cầu cho ' . count($forecasts) . ' nguyên liệu');
    }

    private function runAnalysis()
    {
        $this->info('📈 Chạy phân tích nâng cao...');

        $kpis = PhanTichService::tinhKPIs();
        $abc = DuDoanService::phanTichABC();
        $ncc = PhanTichService::phanTichNhaCungCap();

        // Lưu kết quả phân tích
        \Cache::put('kpi_results', $kpis, now()->addHours(24));
        \Cache::put('abc_analysis', $abc, now()->addHours(24));
        \Cache::put('supplier_analysis', $ncc, now()->addHours(24));

        $this->info('✅ Đã cập nhật phân tích KPIs và ABC');
    }
}
