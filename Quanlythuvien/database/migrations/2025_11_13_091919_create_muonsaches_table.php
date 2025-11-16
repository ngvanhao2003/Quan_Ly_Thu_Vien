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
        Schema::create('muonsaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docgia_id')->constrained('docgias')->onDelete('cascade');
            $table->foreignId('sach_id')->constrained('saches')->onDelete('cascade');
            $table->date('ngay_muon');
            $table->date('ngay_tra')->nullable();
            $table->enum('trang_thai', ['dang_muon', 'da_tra'])->default('dang_muon');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muonsaches');
    }
};
