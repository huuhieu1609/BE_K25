<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HoaDon extends Model
{
    use HasFactory;

    protected $table = 'hoa_dons';

    protected $fillable = [
        'id_ca_lam_viec',
        'id_nhan_vien',
        'id_khach_hang',
        'ma_hoa_don',
        'ngay_ban',
        'tong_tien_hang',
        'giam_gia',
        'thue_vat',
        'tong_thanh_toan',
        'loai_thanh_toan',
        'is_thanh_toan',
        'trang_thai',
        'ghi_chu',
    ];
}
