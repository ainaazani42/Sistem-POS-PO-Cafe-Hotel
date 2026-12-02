<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','kasir','pelanggan','guru') NOT NULL DEFAULT 'pelanggan'");
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::table('users')->where('role', 'guru')->update(['role' => 'pelanggan']);
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','kasir','pelanggan') NOT NULL DEFAULT 'pelanggan'");
        }
    }
};
