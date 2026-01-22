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
        Schema::create('expert_person', function (Blueprint $table) {
            $table->id(); // id
            $table->string('fname'); // ชื่อ
            $table->string('lname'); // นามสกุล
            $table->text('description')->nullable(); // รายละเอียด
            $table->unsignedBigInteger('community_id'); // ID ชุมชน
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expert_person');
    }
};