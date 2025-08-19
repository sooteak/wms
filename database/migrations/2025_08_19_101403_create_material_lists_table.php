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
        Schema::create('materials_lists', function (Blueprint $table) {
            $table->id();
            // 指向 materials_details（外键，删除明细时级联删除对应库存记录）
            $table->foreignId('material_detail_id')
                ->constrained('materials_details')
                ->cascadeOnDelete();

            $table->string('batch_no');            // 批次号（要求全数字，但为保留前导0用字符串存储）
            $table->unsignedInteger('qty');        // 数量（包数/件数）
            $table->string('barcode')->nullable(); // 条码（用于扫码定位）
            $table->timestamps();

            // 常用查询索引（按物料+批次查询）
            $table->index(['material_detail_id', 'batch_no']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_lists');
    }
};
