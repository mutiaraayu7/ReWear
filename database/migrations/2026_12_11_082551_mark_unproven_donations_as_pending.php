<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('donasi_status_migration_backup', function (Blueprint $table): void {
            $table->unsignedInteger('id_donasi')->primary();
            $table->string('status_donasi', 30);
            $table->dateTime('tanggal_donasi')->nullable();
        });

        DB::table('donasi')
            ->where('status_donasi', 'Terverifikasi')
            ->where(function ($query): void {
                $query->whereNull('penerima')
                    ->orWhere('penerima', '')
                    ->orWhereNull('bukti_donasi')
                    ->orWhere('bukti_donasi', '')
                    ->orWhereNotExists(function ($transaction): void {
                        $transaction->select(DB::raw(1))
                            ->from('transaksi')
                            ->whereColumn('transaksi.id_transaksi', 'donasi.id_transaksi')
                            ->where('transaksi.status_transaksi', 'Selesai');
                    });
            })
            ->orderBy('id_donasi')
            ->chunkById(100, function ($donasi): void {
                $ids = $donasi->pluck('id_donasi')->all();
                $backup = $donasi->map(fn (object $item): array => [
                    'id_donasi' => $item->id_donasi,
                    'status_donasi' => $item->status_donasi,
                    'tanggal_donasi' => $item->tanggal_donasi,
                ])->all();

                DB::table('donasi_status_migration_backup')->insert($backup);
                DB::table('donasi')->whereIn('id_donasi', $ids)->update([
                    'status_donasi' => 'Menunggu',
                    'tanggal_donasi' => null,
                ]);
            }, 'id_donasi');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('donasi_status_migration_backup')
            ->orderBy('id_donasi')
            ->chunkById(100, function ($donasi): void {
                foreach ($donasi as $item) {
                    DB::table('donasi')
                        ->where('id_donasi', $item->id_donasi)
                        ->update([
                            'status_donasi' => $item->status_donasi,
                            'tanggal_donasi' => $item->tanggal_donasi,
                        ]);
                }
            }, 'id_donasi');

        Schema::drop('donasi_status_migration_backup');
    }
};
