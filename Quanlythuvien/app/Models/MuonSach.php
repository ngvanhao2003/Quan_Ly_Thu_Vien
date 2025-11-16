<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MuonSach extends Model
{
    protected $table = 'muonsaches';

    protected $fillable = [
        'docgia_id',
        'sach_id',
        'ngay_muon',
        'ngay_tra',
        'trang_thai',
    ];

    public function docgia()
    {
        return $this->belongsTo(DocGia::class, 'docgia_id');
    }

    public function sach()
    {
        return $this->belongsTo(Sach::class, 'sach_id');
    }
}
