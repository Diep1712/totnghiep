<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->bigIncrements('district_id'); // BIGINT PRIMARY KEY AUTO_INCREMENT
            $table->unsignedBigInteger('province_id'); // FK tới provinces
            $table->string('name'); // Tên quận/huyện
            $table->timestamps();

            // Khóa ngoại
            $table->foreign('province_id')->references('province_id')->on('provinces')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('districts');
    }
};
