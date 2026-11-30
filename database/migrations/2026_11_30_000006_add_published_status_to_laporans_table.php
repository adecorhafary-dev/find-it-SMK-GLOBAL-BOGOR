<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'published', 'verified', 'resolved', 'rejected'])
                ->default('pending')
                ->change();
        });

        DB::table('laporans')->where('status', 'verified')->update(['status' => 'published']);
    }

    public function down(): void
    {
        DB::table('laporans')->where('status', 'published')->update(['status' => 'verified']);

        Schema::table('laporans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'verified', 'resolved', 'rejected'])
                ->default('pending')
                ->change();
        });
    }
};
