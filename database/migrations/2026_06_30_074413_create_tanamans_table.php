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
    Schema::create('tanamans', function (Blueprint $table) {
        $table->id();
        $table->string('gambar');
        $table->string('nama_tanaman');
        $table->string('jenis');
        $table->integer('umur');
        $table->string('lokasi_penanaman');
        $table->string('jenis_perawatan');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanamen');
    }
};
