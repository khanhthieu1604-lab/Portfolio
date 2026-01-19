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
    Schema::create('demo_cars', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Tên xe (VD: Mazda 3)
        $table->string('type'); // Loại (Sedan, SUV)
        $table->integer('price'); // Giá thuê
        $table->string('image'); // Ảnh xe
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demo_cars');
    }
};
