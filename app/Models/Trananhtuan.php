<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trananhtuan extends Model
{
    use HasFactory;

    protected $table = 'trananhtuans';
    protected $fillable = ['name', 'student_code'];

    // Quan hệ 1-Nhiều: Một sinh viên có nhiều điểm
    public function diems()
    {
        return $this->hasMany(Diem::class, 'trananhtuan_id');
    }
}