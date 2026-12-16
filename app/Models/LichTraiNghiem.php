<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LichTraiNghiem extends Model
{
    protected $table = 'lich_trai_nghiem';
    protected $primaryKey = 'MaLich';
    public $timestamps = false;

    protected $fillable = ['NgayDienRa', 'GioBD', 'SoChoToiDa', 'TrangThai', 'MaTN', 'MaHDV', 'MaNV', 'LyDoDoi', 'MaLichMoi'];

    protected $casts = [
        'NgayDienRa' => 'date',
    ];

    public function hoatDong()
    {
        return $this->belongsTo(HDTraiNghiem::class, 'MaTN', 'MaTN');
    }

    public function huongDanVien()
    {
        return $this->belongsTo(HuongDanVien::class, 'MaHDV', 'MaHDV');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVien::class, 'MaNV', 'MaNV');
    }

    public function donDatLichs()
    {
        return $this->hasMany(DonDatLich::class, 'MaLich', 'MaLich');
    }

    public function soChoDaDat(): int
    {
        return (int) DonDatLich::query()
            ->where(fn ($query) => $query->where('MaLich', $this->MaLich)
                ->orWhere(fn ($proposal) => $proposal->where('MaLichDeXuat', $this->MaLich)
                    ->where('TrangThaiXacNhanDoi', 'ChoXacNhan')))
            ->whereNotIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực'])
            ->sum(DB::raw('SLNguoiLon + SLTreEm'));
    }

    public function hasActiveBookings(): bool
    {
        return DonDatLich::query()
            ->where(fn ($query) => $query->where('MaLich', $this->MaLich)
                ->orWhere(fn ($proposal) => $proposal->where('MaLichDeXuat', $this->MaLich)
                    ->where('TrangThaiXacNhanDoi', 'ChoXacNhan')))
            ->whereNotIn('TrangThai', ['Đã hủy', 'Chờ hoàn tiền', 'Đã hoàn tiền', 'Đã hết hiệu lực'])
            ->exists();
    }

    public function syncAvailabilityStatus(): void
    {
        if (in_array($this->TrangThai, ['Đã hủy', 'Đã dời'], true)) {
            return;
        }

        $status = $this->soChoDaDat() >= (int) $this->SoChoToiDa
            ? 'Hết chỗ'
            : 'Còn chỗ';

        if ($this->TrangThai !== $status) {
            $this->update(['TrangThai' => $status]);
        }
    }
}
