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
        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 100);
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->increments('id_barang');
            $table->integer('id_pengguna');
            $table->integer('id_kategori');
            $table->string('nama_barang', 150);
            $table->text('deskripsi')->nullable();
            $table->string('kondisi', 50)->nullable();
            $table->decimal('nilai_barang', 12, 2)->default(0);
            $table->integer('jumlah')->default(1);
            $table->string('foto_barang', 255)->nullable();
            $table->string('status_barang', 30)->nullable()->default('Tersedia');
            $table->index('id_pengguna');
            $table->index('id_kategori');
        });

        Schema::create('pengajuan_tukar_tambah', function (Blueprint $table) {
            $table->increments('id_pengajuan');
            $table->integer('id_pengguna');
            $table->integer('id_barang_ditawarkan');
            $table->integer('id_barang_diminta');
            $table->decimal('uang_tambahan', 12, 2)->nullable()->default(0);
            $table->dateTime('tanggal_pengajuan')->nullable()->useCurrent();
            $table->string('status_pengajuan', 30)->nullable()->default('Menunggu');
            $table->index('id_pengguna');
            $table->index('id_barang_ditawarkan');
            $table->index('id_barang_diminta');
        });

        Schema::create('chat', function (Blueprint $table) {
            $table->increments('id_chat');
            $table->integer('id_pengajuan');
            $table->dateTime('tanggal_dibuat')->nullable()->useCurrent();
            $table->index('id_pengajuan');
        });

        Schema::create('pesan_chat', function (Blueprint $table) {
            $table->increments('id_pesan');
            $table->integer('id_chat');
            $table->integer('id_pengguna');
            $table->text('isi_pesan');
            $table->dateTime('waktu_kirim')->nullable()->useCurrent();
            $table->index('id_chat');
            $table->index('id_pengguna');
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->increments('id_transaksi');
            $table->integer('id_pengajuan')->unique();
            $table->text('alamat_pengiriman');
            $table->decimal('uang_tambahan', 12, 2)->default(0);
            $table->decimal('biaya_pengiriman', 12, 2)->default(0);
            $table->decimal('biaya_proteksi', 12, 2)->default(0);
            $table->decimal('persentase_donasi', 5, 2)->default(5);
            $table->decimal('jumlah_donasi', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->dateTime('tanggal_selesai')->nullable();
            $table->string('status_transaksi', 30)->nullable()->default('Diproses');
        });

        Schema::create('donasi', function (Blueprint $table) {
            $table->increments('id_donasi');
            $table->integer('id_transaksi')->unique();
            $table->decimal('persentase_donasi', 5, 2)->default(5);
            $table->decimal('jumlah_donasi', 12, 2)->default(0);
            $table->dateTime('tanggal_donasi')->nullable();
            $table->string('penerima', 150)->nullable();
            $table->string('status_donasi', 30)->nullable()->default('Menunggu');
            $table->string('bukti_donasi', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donasi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('pesan_chat');
        Schema::dropIfExists('chat');
        Schema::dropIfExists('pengajuan_tukar_tambah');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori');
    }
};
