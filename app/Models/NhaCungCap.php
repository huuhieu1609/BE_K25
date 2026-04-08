<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NhaCungCap extends Model
{
    use HasFactory;

    protected $table = 'nha_cung_caps';

    protected $fillable = [
        'ten',
        'so_dien_thoai',
        'email',
        'dia_chi',
        'ma_so_thue',
        'ghi_chu',
        'tinh_trang',
    ];
}
