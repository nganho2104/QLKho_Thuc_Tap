<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CanhBaoService;

class CanhBaoController extends Controller
{
    public function index()
    {
        $canhBao = CanhBaoService::getChuaDoc();
        return view('canh-bao.index', compact('canhBao'));
    }

    public function markAsRead($id)
    {
        CanhBaoService::danhDauDaDoc($id);
        return redirect()->back()->with('success', 'Đã đánh dấu đã đọc');
    }
}
