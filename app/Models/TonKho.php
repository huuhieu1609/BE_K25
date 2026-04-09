<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TonKho extends Model
{
    use HasFactory;

    protected $table = 'ton_khos';

    protected $fillable = [
        'id_kho',
        'id_san_pham',
        'so_luong',
        'trang_thai',
    ];
}
