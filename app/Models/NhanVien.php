<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class NhanVien extends Authenticatable
{

    use Notifiable, HasApiTokens;
    
    protected $table = 'nhan_viens';

    protected $fillable = [
        'ho_va_ten',
        'so_dien_thoai',
        'email',
        'password',
        'hash_password',
        'dia_chi',
        'ngay_sinh',
        'gioi_tinh',
        'tinh_trang',
        'id_chuc_vu',
        'is_master',
    ];
}
