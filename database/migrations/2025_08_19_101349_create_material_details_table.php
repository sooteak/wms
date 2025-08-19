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
        Schema::create('materials_details', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();       // 物料编码（Excel）
            $table->string('name');                 // 名称
            $table->string('description')->nullable(); // 描述
            $table->string('uom');                  // 单位（如: BAG, PCS, KG）
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_details');
    }
};
