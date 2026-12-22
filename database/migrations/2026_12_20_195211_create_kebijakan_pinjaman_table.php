<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebijakan_pinjaman', function (Blueprint $table) {
            $table->id();
            $table->decimal('bunga_persen', 5, 2)->default(0);
            $table->decimal('plafon', 15, 2)->default(0);
            $table->unsignedInteger('tenor_maks')->default(6);
            $table->decimal('potongan_maks_persen', 5, 2)->default(30);
            $table->decimal('denda', 15, 2)->default(0);
            $table->text('syarat')->nullable();
            $table->boolean('aktif')->default(true);
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebijakan_pinjaman');
    }
};