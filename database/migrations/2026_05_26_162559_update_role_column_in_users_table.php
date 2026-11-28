<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Sapu bersih dulu data yang nyangkut/rusak di tabel users dan jadikan 'student'
        DB::statement("UPDATE users SET role = 'student' WHERE role NOT IN ('admin', 'student', 'guru')");

        // 2. Ubah tipe data dari ENUM menjadi VARCHAR (String) agar kompatibel di MySQL, PostgreSQL, dan SQLite
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('student')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kosongkan saja karena kita ingin menetapkannya sebagai VARCHAR secara permanen
    }
};