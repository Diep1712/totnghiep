<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->string('username')->unique();       // Tên đăng nhập
            $table->string('password');                 // Mật khẩu
            $table->string('first_name')->nullable();   // Tên
            $table->string('last_name')->nullable();    // Họ
            $table->string('email')->unique();          // Email
            $table->string('phone')->unique();          // SĐT
            $table->string('cccd')->nullable();         // CCCD (sau phone)
            $table->string('gender')->nullable();       // Giới tính
            $table->date('birthday')->nullable();       // Ngày sinh
            $table->integer('status')->default(1);      // Trạng thái
            $table->string('role')->default('user');    // Vai trò
            $table->timestamps();                       // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
