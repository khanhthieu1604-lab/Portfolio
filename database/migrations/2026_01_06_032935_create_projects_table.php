<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Tên dự án
        $table->text('description'); // Mô tả
        $table->string('tech_stack'); // Công nghệ sử dụng
        $table->string('image_url')->nullable(); // Ảnh demo (cho phép để trống)
        $table->string('github_url')->nullable(); // Link Github
        $table->string('demo_url')->nullable(); // Link chạy thử
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
