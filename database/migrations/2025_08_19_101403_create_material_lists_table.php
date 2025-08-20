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
        Schema::create('material_lists', function (Blueprint $table) {
            $table->id(); // 默认 id
            $table->foreignId('material_detail_id')
                ->constrained('material_details')
                ->onDelete('cascade'); // 外键自动建

            $table->string('batch_no');
            $table->integer('qty');
            $table->string('barcode')->nullable();
            $table->timestamps();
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
