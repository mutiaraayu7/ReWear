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
        Schema::table('chat', function (Blueprint $table): void {
            $table->integer('id_pengajuan')->nullable()->change();
            $table->integer('id_barang')->nullable()->after('id_pengajuan');
            $table->integer('id_pengguna_pemulai')->nullable()->after('id_barang');
            $table->index('id_barang');
            $table->unique(
                ['id_barang', 'id_pengguna_pemulai'],
                'chat_barang_pemulai_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chat', function (Blueprint $table): void {
            $table->dropUnique('chat_barang_pemulai_unique');
            $table->dropIndex(['id_barang']);
            $table->dropColumn(['id_barang', 'id_pengguna_pemulai']);
            $table->integer('id_pengajuan')->nullable(false)->change();
        });
    }
};
