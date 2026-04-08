<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CongNoNcc extends Model
{
    use HasFactory;

    protected $table = 'cong_no_nccs';

    protected $fillable = [
        'id_nha_cung_cap',
        'id_phieu_nhap',
        'tong_no',
        'da_tra',
        'con_no',
        'han_thanh_toan',
    ];
}
