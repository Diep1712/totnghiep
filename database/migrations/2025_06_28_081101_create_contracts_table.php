<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractsTable extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('room_id');
            $table->unsignedBigInteger('user_id');

            $table->date('start_date');
            $table->date('end_date')->nullable();

            $table->bigInteger('deposit')->nullable();
            $table->string('contract_file')->nullable(); // đường dẫn file PDF

            $table->integer('status')->default(1); // 1: Còn hiệu lực, 0: Hết hạn

            $table->timestamps();

            // Khóa ngoại
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
}
