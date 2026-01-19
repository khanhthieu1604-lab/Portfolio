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
    // 1. Bảng lưu đơn đặt xe Demo
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('car_name'); // Tên xe
        $table->string('customer_phone'); // Số điện thoại khách
        $table->string('status')->default('pending'); // Trạng thái
        $table->timestamps();
    });

    // 2. Bảng lưu tin nhắn từ Terminal
    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->text('content'); // Nội dung tin nhắn
        $table->string('sender_ip')->nullable(); // IP người gửi
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_tables');
    }
};
