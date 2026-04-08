<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhuyenMai extends Model
{
    use HasFactory;

    protected $table = 'khuyen_mais';

    protected $fillable = [
        'ma_code',
        'ten',
        'kieu',
        'gia_tri',
        'tu_ngay',
        'den_ngay',
        'dieu_kien_toi_thieu',
        'trang_thai',
    ];
}
