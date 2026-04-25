<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Diem extends Model
{
    use HasFactory;

    protected $table = 'diems';
    protected $fillable = ['trananhtuan_id', 'subject_name', 'score'];

    // Quan hệ ngược: Điểm thuộc về sinh viên
    public function sinhvien()
    {
        return $this->belongsTo(Trananhtuan::class, 'trananhtuan_id');
    }
}