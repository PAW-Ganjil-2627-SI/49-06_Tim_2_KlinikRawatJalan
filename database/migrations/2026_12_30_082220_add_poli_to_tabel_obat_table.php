<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tabel_obat', function (Blueprint $table) {
            $table->foreignId('poli')->nullable()
                 ->constrained('poli')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tabel_obat', function (Blueprint $table)) {
                $table->dropConstrainedForeignId('poli');
            }
        });
    }
};
