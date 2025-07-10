<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wards', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('district_id'); // FK tới districts
            $table->string('name'); // Tên Phường/Xã (NOT NULL)
            $table->timestamps();

            // Khóa ngoại
            $table->foreign('district_id')
                  ->references('district_id')
                  ->on('districts')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wards');
    }
};
