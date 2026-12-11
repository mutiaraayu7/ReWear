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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->increments('id_pengaduan');
            $table->integer('id_pengguna');
            $table->string('kategori', 100);
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('status_pengaduan', 20)->default('Menunggu');
            $table->timestamps();

            $table->foreign('id_pengguna', 'pengaduan_pengguna_foreign')
                ->references('id_pengguna')
                ->on('pengguna')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
