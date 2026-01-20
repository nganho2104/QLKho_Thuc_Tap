<?php

namespace App\Services;

use App\Models\CanhBao;
use App\Models\NguyenLieu;

class CanhBaoService
{
    public static function tao($loai, $noiDung, $mucDo = 'CANH_BAO')
    {
        CanhBao::create([
            'Loai' => $loai,
            'Noi_Dung' => $noiDung,
            'Muc_Do' => $mucDo,
        ]);
    }

    public static function getChuaDoc()
    {
        return CanhBao::where('da_doc', false)->latest()->get();
    }

    public static function danhDauDaDoc($id)
    {
        $canhBao = CanhBao::find($id);
        if ($canhBao) {
            $canhBao->update(['da_doc' => true, 'Trang_Thai' => 'DA_DOC']);
        }
    }

    public static function checkTonKhoThap()
    {
        $nguyenLieu = NguyenLieu::where('So_Luong_Ton', '<', 10)->get(); // Giả sử mức tối thiểu là 10
        foreach ($nguyenLieu as $nl) {
            self::tao('TON_KHO_THAP', 'Nguyên liệu ' . $nl->Ten_Nguyen_Lieu . ' còn ' . $nl->So_Luong_Ton . ' tồn kho', 'CANH_BAO');
        }
    }

    // Tạm thời disable vì chưa có cột Han_Su_Dung
    // public static function checkHangCanDate()
    // {
    //     // Giả sử có cột Han_Su_Dung trong NguyenLieu
    //     $nguyenLieu = NguyenLieu::where('Han_Su_Dung', '<=', now()->addDays(3))->get();
    //     foreach ($nguyenLieu as $nl) {
    //         self::tao('HANG_CAN_DATE', 'Nguyên liệu ' . $nl->Ten_Nguyen_Lieu . ' sắp hết hạn', 'NGHIEM_TRONG');
    //     }
    // }

    public static function checkNhapKhoBatThuong()
    {
        // Logic kiểm tra nhập kho bất thường, ví dụ số lượng nhập > trung bình
        // Để đơn giản, bỏ qua hoặc thêm logic sau
    }
}