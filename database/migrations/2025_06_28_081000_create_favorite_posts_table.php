<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorite_posts', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('post_id'); // FK đến posts
            $table->unsignedBigInteger('user_id'); // FK đến users
            $table->integer('status'); // Trạng thái (không cho phép null)
            $table->timestamps();

            // Ràng buộc khóa ngoại
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Nếu cần, có thể tránh lưu trùng bằng unique constraint:
            // $table->unique(['post_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorite_posts');
    }
};
