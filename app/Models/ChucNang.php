<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChucNang extends Model
{
    protected $table = 'chuc_nangs';
    protected $fillable = [
        'ten_chuc_nang',
        'url_chuc_nang',
        'method_chuc_nang',
        'mo_ta_chuc_nang',
        'tinh_trang',
    ];
}
