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
        Schema::table('parkir', function (Blueprint $table) {
            $table->enum('status_cap',['terdaftar', 'tidak_terdaftar'])->after('kelebihan_jam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parkir', function (Blueprint $table) {
            $table->dropColumn('status_cap');
        });
    }
};
