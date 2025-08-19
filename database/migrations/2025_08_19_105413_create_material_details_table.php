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
        Schema::create('material_details', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();   // 物料代码
            $table->string('name');             // 物料名称
            $table->string('description')->nullable(); // 描述
            $table->string('uom');              // 单位（Unit of Measure）
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_details');
    }
};
