<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CanhBao extends Model
{
    use HasFactory;

    protected $table = 'canh_bao';

    protected $fillable = [
        'Loai',
        'Noi_Dung',
        'Muc_Do',
        'Trang_Thai',
        'da_doc',
    ];
}
