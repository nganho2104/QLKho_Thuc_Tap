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
        Schema::create('canh_bao', function (Blueprint $table) {
            $table->id();
            $table->string('Loai');
            $table->text('Noi_Dung');
            $table->string('Muc_Do')->default('CANH_BAO');
            $table->string('Trang_Thai')->default('CHUA_DOC');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('canh_bao');
    }
};
