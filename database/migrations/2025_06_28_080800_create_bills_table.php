<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id(); // Khóa chính BIGINT AUTO_INCREMENT
            $table->text('description')->nullable(); // Mô tả hóa đơn
            $table->dateTime('due_date')->nullable(); // Hạn thanh toán
            $table->bigInteger('electricity_price')->nullable(); // Giá tiền điện / 1 kWh
            $table->bigInteger('water_price')->nullable();       // Giá tiền nước / 1 m3
            $table->bigInteger('fine_amount')->nullable();       // Tiền phạt
            $table->bigInteger('other_price')->nullable();       // Chi phí khác
            $table->unsignedBigInteger('payer_id')->nullable();  // FK người thanh toán
            $table->dateTime('payment_date')->nullable();        // Thời gian thanh toán
            $table->unsignedBigInteger('room_id')->nullable();   // FK phòng trọ
            $table->bigInteger('room_rent')->nullable();         // Giá thuê phòng
            $table->bigInteger('water_usage')->nullable();       // m3 nước
            $table->bigInteger('electricity_usage')->nullable(); // kWh điện
            $table->bigInteger('status')->default(0);            // Trạng thái hóa đơn
            $table->timestamps();

            // Khóa ngoại
            $table->foreign('payer_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
