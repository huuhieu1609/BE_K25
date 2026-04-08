<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChiTietHoaDon extends Model
{
    use HasFactory;

    protected $table = 'chi_tiet_hoa_dons';

    protected $fillable = [
        'id_hoa_don',
        'id_san_pham',
        'id_lo_hang',
        'so_luong',
        'don_gia',
        'giam_gia',
        'thue_vat',
        'thanh_tien',
    ];
}
