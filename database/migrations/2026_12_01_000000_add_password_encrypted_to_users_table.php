<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom password_encrypted.
     * - kolom `password`          : hash bcrypt (dipakai untuk verifikasi login)
     * - kolom `password_encrypted`: hasil enkripsi AES (bisa di-decrypt lewat artisan)
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('password_encrypted')->nullable()->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('password_encrypted');
        });
    }
};
