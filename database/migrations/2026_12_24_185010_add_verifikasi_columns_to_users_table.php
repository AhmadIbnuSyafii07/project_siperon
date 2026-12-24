<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 25)->nullable()->unique()->after('email');
            }
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('petani')->after('password');
            }
            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status', 40)->default('menunggu_verifikasi_operator')->after('role');
            }
            if (! Schema::hasColumn('users', 'otp_verified_at')) {
                $table->timestamp('otp_verified_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('users', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->after('otp_verified_at');
            }
            if (! Schema::hasColumn('users', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
            if (! Schema::hasColumn('users', 'verification_note')) {
                $table->string('verification_note', 255)->nullable()->after('verified_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'verified_by')) {
                $table->dropConstrainedForeignId('verified_by');
            }

            $columns = array_filter([
                Schema::hasColumn('users', 'otp_verified_at') ? 'otp_verified_at' : null,
                Schema::hasColumn('users', 'verified_at') ? 'verified_at' : null,
                Schema::hasColumn('users', 'verification_note') ? 'verification_note' : null,
            ]);

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};