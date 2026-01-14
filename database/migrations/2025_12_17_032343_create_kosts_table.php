<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('kosts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kost');
            $table->text('alamat');
            $table->string('jenis'); // putra/putri/campur
            $table->integer('jumlah_kamar');
            $table->string('ukuran_kamar');
            $table->decimal('harga_per_bulan', 12, 2);
            $table->text('fasilitas');
            $table->text('peraturan')->nullable();
            $table->string('kontak_nama');
            $table->string('kontak_telepon');
            $table->enum('status', ['tersedia', 'penuh'])->default('tersedia');
            $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kosts');
    }
};
