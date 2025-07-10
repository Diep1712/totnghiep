<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('images', function (Blueprint $table) {
    $table->id(); 
    $table->unsignedBigInteger('imageable_id');   // ID thực thể liên kết
    $table->string('imageable_type');             // Class model liên kết
    $table->string('image_url');                 
    $table->integer('status')->default(1);       
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
