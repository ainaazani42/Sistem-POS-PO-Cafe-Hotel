<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('shifts', 'pembimbing')) {
            Schema::table('shifts', function (Blueprint $table) {
                $table->string('pembimbing')->nullable()->after('nama_shift');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('shifts', 'pembimbing')) {
            Schema::table('shifts', function (Blueprint $table) {
                $table->dropColumn('pembimbing');
            });
        }
    }
};