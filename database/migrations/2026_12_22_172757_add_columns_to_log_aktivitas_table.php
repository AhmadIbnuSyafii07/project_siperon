<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            if (! Schema::hasColumn('log_aktivitas', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('log_aktivitas', 'modul')) {
                $table->string('modul', 50)->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('log_aktivitas', 'aksi')) {
                $table->string('aksi', 30)->nullable()->after('modul');
            }
            if (! Schema::hasColumn('log_aktivitas', 'deskripsi')) {
                $table->string('deskripsi', 255)->nullable()->after('aksi');
            }
            if (! Schema::hasColumn('log_aktivitas', 'data_lama')) {
                $table->json('data_lama')->nullable()->after('deskripsi');
            }
            if (! Schema::hasColumn('log_aktivitas', 'data_baru')) {
                $table->json('data_baru')->nullable()->after('data_lama');
            }
            if (! Schema::hasColumn('log_aktivitas', 'alasan')) {
                $table->string('alasan', 255)->nullable()->after('data_baru');
            }
        });
    }

    public function down(): void
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            foreach (['alasan', 'data_baru', 'data_lama', 'deskripsi', 'aksi', 'modul'] as $col) {
                if (Schema::hasColumn('log_aktivitas', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (Schema::hasColumn('log_aktivitas', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};