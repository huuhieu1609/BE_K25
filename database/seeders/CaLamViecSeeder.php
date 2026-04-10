<?php

namespace Database\Seeders;

use App\Models\CaLamViec;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CaLamViecSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Xóa dữ liệu cũ nếu muốn (tùy chọn)
        // CaLamViec::truncate();

        $data = [
            [
                'nhan_vien_id'  => 1,
                'gio_mo'        => Carbon::now()->subDays(2)->setTime(8, 0, 0),
                'gio_dong'      => Carbon::now()->subDays(2)->setTime(17, 0, 0),
                'tien_dau_ca'   => 500000,
                'tien_ket_ca'   => 5200000,
                'chenh_lech'    => 0,
                'ghi_chu'       => 'Ca làm việc bình thường.',
                'trang_thai'    => 0, // Đã kết ca
            ],
            [
                'nhan_vien_id'  => 2,
                'gio_mo'        => Carbon::now()->subDays(1)->setTime(8, 0, 0),
                'gio_dong'      => Carbon::now()->subDays(1)->setTime(17, 0, 0),
                'tien_dau_ca'   => 500000,
                'tien_ket_ca'   => 4800000,
                'chenh_lech'    => -200000,
                'ghi_chu'       => 'Thiếu tiền do trả lại nhầm.',
                'trang_thai'    => 0,
            ],
            [
                'nhan_vien_id'  => 3,
                'gio_mo'        => Carbon::now()->setTime(8, 0, 0),
                'gio_dong'      => null,
                'tien_dau_ca'   => 500000,
                'tien_ket_ca'   => null,
                'chenh_lech'    => null,
                'ghi_chu'       => 'Ca đang hoạt động.',
                'trang_thai'    => 1, // Đang mở
            ],
            [
                'nhan_vien_id'  => 1,
                'gio_mo'        => Carbon::now()->subDays(1)->setTime(17, 30, 0),
                'gio_dong'      => Carbon::now()->subDays(1)->setTime(23, 30, 0),
                'tien_dau_ca'   => 1000000,
                'tien_ket_ca'   => 8500000,
                'chenh_lech'    => 0,
                'ghi_chu'       => 'Ca tối.',
                'trang_thai'    => 0,
            ],
            [
                'nhan_vien_id'  => 2,
                'gio_mo'        => Carbon::now()->setTime(13, 0, 0),
                'gio_dong'      => null,
                'tien_dau_ca'   => 2000000,
                'tien_ket_ca'   => null,
                'chenh_lech'    => null,
                'ghi_chu'       => 'Ca chiều đang chạy.',
                'trang_thai'    => 1,
            ],
        ];

        foreach ($data as $item) {
            CaLamViec::create($item);
        }
    }
}
