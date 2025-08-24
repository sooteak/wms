<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('serial_no')->unique(); // 序列号
            $table->string('qrcode')->nullable();  // QR 码存储路径/内容
            $table->string('location')->nullable(); // 仓库位置
            $table->boolean('is_active')->default(true); // 是否启用
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('containers');
    }
};
