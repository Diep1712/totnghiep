<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boarding_houses', function (Blueprint $table) {
            $table->id(); // ID BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('address_id'); // FK địa chỉ
            $table->text('description')->nullable(); // Mô tả
            $table->bigInteger('electricity_price')->nullable(); // Giá điện
            $table->bigInteger('water_price')->nullable();       // Giá nước
            $table->bigInteger('other_price')->nullable();       // Chi phí khác
            $table->string('name'); // Tên nhà trọ
            $table->unsignedBigInteger('user_id'); // FK chủ nhà trọ
            $table->bigInteger('max_rent')->nullable();
            $table->bigInteger('min_rent')->nullable();
            $table->integer('max_area')->nullable();
            $table->integer('min_area')->nullable();
            $table->integer('status')->default(1); // Trạng thái
            $table->timestamps();

            // Khóa ngoại
            $table->foreign('address_id')->references('id')->on('addresses')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boarding_houses');
    }
};
