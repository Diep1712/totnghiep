<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id(); // BIGINT PRIMARY KEY AUTO_INCREMENT
            $table->float('area'); // Diện tích (NOT NULL)
            $table->bigInteger('price'); // Giá thuê phòng (NOT NULL)
            $table->string('name'); // Tên phòng (NOT NULL)
            $table->integer('capacity'); // Số lượng người tối đa (NOT NULL)
            $table->text('description')->nullable(); // Mô tả (nullable)
            $table->unsignedBigInteger('boarding_house_id'); // FK tới boarding_houses (NOT NULL)
            $table->integer('status'); // Trạng thái phòng (NOT NULL)
            $table->timestamps();

            // Ràng buộc khóa ngoại
            $table->foreign('boarding_house_id')
                  ->references('id')
                  ->on('boarding_houses')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
