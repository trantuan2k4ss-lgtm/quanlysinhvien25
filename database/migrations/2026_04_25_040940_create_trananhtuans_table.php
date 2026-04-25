<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('trananhtuans', function (Blueprint $table) {
        $table->id();
        $table->string('name');          // Thêm cột Tên sinh viên
        $table->string('student_code');  // Thêm cột Mã sinh viên (VD: 20222641)
        $table->string('class_name')->nullable(); // Thêm cột Lớp (không bắt buộc)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trananhtuans');
    }
};
