<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhuyenMaiSanPham extends Model
{
    use HasFactory;

    protected $table = 'khuyen_mai_san_phams';

    protected $fillable = [
        'id_khuyen_mai',
        'id_san_pham',
    ];
}
