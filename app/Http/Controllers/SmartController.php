<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DuDoanService;
use App\Services\PhanTichService;
use App\Services\TuDongHoaService;
use App\Models\NguyenLieu;

class SmartController extends Controller
{
    public function dashboard()
    {
        $kpis = \Cache::get('kpi_results', PhanTichService::tinhKPIs());
        $forecasts = \Cache::get('forecast_results', []);
        $abcAnalysis = \Cache::get('abc_analysis', DuDoanService::phanTichABC());

        // Additional counts for dashboard cards
        $alerts_count = \App\Models\CanhBao::where('da_doc', false)->count();
        $forecasts_count = count($forecasts) ?: \App\Models\NguyenLieu::count();
        $abc_count = count($abcAnalysis);
        $auto_orders_count = count(TuDongHoaService::tuDongDatHang());
        $suppliers_count = count(PhanTichService::phanTichNhaCungCap());
        $storage_count = count(TuDongHoaService::toiUuViTriLuuTru());

        return view('smart.dashboard', compact(
            'kpis', 'forecasts', 'abcAnalysis',
            'alerts_count', 'forecasts_count', 'abc_count',
            'auto_orders_count', 'suppliers_count', 'storage_count'
        ));
    }

    public function forecast()
    {
        $nguyenLieu = NguyenLieu::all();
        $forecasts = [];

        foreach ($nguyenLieu as $nl) {
            $forecast = DuDoanService::duDoanNhuCau($nl->Ma_Nguyen_Lieu);
            if (!isset($forecast['error'])) {
                $forecasts[] = array_merge(['nguyen_lieu' => $nl], $forecast);
            }
        }

        return view('smart.forecast', compact('forecasts'));
    }

    public function abcAnalysis()
    {
        $analysis = DuDoanService::phanTichABC();
        return view('smart.abc-analysis', compact('analysis'));
    }

    public function supplierAnalysis()
    {
        $suppliers = PhanTichService::phanTichNhaCungCap();
        return view('smart.supplier-analysis', compact('suppliers'));
    }

    public function optimization()
    {
        $storageOptimization = TuDongHoaService::toiUuViTriLuuTru();
        return view('smart.optimization', compact('storageOptimization'));
    }

    public function autoOrder()
    {
        $orders = TuDongHoaService::tuDongDatHang();
        return view('smart.auto-order', compact('orders'));
    }

    public function storageOptimization()
    {
        $optimizations = TuDongHoaService::toiUuViTriLuuTru();
        return view('smart.storage-optimization', compact('optimizations'));
    }

    public function alerts()
    {
        $alerts = \App\Models\CanhBao::orderBy('created_at', 'desc')->get();
        return view('smart.alerts', compact('alerts'));
    }

    public function runSmartTasks()
    {
        try {
            // Chạy command thông minh
            \Artisan::call('smart:run');

            return redirect()->back()->with('success', 'Đã chạy thành công các tác vụ thông minh!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
