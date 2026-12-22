<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('harga_tbs', function (Blueprint $table) {
            if (! Schema::hasColumn('harga_tbs', 'catatan')) {
                $table->string('catatan', 150)->nullable()->after('harga_per_kg');
            }

            if (! Schema::hasColumn('harga_tbs', 'diubah_oleh')) {
                $table->foreignId('diubah_oleh')
                    ->nullable()
                    ->after('dibuat_oleh')
                    ->constrained('users');
            }

            if (! Schema::hasColumn('harga_tbs', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('harga_tbs', function (Blueprint $table) {
            if (Schema::hasColumn('harga_tbs', 'deleted_at')) {
                $table->dropSoftDeletes();
            }

            if (Schema::hasColumn('harga_tbs', 'diubah_oleh')) {
                $table->dropConstrainedForeignId('diubah_oleh');
            }

            if (Schema::hasColumn('harga_tbs', 'catatan')) {
                $table->dropColumn('catatan');
            }
        });
    }
};