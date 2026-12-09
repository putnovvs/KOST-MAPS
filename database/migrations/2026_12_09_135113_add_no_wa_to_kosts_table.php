<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kos', function (Blueprint $table) {
            if (!Schema::hasColumn('kos', 'no_wa')) {
                $table->string('no_wa', 25)->nullable()->after('nama_kos');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kos', function (Blueprint $table) {
            if (Schema::hasColumn('kos', 'no_wa')) {
                $table->dropColumn('no_wa');
            }
        });
    }
};