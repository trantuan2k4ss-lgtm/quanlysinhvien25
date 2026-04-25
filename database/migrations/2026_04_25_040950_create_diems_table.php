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
    Schema::create('diems', function (Blueprint $table) {
        $table->id();
        // Dòng này cực kỳ quan trọng: Liên kết với cột id của bảng trananhtuans
        $table->foreignId('trananhtuan_id')->constrained('trananhtuans')->onDelete('cascade');
        $table->string('subject_name'); // Tên môn học (Toán, Lý, Anh...)
        $table->float('score');        // Điểm số (VD: 8.5)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diems');
    }
};
