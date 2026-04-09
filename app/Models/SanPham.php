<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SanPham extends Model
{
    use HasFactory;

    protected $table = 'san_phams';

    protected $fillable = [
        'ten_san_pham',
        'id_loai_san_pham',
        'mo_ta',
        'hinh_anh',
        'don_vi_tinh',
        'quan_ly_lo',
        'quan_ly_serial',
        'thue_vat',
        'gia_nhap_mac_dinh',
        'gia_ban_mac_dinh',
        'ton_toi_thieu',
        'trang_thai',
    ];
}
