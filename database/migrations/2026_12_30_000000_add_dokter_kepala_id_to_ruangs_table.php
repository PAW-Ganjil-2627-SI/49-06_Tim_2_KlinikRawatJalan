<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ruangs', function (Blueprint $table) {
            $table->foreignId('dokter_kepala_id')->nullable()->after('id')
                ->constrained('dokter')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ruangs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dokter_kepala_id');
        });
    }
};