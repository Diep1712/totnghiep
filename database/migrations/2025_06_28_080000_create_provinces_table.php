<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('provinces', function (Blueprint $table) {
            $table->bigIncrements('province_id'); // BIGINT PRIMARY KEY AUTO_INCREMENT
            $table->string('name'); // Tên tỉnh/thành phố (NOT NULL)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provinces');
    }
};
