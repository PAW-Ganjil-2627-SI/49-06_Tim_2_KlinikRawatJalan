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
    if (!Schema::hasTable('dokter')) {
        Schema::create('dokter', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('sip', 50)->unique();
            $table->string('spesialisasi', 100);
            $table->string('kontak', 30);
        });
    }
}

public function down()
{
    Schema::dropIfExists('dokter');
}
//     public function up()
//     {
//         Schema::create('dokters', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      *
//      * @return void
//      */
//     public function down()
//     {
//         Schema::dropIfExists('dokters');
//     }
};
