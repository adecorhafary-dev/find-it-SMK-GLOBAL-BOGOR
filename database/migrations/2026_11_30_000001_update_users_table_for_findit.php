<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'nama');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('nis')->nullable()->unique();
            $table->string('kelas')->nullable();
            $table->string('no_telp')->nullable();
            $table->enum('role', ['student', 'admin'])->default('student');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nis']);
            $table->dropColumn(['nis', 'kelas', 'no_telp', 'role']);
            $table->renameColumn('nama', 'name');
        });
    }
};
