<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChiTietPhieuNhap extends Model
{
    use HasFactory;

    protected $table = 'chi_tiet_phieu_nhaps';

    protected $fillable = [
        'id_phieu_nhap',
        'id_san_pham',
        'id_lo_hang',
        'so_luong',
        'don_gia',
        'chiet_khau',
        'thue_vat',
        'thanh_tien',
        'ghi_chu',
    ];
}
