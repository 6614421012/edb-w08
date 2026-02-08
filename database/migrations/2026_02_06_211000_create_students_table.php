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
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('student_name'); 
        $table->unsignedBigInteger('std_pgm_id'); // ตัวเชื่อมไปยังตาราง programs
        $table->timestamps();

        // สร้างความสัมพันธ์ (Foreign Key)
        $table->foreign('std_pgm_id')->references('id')->on('programs')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
