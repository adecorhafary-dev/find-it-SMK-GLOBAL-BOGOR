<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'published', 'verified', 'resolved', 'rejected', 'completed'])
                ->default('pending')
                ->change();
        });

        Schema::table('klaims', function (Blueprint $table) {
            $table->text('catatan_admin')->nullable()->after('keterangan');
            $table->timestamp('pelapor_confirmed_at')->nullable()->after('catatan_admin');
            $table->timestamp('pengaju_confirmed_at')->nullable()->after('pelapor_confirmed_at');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');

        Schema::table('klaims', function (Blueprint $table) {
            $table->dropColumn(['catatan_admin', 'pelapor_confirmed_at', 'pengaju_confirmed_at']);
        });

        Schema::table('laporans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'published', 'verified', 'resolved', 'rejected'])
                ->default('pending')
                ->change();
        });
    }
};
