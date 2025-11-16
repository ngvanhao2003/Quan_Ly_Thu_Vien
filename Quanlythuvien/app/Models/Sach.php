<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sach extends Model
{
    protected $fillable = [
        'ten_sach',
        'tac_gia',
        'the_loai',
        'nam_xuat_ban',
        'so_luong',
    ];
}
