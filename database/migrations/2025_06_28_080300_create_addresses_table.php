<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id(); // ID BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->string('house_number')->nullable(); // VARCHAR
            $table->string('street_name')->nullable();  // NVARCHAR
            $table->string('full_address')->nullable(); // NVARCHAR
            $table->unsignedBigInteger('wards_id')->nullable();    // BIGINT FK
            $table->unsignedBigInteger('district_id')->nullable(); // BIGINT FK
            $table->unsignedBigInteger('province_id')->nullable(); // BIGINT FK
            $table->integer('status')->default(1); // INT trạng thái
            $table->timestamps();

            // Ràng buộc khóa ngoại
            $table->foreign('wards_id')->references('id')->on('wards')->onDelete('set null');
            $table->foreign('district_id')->references('district_id')->on('districts')->onDelete('set null');
            $table->foreign('province_id')->references('province_id')->on('provinces')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
