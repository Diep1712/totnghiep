<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('boarding_house_id'); // FK tới boarding_houses
            $table->string('title')->nullable();       // Tiêu đề bài viết
            $table->string('image_url')->nullable();   // URL hình ảnh
            $table->string('address')->nullable();     // Địa chỉ nhà trọ
            $table->bigInteger('electricity_price')->nullable(); // Giá điện
            $table->bigInteger('water_price')->nullable();       // Giá nước
            $table->bigInteger('other_price')->nullable();       // Chi phí khác
            $table->string('name')->nullable();         // Tên nhà trọ
            $table->unsignedBigInteger('user_id');      // FK tới users
            $table->bigInteger('max_rent')->nullable();
            $table->bigInteger('min_rent')->nullable();
            $table->integer('max_area')->nullable();
            $table->integer('min_area')->nullable();
            $table->integer('type')->nullable();        // Loại bài viết
            $table->integer('status')->default(1);      // Trạng thái bài viết
            $table->timestamps();

            // Khóa ngoại
            $table->foreign('boarding_house_id')->references('id')->on('boarding_houses')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
