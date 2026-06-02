<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE petugas MODIFY role ENUM('admin', 'petugas', 'kepala_desa') DEFAULT 'petugas'");
    }
    public function down(): void
    {
        DB::statement("ALTER TABLE petugas MODIFY role ENUM('admin', 'petugas') DEFAULT 'petugas'");
    }
};
