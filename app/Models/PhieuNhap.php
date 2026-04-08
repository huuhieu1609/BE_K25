<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhieuNhap extends Model
{
    use HasFactory;

    protected $table = 'phieu_nhaps';

    protected $fillable = [
        'id_kho',
        'id_nha_cung_cap',
        'id_nhan_vien',
        'ma_phieu',
        'ngay_nhap',
        'tong_tien_hang',
        'chiet_khau',
        'thue_vat',
        'tong_thanh_toan',
        'da_thanh_toan',
        'con_no',
        'trang_thai',
        'ghi_chu',
    ];
}
