<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaLamViec extends Model
{
    use HasFactory;

    protected $table = 'ca_lam_viecs';

    protected $fillable = [
        'nhan_vien_id',
        'gio_mo',
        'gio_dong',
        'tien_dau_ca',
        'tien_ket_ca',
        'chenh_lech',
        'ghi_chu',
        'trang_thai',
    ];
}
